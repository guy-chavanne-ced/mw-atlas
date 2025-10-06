<?php

namespace App\Service\Igor;

use App\Entity\AccountingEstablishment;
use App\Entity\ActionProduction;
use App\Entity\School;
use App\Entity\Igor\Region;
use App\Entity\Year;
use App\Service\YearService;
use Doctrine\DBAL\Connection;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\Persistence\ObjectManager;
use Psr\Log\LoggerInterface;
use Symfony\Contracts\Service\Attribute\Required;

class SqlIgorService
{
    #[Required] public LoggerInterface $logger;
    #[Required] public EntityManagerInterface $entityManager;
    #[Required] public YearService $yearService;

    private ObjectManager $emSQL;

    public function __construct(ManagerRegistry $doctrine)
    {
        $this->emSQL = $doctrine->getManager('sql_server');
    }

    private function getSchoolIgorUid($hpSync, $learning360Sync): string
    {
        $igorUids = $this->entityManager->getRepository(School::class)
            ->findForIgorImport($hpSync, $learning360Sync);

        return "'" . implode("', '", $igorUids) . "'";
    }

    private function getAccountingEstablishmentIgorUid(): string
    {
        $codes = array_map(function ($objet) {
            return $objet->getIgorUid();
        }, $this->entityManager->getRepository(AccountingEstablishment::class)->getAccountingEstablishmentToSync());
        $AccountingEstablishmentIgorUid = implode("', '", $codes);

        return "'$AccountingEstablishmentIgorUid'";
    }


    public function getIgorSchool(): array
    {
        $sql = "
            SELECT DISTINCT
                CONCAT(Departement.Id_Marque,'-',Departement.Id_Region) as igorUid,
                Departement.Id_Marque AS brand,
                Departement.Id_Region AS region,
                WIGOR_Departement_Groupements.LibelleLong AS type
            
            FROM Departement
            LEFT JOIN WIGOR_Marques 
                ON Departement.Id_Marque = WIGOR_Marques.Id
            LEFT JOIN WIGOR_Departement_Groupements
                ON WIGOR_Departement_Groupements.Id=Departement.Id_Departement_Groupement	
            
            WHERE Departement.NoDepartement_K IS NOT NULL AND WIGOR_Marques.Actif = 1
        ";

        $stmt = $this->emSQL->getConnection()->prepare($sql);
        $resultSet = $stmt->executeQuery();

        return $resultSet->fetchAllAssociative();
    }

    public function getIgorEstablishmentSchool(): array
    {
        $sql = "
            SELECT DISTINCT
                CONCAT(WIGOR_Marques.Id,'-',Region.Region_ID) as school,
                EtablisComptable.NoEtablisCompt_K AS establishment
            
            FROM Departement
            LEFT JOIN EtablisComptable
                ON Departement.NoEtabComptable_FK = EtablisComptable.NoEtablisCompt_K
            LEFT JOIN WIGOR_Marques 
                ON Departement.Id_Marque = WIGOR_Marques.Id
            LEFT JOIN Region 
                ON Region.Region_ID = Departement.Id_Region
            
            WHERE Departement.NoDepartement_K IS NOT NULL AND WIGOR_Marques.Actif = 1
        ";

        $stmt = $this->emSQL->getConnection()->prepare($sql);
        $resultSet = $stmt->executeQuery();

        return $resultSet->fetchAllAssociative();
    }

    public function getIgorAccountingEstablishment(): array
    {
        $sql = "
        SELECT  
            NoEtablisCompt_K as igorUid, 
            LibelleEtablisCompt as igorName
        FROM 
           EtablisComptable";

        $stmt = $this->emSQL->getConnection()->prepare($sql);
        $resultSet = $stmt->executeQuery();

        return $resultSet->fetchAllAssociative();
    }

    public function getGeneratedWeek($start, $stop, $apCodes = null): array
    {
        if (!$apCodes) {
            $aps = array_map(function ($data) {
                return $data['action_production_code'];
            }, $this->entityManager->getRepository(ActionProduction::class)->getIgorCodes());
            $apCodes = implode(', ', $aps);
        }

        $sql = "
        SELECT 
            EnteteEmpTps.NoAction_FK AS apCode, 
            EnteteEmpTps.NoGroupe_FK AS groupNumber, 
            ListSemaine.DateDeb AS startAt
        FROM EnteteEmpTps
        INNER JOIN ListSemaine 
            ON EnteteEmpTps.NoSemaine = ListSemaine.NoSemaine_K 
            AND ListSemaine.DateDeb >= '" . $start->format('Y-m-d') . "' 
            AND ListSemaine.DateFin <= '" . $stop->format('Y-m-d') . "'
	        AND EnteteEmpTps.Type='GTOT'
        WHERE EnteteEmpTps.NoAction_FK IN ($apCodes)
        ";

        $stmt = $this->emSQL->getConnection()->prepare($sql);
        $resultSet = $stmt->executeQuery();

        return $resultSet->fetchAllAssociative();
    }

    public function getIgorApLinks(): array
    {
        $hpStart = $this->yearService->getFirstActiveYear()->getStartAt()->format('Y-m-d');
        $hpStop = $this->yearService->getLastActiveYear()->getStopAt()->format('Y-m-d');

        $AccountingEstablishmentIgorUid = $this->getAccountingEstablishmentIgorUid();
        $schoolIgorUids = $this->getSchoolIgorUid(hpSync: true, learning360Sync: false);

        $sql = "
        SELECT 
            sharedAp.Id_ActionProduction AS sharedAp,
            linkedAp.Id_ActionProduction AS linkedAp
        FROM WINS_ActionProduction AS sharedAp
        LEFT JOIN Departement AS dep 
            ON dep.NoDepartement_K = sharedAp.CodeDepartement
            AND CONCAT(dep.Id_Marque,'-',dep.Id_Region) in ($schoolIgorUids) 
        -- On lie la table WINS_Preaffectation pour filtrer les APs publiques (EstPublic = 1)
        LEFT JOIN WINS_Preaffectation preaffPublic
            ON preaffPublic.Id_ActionProduction = sharedAp.Id_ActionProduction 
            AND preaffPublic.EstPublic = 1
        -- On lie la table WINS_PeriodeFormation pour obtenir les linkedPfCodes des AP publiques (EstPublic = 2)
        LEFT JOIN WINS_Preaffectation preaffPf
            ON preaffPf.Id_ActionProduction = sharedAp.Id_ActionProduction 
            AND preaffPf.EstPublic = 2
        LEFT JOIN WINS_PeriodeFormation pfPublic ON pfPublic.Id_PeriodeFormation = preaffPf.Id_PeriodeFormation
        -- On lie la table WINS_Preaffectation pour récupérer les APs liées (EstPublic = 0 ou 1)
        LEFT JOIN WINS_Preaffectation preaffLinked 
            ON pfPublic.Id_PeriodeFormation = preaffLinked.Id_PeriodeFormation 
            AND ( preaffLinked.EstPublic = 0 OR preaffLinked.EstPublic = 1 )
        LEFT JOIN WINS_ActionProduction AS linkedAp ON preaffLinked.Id_ActionProduction = linkedAp.Id_ActionProduction
        LEFT JOIN CAT_Module mod ON linkedAp.Id_Module= mod.Id_Module AND mod.Code='GEN000'
        LEFT JOIN EtablisComptable etab
            ON dep.NoEtabComptable_FK = etab.NoEtablisCompt_K 
--            AND etab.NoEtablisCompt_K IN ($AccountingEstablishmentIgorUid)
        WHERE 
            preaffPublic.Id_ActionProduction IS NOT NULL
        AND (
            (sharedAp.DateDebut >= '" . $hpStart . "' AND sharedAp.DateDebut <= '" . $hpStop . "') 
            OR (sharedAp.DateFin >= '" . $hpStart . "' AND sharedAp.DateFin <= '" . $hpStop . "') 
            OR (sharedAp.DateDebut  < '" . $hpStart . "' AND sharedAp.DateFin > '" . $hpStop . "')
        )
        AND linkedAp.Id_ActionProduction IS NOT NULL
        AND mod.Code IS NOT NULL 
        ";

        $stmt = $this->emSQL->getConnection()->prepare($sql);
        $resultSet = $stmt->executeQuery();

        return $resultSet->fetchAllAssociative();
    }

    public function getIgorTrainingPeriod(): array
    {
        $hpStart = $this->yearService->getFirstDay()->format('Y-m-d');
        $hpStop = $this->yearService->getLastDay()->format('Y-m-d');

        $AccountingEstablishmentIgorUid = $this->getAccountingEstablishmentIgorUid();

        $schoolIgorUids = $this->getSchoolIgorUid(hpSync: true, learning360Sync: true);

        $sql = "
        SELECT DISTINCT        
            pf.Id_PeriodeFormation AS igorUid,
            pf.Code AS code,
            pf.Libelle AS name,
            d.Id_Marque AS brand, 
            d.Id_Region AS region,
            C_Prog.Libelle AS track,
            C_Cycle.Libelle AS cycle

        FROM WINS_ActionProduction AS ap 
        INNER JOIN Departement AS d 
            ON d.NoDepartement_K = ap.CodeDepartement
            AND CONCAT(d.Id_Marque,'-',d.Id_Region) in ($schoolIgorUids) 
        INNER JOIN WINS_Preaffectation preaff ON preaff.Id_ActionProduction = ap.Id_ActionProduction
        INNER JOIN WINS_PeriodeFormation pf 
            ON pf.Id_PeriodeFormation=preaff.Id_PeriodeFormation AND preaff.EstPublic != 2
        LEFT JOIN CAT_Module mod ON ap.Id_Module= mod.Id_Module AND mod.Code='GEN000'
        INNER JOIN EtablisComptable ETB ON d.NoEtabComptable_FK = ETB.NoEtablisCompt_K 
--            AND ETB.NoEtablisCompt_K IN ($AccountingEstablishmentIgorUid)
        JOIN CAT_ParcoursPeriode C_ParPer ON C_ParPer.Id_ParcoursPeriode = pf.Id_ParcoursPeriode 
        JOIN CAT_ProgrammePeriode C_ProgPer ON C_ProgPer.Id_ProgrammePeriode = C_ParPer.Id_ProgrammePeriode
        JOIN CAT_Programme C_Prog ON C_Prog.Id_Programme = C_ProgPer.Id_Programme
        JOIN CAT_Cycle C_Cycle ON C_Cycle.Id_Cycle = C_Prog.Id_Cycle            
                                 
        WHERE
            mod.Code IS NOT NULL 
            AND (
                (ap.DateDebut >= '" . $hpStart . "' AND ap.DateDebut <= '" . $hpStop . "') 
                OR (ap.DateFin >= '" . $hpStart . "' AND ap.DateFin <= '" . $hpStop . "') 
                OR (ap.DateDebut  < '" . $hpStart . "' AND ap.DateFin > '" . $hpStop . "')
            )
        ";
        $stmt = $this->emSQL->getConnection()->prepare($sql);
        $resultSet = $stmt->executeQuery();

        return $resultSet->fetchAllAssociative();
    }

    public function getIgorTrainingPeriodYears(): array
    {
        $hpStart = $this->yearService->getFirstDay()->format('Y-m-d');
        $hpStop = $this->yearService->getLastDay()->format('Y-m-d');

        $years = $this->entityManager->getRepository(Year::class)->findAll();
        $unionParts = [];
        foreach ($years as $year) {
            $unionParts[] = sprintf(
                "SELECT %d AS Id_Year, '%s' AS StartAt, '%s' AS StopAt",
                $year->getId(),
                $year->getStartAt()->format('Y-m-d'),
                $year->getStopAt()->format('Y-m-d'),
            );
        }
        $yearSubquery = implode(" UNION ALL ", $unionParts);

        $schoolIgorUids = $this->getSchoolIgorUid(hpSync: true, learning360Sync: true);

        $sql = "
        SELECT DISTINCT        
            pf.Id_PeriodeFormation AS trainingPeriod,
            y.Id_Year    AS year

        FROM WINS_ActionProduction AS ap 
        INNER JOIN Departement AS d 
            ON d.NoDepartement_K = ap.CodeDepartement
            AND CONCAT(d.Id_Marque,'-',d.Id_Region) in ($schoolIgorUids) 
        INNER JOIN WINS_Preaffectation preaff ON preaff.Id_ActionProduction = ap.Id_ActionProduction
        INNER JOIN WINS_PeriodeFormation pf 
            ON pf.Id_PeriodeFormation=preaff.Id_PeriodeFormation AND preaff.EstPublic != 2
        LEFT JOIN CAT_Module mod ON ap.Id_Module= mod.Id_Module AND mod.Code='GEN000'
        JOIN ($yearSubquery) y
            ON pf.DateDebut <= y.StopAt AND pf.DateFin >= y.StartAt

        WHERE
            mod.Code IS NOT NULL 
            AND (
                (ap.DateDebut >= '" . $hpStart . "' AND ap.DateDebut <= '" . $hpStop . "') 
                OR (ap.DateFin >= '" . $hpStart . "' AND ap.DateFin <= '" . $hpStop . "') 
                OR (ap.DateDebut  < '" . $hpStart . "' AND ap.DateFin > '" . $hpStop . "')
            )
        ";
        $stmt = $this->emSQL->getConnection()->prepare($sql);
        $resultSet = $stmt->executeQuery();

        return $resultSet->fetchAllAssociative();
    }

    public function getIgorAP(): array
    {
        $hpStart = $this->yearService->getFirstActiveYear()->getStartAt()->format('Y-m-d');
        $hpStop = $this->yearService->getLastActiveYear()->getStopAt()->format('Y-m-d');

        $AccountingEstablishmentIgorUid = $this->getAccountingEstablishmentIgorUid();
        $schoolIgorUids = $this->getSchoolIgorUid(hpSync: true, learning360Sync: true);

        $sql = "
        SELECT        
            1 AS inIgor,
            ap.Id_ActionProduction AS igorUid, 
            REPLACE(REPLACE(ap.Libelle, CHAR(13), ''), CHAR(10), '') AS igorShortName,
            REPLACE(REPLACE(ap.LibelleLong, CHAR(13), ''), CHAR(10), '') AS igorLongName,
            ap.Code AS actionProductionCode, 
            ap.DateDebut AS startAt, 
            ap.DateFin AS stopAt, 
--            d.Id_Marque AS brand, 
--            d.Id_Region AS campus,
            pf.Id_PeriodeFormation AS trainingPeriod,
            preaff.EstPublic AS isPublic,
            v.Libelle AS igorStatus

        FROM WINS_ActionProduction AS ap 
        INNER JOIN Departement AS d 
            ON d.NoDepartement_K = ap.CodeDepartement
            AND CONCAT(d.Id_Marque,'-',d.Id_Region) in ($schoolIgorUids) 
        INNER JOIN WINS_Preaffectation preaff ON preaff.Id_ActionProduction = ap.Id_ActionProduction
        INNER JOIN WINS_PeriodeFormation pf 
            ON pf.Id_PeriodeFormation=preaff.Id_PeriodeFormation AND preaff.EstPublic != 2
        LEFT JOIN GENC_Valeur v ON ap.Id_GENC_Statut = v.Id_Valeur
        LEFT JOIN CAT_Module mod ON ap.Id_Module= mod.Id_Module AND mod.Code='GEN000'
        INNER JOIN EtablisComptable ETB ON d.NoEtabComptable_FK = ETB.NoEtablisCompt_K 
--            AND ETB.NoEtablisCompt_K IN ($AccountingEstablishmentIgorUid)
        WHERE
            mod.Code IS NOT NULL 
            AND (
                (ap.DateDebut >= '" . $hpStart . "' AND ap.DateDebut <= '" . $hpStop . "') 
                OR (ap.DateFin >= '" . $hpStart . "' AND ap.DateFin <= '" . $hpStop . "') 
                OR (ap.DateDebut  < '" . $hpStart . "' AND ap.DateFin > '" . $hpStop . "')
            )
        ";

        $stmt = $this->emSQL->getConnection()->prepare($sql);
        $resultSet = $stmt->executeQuery();

        return $resultSet->fetchAllAssociative();
    }

    public function getIgorBrand(): array
    {
        $sql = "
        SELECT
            Id AS igorUid,
            LibelleLong AS igorLongName,
            LibelleCourt AS igorShortName,
            DateCreation AS igorCreatedAt,
            DateMaj AS igorUpdatedAt

        FROM WIGOR_Marques MAR 
        WHERE
            Actif = 1
        ";

        $stmt = $this->emSQL->getConnection()->prepare($sql);
        $resultSet = $stmt->executeQuery();


        return $resultSet->fetchAllAssociative();
    }

    public function getIgorBuilding(): array
    {
        $sql = "
        SELECT distinct
	        B.LIBELLE AS igorName, 
	        B.BATIMENT_K AS igorUid, 
            C.CODE AS campus

        FROM GRS_CAMPUS C
        JOIN GRS_BATIMENTS_VALL B ON C.CAMPUS=B.CAMPUS
        JOIN GRS_SALLES_VALL S ON S.BATIMENT_FK=B.BATIMENT_K
        JOIN GRS_CATSALLES_VALL CS ON CS.CATEGORIE_K=S.CATEGORIE_FK

        WHERE 
            S.ACTIF <> 'N' 
        ";

        $stmt = $this->emSQL->getConnection()->prepare($sql);
        $resultSet = $stmt->executeQuery();

        return $resultSet->fetchAllAssociative();
    }

    public function getIgorCampus(): array
    {
        $sql = "
        SELECT 
            C.CODE AS igorUid,
            C.CAMPUS AS igorName,
            CASE 
                WHEN C.CAMPUS = 'CD_TOULOUSE' THEN 'TOULOUSE'
                WHEN C.CAMPUS = 'UPIL' THEN 'LYON'
                WHEN C.CAMPUS = 'LE_MANS' THEN 'LE MANS'
                ELSE null
            END AS hpRewriteName

        FROM GRS_CAMPUS C 
        ORDER BY CODE;
        ";

        $stmt = $this->emSQL->getConnection()->prepare($sql);
        $resultSet = $stmt->executeQuery();

        return $resultSet->fetchAllAssociative();
    }

    public function getIgorPromotion(): array
    {
        $hpStart = $this->yearService->getFirstActiveYear()->getStartAt()->format('Y-m-d');
        $hpStop = $this->yearService->getLastActiveYear()->getStopAt()->format('Y-m-d');

        $AccountingEstablishmentIgorUid = $this->getAccountingEstablishmentIgorUid();
        $schoolIgorUids = $this->getSchoolIgorUid(hpSync: true, learning360Sync: true);

        $sql = "
        SELECT DISTINCT 
            G.Id_Groupe AS igorUid,
            G.Id_ActionProduction AS actionProduction,
            G.NoGroupe AS groupNumber,
            G.LibelleGroupe AS igorName,
            MODU.Code AS codeModule,  
            Prog.Libelle AS programme

        FROM WINS_Groupe AS G
        JOIN WINS_ActionProduction AP ON G.Id_ActionProduction = AP.Id_ActionProduction
            AND (
                (AP.DateDebut >= '" . $hpStart . "' AND AP.DateDebut <= '" . $hpStop . "') 
                OR (AP.DateFin >= '" . $hpStart . "' AND AP.DateFin <= '" . $hpStop . "') 
                OR (AP.DateDebut  < '" . $hpStart . "' AND AP.DateFin > '" . $hpStop . "')
            )
        JOIN CAT_Module MODU ON AP.Id_Module= MODU.Id_Module AND MODU.Code='GEN000'
        JOIN WINS_Preaffectation PREAFF ON PREAFF.Id_ActionProduction = AP.Id_ActionProduction AND PREAFF.EstPublic!=2
        JOIN WINS_PeriodeFormation PF ON PF.Id_PeriodeFormation=PREAFF.Id_PeriodeFormation
        JOIN Departement DPT 
            ON PF.CodeDepartement = DPT.NoDepartement_K
            AND CONCAT(DPT.Id_Marque,'-',DPT.Id_Region) in ($schoolIgorUids) 
        JOIN WIGOR_Marques MAR ON DPT.Id_Marque = MAR.Id
        JOIN CAT_ParcoursPeriode ParP ON PF.Id_ParcoursPeriode = ParP.Id_ParcoursPeriode
        LEFT JOIN CAT_ProgrammePeriode ProP ON ProP.Id_ProgrammePeriode=ParP.Id_ProgrammePeriode
        JOIN CAT_Programme Prog ON ProP.Id_Programme=Prog.Id_Programme
        JOIN EtablisComptable ETB ON DPT.NoEtabComptable_FK = ETB.NoEtablisCompt_K
--            AND ETB.NoEtablisCompt_K IN ($AccountingEstablishmentIgorUid)

        WHERE G.NoGroupe='10'
        
        ORDER BY G.Id_Groupe ASC;
        ";

        $stmt = $this->emSQL->getConnection()->prepare($sql);
        $resultSet = $stmt->executeQuery();

        return $resultSet->fetchAllAssociative();
    }

    public function getIgorTd(): array
    {
        $hpStart = $this->yearService->getFirstActiveYear()->getStartAt()->format('Y-m-d');
        $hpStop = $this->yearService->getLastActiveYear()->getStopAt()->format('Y-m-d');

        $AccountingEstablishmentIgorUid = $this->getAccountingEstablishmentIgorUid();
        $schoolIgorUids = $this->getSchoolIgorUid(hpSync: true, learning360Sync: true);

        $sql = "
        SELECT DISTINCT 
            G.Id_Groupe AS igorUid,
            G.Id_ActionProduction AS actionProduction,
            G.NoGroupe AS groupNumber,
            G.LibelleGroupe AS igorName,
            MODU.Code AS codeModule,  
            Prog.Libelle AS programme

        FROM WINS_Groupe AS G
        JOIN WINS_ActionProduction AP ON G.Id_ActionProduction = AP.Id_ActionProduction AND
            (
                (AP.DateDebut >= '" . $hpStart . "' AND AP.DateDebut <= '" . $hpStop . "') 
                OR (AP.DateFin >= '" . $hpStart . "' AND AP.DateFin <= '" . $hpStop . "') 
                OR (AP.DateDebut  < '" . $hpStart . "' AND AP.DateFin > '" . $hpStop . "')
            )
        JOIN CAT_Module MODU ON AP.Id_Module= MODU.Id_Module AND MODU.Code='GEN000'
        JOIN WINS_Preaffectation PREAFF ON PREAFF.Id_ActionProduction = AP.Id_ActionProduction AND PREAFF.EstPublic!=2
        JOIN WINS_PeriodeFormation PF ON PF.Id_PeriodeFormation=PREAFF.Id_PeriodeFormation
        JOIN Departement DPT 
            ON PF.CodeDepartement = DPT.NoDepartement_K
            AND CONCAT(DPT.Id_Marque,'-',DPT.Id_Region) in ($schoolIgorUids) 
        JOIN WIGOR_Marques MAR ON DPT.Id_Marque = MAR.Id
        JOIN CAT_ParcoursPeriode ParP ON PF.Id_ParcoursPeriode = ParP.Id_ParcoursPeriode
        LEFT join CAT_ProgrammePeriode ProP ON ProP.Id_ProgrammePeriode=ParP.Id_ProgrammePeriode
        JOIN CAT_Programme Prog ON ProP.Id_Programme=Prog.Id_Programme
        JOIN EtablisComptable ETB ON DPT.NoEtabComptable_FK = ETB.NoEtablisCompt_K
--            AND ETB.NoEtablisCompt_K IN ($AccountingEstablishmentIgorUid) 

        WHERE 
            G.NoGroupe!='10'
        
        ORDER BY G.Id_Groupe ASC;
        ";

        $stmt = $this->emSQL->getConnection()->prepare($sql);
        $resultSet = $stmt->executeQuery();

        return $resultSet->fetchAllAssociative();
    }

    public function getIgorClassroom(): array
    {
        $sql = "
        SELECT distinct
        1 AS inIgor,
        S.LIBELLE AS igorName,
        S.SALLE_K AS igorUid,
        CASE WHEN(B.LIBELLE <> 'DISTANCIEL') THEN (S.CAPACITE)
            END AS capacity,
        CASE 
            WHEN C.CAMPUS = 'CD_TOULOUSE' THEN 'TOULOUSE'
            ELSE C.CAMPUS
        END AS campus,
        CASE WHEN(B.LIBELLE <> 'DISTANCIEL') THEN S.ETAGE
            END AS level,
        -- Donnée de correspondance entre la salle et la catégorie de la salle
        CS.CATEGORIE_K as classroomCategory,
        B.BATIMENT_K as building

        FROM GRS_CAMPUS C
        JOIN GRS_BATIMENTS_VALL B ON C.CAMPUS=B.CAMPUS
        JOIN GRS_SALLES_VALL S ON S.BATIMENT_FK=B.BATIMENT_K AND S.ACTIF<>'N'
        JOIN GRS_CATSALLES_VALL CS ON CS.CATEGORIE_K=S.CATEGORIE_FK
        WHERE C.CAMPUS <> 'UPIL'
        ";

        $stmt = $this->emSQL->getConnection()->prepare($sql);
        $resultSet = $stmt->executeQuery();

        return $resultSet->fetchAllAssociative();
    }

    public function getIgorClassroomCategory(): array
    {
        $sql = "
        SELECT DISTINCT
          CONCAT(CS.CATEGORIE_K,'-',B.BATIMENT_K) as igorUid
          , CONCAT(
                CASE 
                    WHEN C.CAMPUS = 'CD_TOULOUSE' THEN 'TOULOUSE'
                    ELSE C.CAMPUS
                END ,
                ' - ' ,
                B.LIBELLE , ' - ' ,CS.LIBELLE) AS igorName
          , B.BATIMENT_K as building

        FROM GRS_CAMPUS C
        JOIN GRS_BATIMENTS_VALL B ON C.CAMPUS=B.CAMPUS
        JOIN GRS_SALLES_VALL S ON S.BATIMENT_FK=B.BATIMENT_K AND S.ACTIF <> 'N'
        JOIN GRS_CATSALLES_VALL CS ON CS.CATEGORIE_K=S.CATEGORIE_FK
        WHERE C.CAMPUS <> 'UPIL'
        ";

        $stmt = $this->emSQL->getConnection()->prepare($sql);
        $resultSet = $stmt->executeQuery();

        return $resultSet->fetchAllAssociative();
    }

    public function getIgorContract(): array
    {
        $AccountingEstablishmentIgorUid = $this->getAccountingEstablishmentIgorUid();
        $schoolIgorUids = $this->getSchoolIgorUid(hpSync: true, learning360Sync: false);

        $sql = "
        SELECT
            P.CodePers_K AS teacher
            ,ETB.LibelleEtablisCompt AS accountingEstablishment
            ,C.TypeContrat AS standardContract
            ,C.NoContrat_K AS igorUid
            ,C.NoAvenant_K AS amendmentContractNumber
            ,C.DateDebut AS startAt
            ,CASE 
                WHEN C.DateCloture IS NULL THEN C.DateFin
                WHEN C.DateFin IS NULL THEN C.DateCloture
                WHEN C.DateFin < C.DateCloture THEN C.DateFin
                WHEN C.DateFin >= C.DateCloture THEN C.DateCloture
            END AS stopAt
            ,C.DateCloture AS closedAt
            ,CASE 
                WHEN (C.StatutContrat='A') THEN 'Annulé'
                WHEN (C.StatutContrat='P') THEN 'Proposé'
                WHEN (C.StatutContrat='C') THEN 'Cloturé'
                WHEN (C.StatutContrat='R') THEN 'Retourné'
                WHEN (C.StatutContrat='S') THEN 'Signé'
                ELSE C.StatutContrat
            END AS status
            ,ETB.NoEtablisCompt_K as accountingEstablishment
            ,C.IdentCreation AS igorCreatedBy
            ,C.DateCreation AS igorCreatedAt
            ,C.IdentMaj AS igorUpdatedBy
            ,C.DateMaj AS igorUpdatedAt
        FROM dbo.Contrat C
        JOIN Personnel P ON C.CodePers_FK_K = P.CodePers_K
            AND P.CodePers_K NOT LIKE 'P%'
            AND P.Nom <> 'A SUPPRIMER'
            AND P.Prenom <> '-'
            AND P.Prenom <> '1'
        JOIN EtablisComptable ETB ON C.NoEtabComptable_FK = ETB.NoEtablisCompt_K
--            AND ETB.NoEtablisCompt_K IN ($AccountingEstablishmentIgorUid)
        LEFT OUTER JOIN LigneContrat LC ON LC.NoContrat_FK_K=C.NoContrat_K AND LC.NoAvenant_FK_K=C.NoAvenant_K
        LEFT JOIN Departement DPT 
            ON DPT.NoDepartement_K = substring(LC.NoAction_FK_K,3,4)
            AND CONCAT(DPT.Id_Marque,'-',DPT.Id_Region) in ($schoolIgorUids) 
        LEFT JOIN Region R ON R.Region_ID=DPT.Id_Region
        LEFT JOIN WIGOR_Marques M ON DPT.Id_Marque=M.Id

        WHERE  
           (C.NoContrat_K IS NOT NULL AND (C.DateFin is null or C.DateFin>'"
            . $this->yearService->getPreviousYear(nbYear: 2)->getStartAt()->format('Y-m-d') . "' ))
        ORDER BY teacher";

        $stmt = $this->emSQL->getConnection()->prepare($sql);
        $resultSet = $stmt->executeQuery();

        return $resultSet->fetchAllAssociative();
    }

    public function getIgorContractLine(): array
    {
        $AccountingEstablishmentIgorUid = $this->getAccountingEstablishmentIgorUid();
        $schoolIgorUids = $this->getSchoolIgorUid(hpSync: true, learning360Sync: false);

        $sql = "
        SELECT
          C.NoContrat_K AS contract,
          C.NoAvenant_K AS amendmentContractNumber,
          M.Id AS brand,
          R.Libelle AS campus,
          isnull(LC.NoAction_FK_K,'') AS actionProduction,
          isnull(LC.CodeActivite_FK_K, '') as activityCode,
          LC.IdentCreation AS igorCreatedBy,
          LC.DateCreation AS igorCreatedAt,
          LC.IdentMaj AS igorUpdatedBy,
          LC.DateMaj AS igorUpdatedAt
        FROM dbo.Contrat C
          JOIN Personnel P ON C.CodePers_FK_K = P.CodePers_K
            AND P.CodePers_K NOT LIKE 'P%'
            AND P.Nom <> 'A SUPPRIMER'
            AND P.Prenom <> '-'
            AND P.Prenom <> '1'
          JOIN EtablisComptable ETB ON C.NoEtabComptable_FK = ETB.NoEtablisCompt_K
--            AND ETB.NoEtablisCompt_K IN ($AccountingEstablishmentIgorUid)
          LEFT OUTER JOIN LigneContrat LC ON LC.NoContrat_FK_K=C.NoContrat_K AND LC.NoAvenant_FK_K=C.NoAvenant_K
          LEFT JOIN Departement DPT 
                ON DPT.NoDepartement_K = substring(LC.NoAction_FK_K,3,4)
                AND CONCAT(DPT.Id_Marque,'-',DPT.Id_Region) in ($schoolIgorUids) 
          LEFT JOIN Region R ON R.Region_ID=DPT.Id_Region
          LEFT JOIN WIGOR_Marques M ON DPT.Id_Marque=M.Id
        WHERE  
           (C.NoContrat_K IS NOT NULL AND (C.DateFin is null or C.DateFin>'"
            . $this->yearService->getPreviousYear(nbYear: 2)->getStartAt()->format('Y-m-d') . "' ))
        ORDER BY contract
        ";

        $stmt = $this->emSQL->getConnection()->prepare($sql);
        $resultSet = $stmt->executeQuery();

        return $resultSet->fetchAllAssociative();
    }

    public function getIgorApprenticeship(): array
    {
        $hpStart = $this->yearService->getFirstActiveYear()->getStartAt()->format('Y-m-d');
        $hpStop = $this->yearService->getLastActiveYear()->getStopAt()->format('Y-m-d');

        $AccountingEstablishmentIgorUid = $this->getAccountingEstablishmentIgorUid();

        $sql = "
        SELECT DISTINCT
            CDV.Id_ContratDeVente AS igorUid,
--            CDV.DebutContrat AS startAt,
--            CDV.FinContrat AS stopAt,
--            CONCAT(AF.Id_Affectation,'-',AF.Id_Inscription) as registration,
            CDV.Entreprise AS company,
            CDV.Tuteur AS tutor,
            Ins.Personne_ID AS student
        
        FROM dbo.WINS_Affectation AF
        JOIN dbo.WINS_ActionProduction AP 
           ON AP.Id_ActionProduction = AF.Id_ActionProduction
           AND (
                ( AP.DateDebut >= '" . $hpStart . "' AND AP.DateDebut < '" . $hpStop . "' ) 
                OR ( AP.DateFin >= '" . $hpStart . "' AND AP.DateFin < '" . $hpStop . "' ) 
                OR ( AP.DateDebut  < '" . $hpStart . "' AND AP.DateFin >= '" . $hpStop . "' )
           )
        JOIN dbo.WINS_Inscription Ins ON AF.Id_Inscription = Ins.Id_Inscription
        INNER JOIN dbo.WINS_ContratDeVente CDV ON CDV.Id_ContratDeVente = Ins.Id_ContratDeVente
--        INNER JOIN dbo.PERSONNE P ON Ins.Personne_ID = P.Personne_ID
        JOIN Departement DPT ON AP.CodeDepartement=DPT.NoDepartement_K
        JOIN CAT_Module MODU ON AP.Id_Module= MODU.Id_Module AND MODU.Code='GEN000'
        JOIN EtablisComptable ETB 
           ON DPT.NoEtabComptable_FK = ETB.NoEtablisCompt_K
            AND ETB.NoEtablisCompt_K IN ($AccountingEstablishmentIgorUid)
        WHERE
           (
                ( AF.DateDebut >= '" . $hpStart . "' AND AF.DateDebut < '" . $hpStop . "' ) 
                OR ( AF.DateFin >= '" . $hpStart . "' AND AF.DateFin < '" . $hpStop . "' ) 
                OR ( AF.DateDebut  < '" . $hpStart . "' AND AF.DateFin >= '" . $hpStop . "' )
           )
       AND CDV.Entreprise IS NOT NULL
       AND CDV.Tuteur IS NOT NULL
        ";

        $stmt = $this->emSQL->getConnection()->prepare($sql);
        $resultSet = $stmt->executeQuery();

        return $resultSet->fetchAllAssociative();
    }

    public function getIgorApprenticeshipPeriod(): array
    {
        $hpStart = $this->yearService->getFirstActiveYear()->getStartAt()->format('Y-m-d');
        $hpStop = $this->yearService->getLastActiveYear()->getStopAt()->format('Y-m-d');

        $AccountingEstablishmentIgorUid = $this->getAccountingEstablishmentIgorUid();

        $sql = "
        SELECT DISTINCT
            CDV.Id_ContratDeVente AS apprenticeship,
            CDV.DebutContrat AS startAt,
            CDV.FinContrat AS stopAt
--            CONCAT(AF.Id_Affectation,'-',AF.Id_Inscription) as registration
--            CDV.Entreprise AS company,
--            CDV.Tuteur AS tutor,
--            Ins.Personne_ID AS student
        
        FROM dbo.WINS_Affectation AF
        JOIN dbo.WINS_ActionProduction AP 
           ON AP.Id_ActionProduction = AF.Id_ActionProduction
           AND (
                ( AP.DateDebut >= '" . $hpStart . "' AND AP.DateDebut < '" . $hpStop . "' ) 
                OR ( AP.DateFin >= '" . $hpStart . "' AND AP.DateFin < '" . $hpStop . "' ) 
                OR ( AP.DateDebut  < '" . $hpStart . "' AND AP.DateFin >= '" . $hpStop . "' )
           )
        JOIN dbo.WINS_Inscription Ins ON AF.Id_Inscription = Ins.Id_Inscription
        INNER JOIN dbo.WINS_ContratDeVente CDV ON CDV.Id_ContratDeVente = Ins.Id_ContratDeVente
--        INNER JOIN dbo.PERSONNE P ON Ins.Personne_ID = P.Personne_ID
        JOIN Departement DPT ON AP.CodeDepartement=DPT.NoDepartement_K
        JOIN CAT_Module MODU ON AP.Id_Module= MODU.Id_Module AND MODU.Code='GEN000'
        JOIN EtablisComptable ETB 
           ON DPT.NoEtabComptable_FK = ETB.NoEtablisCompt_K
            AND ETB.NoEtablisCompt_K IN ($AccountingEstablishmentIgorUid)
        WHERE
           (
                ( AF.DateDebut >= '" . $hpStart . "' AND AF.DateDebut < '" . $hpStop . "' ) 
                OR ( AF.DateFin >= '" . $hpStart . "' AND AF.DateFin < '" . $hpStop . "' ) 
                OR ( AF.DateDebut  < '" . $hpStart . "' AND AF.DateFin >= '" . $hpStop . "' )
           )
       AND CDV.Entreprise IS NOT NULL
       AND CDV.Tuteur IS NOT NULL
       AND CDV.DebutContrat IS NOT NULL
        ";

        $stmt = $this->emSQL->getConnection()->prepare($sql);
        $resultSet = $stmt->executeQuery();

        return $resultSet->fetchAllAssociative();
    }

    public function getIgorTutor(): array
    {
        $hpStart = $this->yearService->getFirstActiveYear()->getStartAt()->format('Y-m-d');
        $hpStop = $this->yearService->getLastActiveYear()->getStopAt()->format('Y-m-d');

        $AccountingEstablishmentIgorUid = $this->getAccountingEstablishmentIgorUid();

        $sql = "
        SELECT
        DISTINCT 
            PER.Personne_ID AS igorUid,
            TRIM(PER.Nom) AS name,
            TRIM(PER.Prenom) AS firstName,
            CASE 
					WHEN Coordonnees.Portable IS NULL THEN ''
					ELSE Coordonnees.Portable END as phone,
				CASE
					WHEN Coordonnees.Mail IS NULL THEN ''
					ELSE Coordonnees.Mail END as email
        
        FROM dbo.WINS_Affectation AF
        JOIN dbo.WINS_ActionProduction AP 
           ON AP.Id_ActionProduction = AF.Id_ActionProduction
           AND (
                ( AP.DateDebut >= '" . $hpStart . "' AND AP.DateDebut < '" . $hpStop . "' ) 
                OR ( AP.DateFin >= '" . $hpStart . "' AND AP.DateFin < '" . $hpStop . "' ) 
                OR ( AP.DateDebut  < '" . $hpStart . "' AND AP.DateFin >= '" . $hpStop . "' )
           )
        JOIN dbo.WINS_Inscription Ins ON AF.Id_Inscription = Ins.Id_Inscription
        INNER JOIN dbo.WINS_ContratDeVente CDV ON CDV.Id_ContratDeVente = Ins.Id_ContratDeVente
        INNER JOIN dbo.PERSONNE PER ON PER.Personne_ID = CDV.Tuteur
        JOIN Departement DPT ON AP.CodeDepartement=DPT.NoDepartement_K
        JOIN CAT_Module MODU ON AP.Id_Module= MODU.Id_Module AND MODU.Code='GEN000'
        JOIN lx_PersonnePortail PORT ON PORT.NoPersonne = PER.Personne_ID AND PORT.Site='C'

        INNER JOIN PERSONNE_ETABLISSEMENT 
	        ON PER.Personne_ID = PERSONNE_ETABLISSEMENT.Personne_ID
        INNER JOIN PersonneAdressePro
	        ON PER.Personne_ID=PersonneAdressePro.Personne_ID 
	        AND PersonneAdressePro.NoEtablissement= PERSONNE_ETABLISSEMENT.NoEtablissement_K
        INNER JOIN Coordonnees 
	        ON PersonneAdressePro.Id_Coordonnees = Coordonnees.Id_Coordonnees
        
        JOIN EtablisComptable ETB 
            ON DPT.NoEtabComptable_FK = ETB.NoEtablisCompt_K
            AND ETB.NoEtablisCompt_K IN ($AccountingEstablishmentIgorUid)
        WHERE
           (
                ( AF.DateDebut >= '" . $hpStart . "' AND AF.DateDebut < '" . $hpStop . "' ) 
                OR ( AF.DateFin >= '" . $hpStart . "' AND AF.DateFin < '" . $hpStop . "' ) 
                OR ( AF.DateDebut  < '" . $hpStart . "' AND AF.DateFin >= '" . $hpStop . "' )
           )
        ";

        $stmt = $this->emSQL->getConnection()->prepare($sql);
        $resultSet = $stmt->executeQuery();

        return $resultSet->fetchAllAssociative();
    }

    public function getIgorCompany(): array
    {
        $hpStart = $this->yearService->getFirstActiveYear()->getStartAt()->format('Y-m-d');
        $hpStop = $this->yearService->getLastActiveYear()->getStopAt()->format('Y-m-d');

        $AccountingEstablishmentIgorUid = $this->getAccountingEstablishmentIgorUid();

        $sql = "
        SELECT
        DISTINCT  
			  ETA.NoEtablissement_K AS igorUid,
			  LTRIM(RTRIM(REPLACE(ETA.NoSiret, CHAR(9), ''))) AS siret,
			  LTRIM(RTRIM(REPLACE(ETA.NomRaisonSoc, CHAR(9), ''))) AS name
        FROM dbo.WINS_Affectation AF
        JOIN dbo.WINS_ActionProduction AP 
           ON AP.Id_ActionProduction = AF.Id_ActionProduction
           AND (
                ( AP.DateDebut >= '" . $hpStart . "' AND AP.DateDebut < '" . $hpStop . "' ) 
                OR ( AP.DateFin >= '" . $hpStart . "' AND AP.DateFin < '" . $hpStop . "' ) 
                OR ( AP.DateDebut  < '" . $hpStart . "' AND AP.DateFin >= '" . $hpStop . "' )
           )
        JOIN dbo.WINS_Inscription Ins ON AF.Id_Inscription = Ins.Id_Inscription
        INNER JOIN dbo.WINS_ContratDeVente CDV ON CDV.Id_ContratDeVente = Ins.Id_ContratDeVente
        INNER JOIN dbo.Etablissement ETA ON ETA.NoEtablissement_K = CDV.Entreprise
--        INNER JOIN dbo.PERSONNE P ON Ins.Personne_ID = P.Personne_ID
        JOIN Departement DPT ON AP.CodeDepartement=DPT.NoDepartement_K
        JOIN CAT_Module MODU ON AP.Id_Module= MODU.Id_Module AND MODU.Code='GEN000'
        JOIN EtablisComptable ETB 
           ON DPT.NoEtabComptable_FK = ETB.NoEtablisCompt_K
            AND ETB.NoEtablisCompt_K IN ($AccountingEstablishmentIgorUid)
        WHERE
           (
                ( AF.DateDebut >= '" . $hpStart . "' AND AF.DateDebut < '" . $hpStop . "' ) 
                OR ( AF.DateFin >= '" . $hpStart . "' AND AF.DateFin < '" . $hpStop . "' ) 
                OR ( AF.DateDebut  < '" . $hpStart . "' AND AF.DateFin >= '" . $hpStop . "' )
           )        ";

        $stmt = $this->emSQL->getConnection()->prepare($sql);
        $resultSet = $stmt->executeQuery();

        return $resultSet->fetchAllAssociative();
    }

    public function getIgorRegistration(): array
    {
        $hpStart = $this->yearService->getFirstActiveYear()->getStartAt()->format('Y-m-d');
        $hpStop = $this->yearService->getLastActiveYear()->getStopAt()->format('Y-m-d');

        $AccountingEstablishmentIgorUid = $this->getAccountingEstablishmentIgorUid();
        $schoolIgorUids = $this->getSchoolIgorUid(hpSync: true, learning360Sync: true);

        $sql = "
        SELECT
            CONCAT(AF.Id_Affectation,'-',AF.Id_Inscription) as igorUid,
            AF.DateCreation as createdAt,
            AF.DateMaj as updatedAt,
            P.Id_Personne AS student, 
            Ins.Id_ContratDeVente as apprenticeship,
            AF.Id_Groupe AS classGroup,
        	AF.DateDebut AS startAt,
        	AF.DateFin AS stopAt,
	        SituationIndividu.Code AS situation,
         	Statut.Code AS status,
          	MotifSortie.Code AS exitReason,
	        Ins.DateSortie AS exitAt,
	        Coordonnees.Mail AS email
        
        FROM dbo.WINS_Affectation AF
        JOIN dbo.WINS_ActionProduction AP 
            ON AP.Id_ActionProduction = AF.Id_ActionProduction
            AND (
                ( AP.DateDebut >= '" . $hpStart . "' AND AP.DateDebut < '" . $hpStop . "' ) 
                OR ( AP.DateFin >= '" . $hpStart . "' AND AP.DateFin < '" . $hpStop . "' ) 
                OR ( AP.DateDebut  < '" . $hpStart . "' AND AP.DateFin >= '" . $hpStop . "' )
            )
        INNER JOIN dbo.WINS_Inscription Ins ON AF.Id_Inscription = Ins.Id_Inscription
        LEFT JOIN WINS_InscriptionAdresse ON WINS_InscriptionAdresse.Id_Inscription = Ins.Id_Inscription
        LEFT JOIN Coordonnees ON Coordonnees.Id_Coordonnees = WINS_InscriptionAdresse.Id_Coordonnees
        INNER JOIN	dbo.PERSONNE P ON Ins.Personne_ID = P.Personne_ID
        INNER JOIN Departement DPT 
            ON AP.CodeDepartement=DPT.NoDepartement_K
            AND CONCAT(DPT.Id_Marque,'-',DPT.Id_Region) in ($schoolIgorUids) 
        INNER JOIN CAT_Module MODU ON AP.Id_Module= MODU.Id_Module AND MODU.Code='GEN000'
        INNER JOIN EtablisComptable ETB 
            ON DPT.NoEtabComptable_FK = ETB.NoEtablisCompt_K
--            AND ETB.NoEtablisCompt_K IN ($AccountingEstablishmentIgorUid)
        LEFT JOIN GENC_Valeur SituationIndividu ON SituationIndividu.Id_Valeur = Ins.Id_GENC_SituationIndividu
        LEFT JOIN GENC_Valeur Statut ON Statut.Id_Valeur = Ins.Id_GENC_Statut
        LEFT JOIN GENC_Valeur MotifSortie ON MotifSortie.Id_Valeur = Ins.Id_GENC_MotifSortie
        WHERE
            (
                ( AF.DateDebut >= '" . $hpStart . "' AND AF.DateDebut < '" . $hpStop . "' ) 
                OR ( AF.DateFin >= '" . $hpStart . "' AND AF.DateFin < '" . $hpStop . "' ) 
                OR ( AF.DateDebut  < '" . $hpStart . "' AND AF.DateFin >= '" . $hpStop . "' )
            )
        ";

        $stmt = $this->emSQL->getConnection()->prepare($sql);
        $resultSet = $stmt->executeQuery();

        return $resultSet->fetchAllAssociative();
    }

    public function getIgorStudent(): array
    {
        $hpStart = $this->yearService->getFirstActiveYear()->getStartAt()->format('Y-m-d');
        $hpStop = $this->yearService->getLastActiveYear()->getStopAt()->format('Y-m-d');

        $AccountingEstablishmentIgorUid = $this->getAccountingEstablishmentIgorUid();
        $schoolIgorUids = $this->getSchoolIgorUid(hpSync: true, learning360Sync: true);

        $sql = "
        DECLARE @ServeurId VARCHAR(1)
            = (SELECT TOP 1 Valeur FROM WIGOR_Parametres WHERE Nom = 'ServerId')
        DECLARE @URL_EDT VARCHAR(MAX)
            = (SELECT TOP 1 Valeur FROM WIGOR_Parametres WHERE Nom = 'WS-EDT')
        DECLARE @URL_Enquete VARCHAR(MAX)
            = (SELECT TOP 1 Valeur FROM WIGOR_Parametres WHERE Nom = 'WSApprenant_EEnquete')
        DECLARE @URL_Convention	VARCHAR(MAX)
            = (SELECT TOP 1 Valeur FROM WIGOR_Parametres WHERE Nom = 'WSApprenant_EConvention')
        DECLARE @URL_Certificat	VARCHAR(MAX)
            = (SELECT TOP 1 Valeur FROM WIGOR_Parametres WHERE Nom = 'WSApprenant_ECertificat')
        DECLARE @URL_Absences VARCHAR(MAX)
            = (SELECT TOP 1 Valeur FROM WIGOR_Parametres WHERE Nom = 'WSApprenant_EAbsences')
        ";

        $sql .= "
        SELECT DISTINCT
            PERS.Personne_ID AS igorUid,
            POR.Id_Personne AS igor360Uid,
            PERS.Id_Personne AS igorPersonUid,
            PERS.Nom AS name,
            PERS.Prenom AS firstName,
            PERS.DateNaissance AS birthDate ,
            PERS.Code_INE AS inecode,
            CASE 
                    WHEN PERS.Code_Qualite = 1 THEN
                    'M' 
                    WHEN PERS.Code_Qualite = 2 THEN
                    'F' ELSE 'NB' 
                END AS civility,
            MAX(POR.mailPro) AS professionalEmail,
            CONCAT(
                @URL_EDT, 
                'WebPsDyn.aspx?action=posEDTLMS&serverID=', 
                @ServeurId, 
                '&Tel=', 
                POR.LoginPerso, 
                '&date=', 
                CONVERT(VARCHAR, GETDATE(), 101), 
                '&hashURL=', 
                CONVERT(VARCHAR(MAX), 
                HASHBYTES('SHA2_512', 
                CONCAT(@ServeurId, POR.LoginPerso)), 2)
            ) AS planningUrl,
            CONCAT(@URL_Enquete, 'WebPsDyn.aspx?Action=EENQ_SsoConnect&uid=', POR.LoginPerso) AS surveyUrl,
            CONCAT(@URL_Convention, 'WebPsDyn.aspx?Action=ECDS_SsoConnect&uid=', POR.LoginPerso) AS agreementUrl,
            CONCAT(
                @URL_Certificat, 
                'WebPsDyn.aspx?Action=ECERTIFICAT_SsoConnect&uid=', 
                POR.LoginPerso
            ) AS certificateUrl,
            CONCAT(
                @URL_Absences, 
                'WebPsDyn.aspx?Action=EABSENCE_SsoConnect&uid=', 
                POR.LoginPerso, 
                '&Wigor_IdInscription=', 
                MAX(INS.Id_Inscription)
            ) AS absenceUrl
        FROM WINS_ActionProduction AP
            JOIN Departement DPT 
                ON AP.CodeDepartement = DPT.NoDepartement_K
                AND CONCAT(DPT.Id_Marque,'-',DPT.Id_Region) in ($schoolIgorUids) 
            JOIN WINS_Groupe G ON G.Id_ActionProduction = AP.Id_ActionProduction
            JOIN WINS_Affectation AFF ON AFF.NoActionProd = AP.Code AND AFF.NoGroupe = G.NoGroupe
            JOIN WINS_Inscription INS ON INS.Id_Inscription = AFF.Id_Inscription
            JOIN PERSONNE PERS ON PERS.Personne_ID = INS.Personne_ID
            JOIN lx_PersonnePortail POR ON POR.NoPersonne = PERS.Personne_ID AND POR.Site = @ServeurId
            JOIN EtablisComptable ETB ON DPT.NoEtabComptable_FK = ETB.NoEtablisCompt_K
--                AND ETB.NoEtablisCompt_K IN ($AccountingEstablishmentIgorUid)
            JOIN WINS_Preaffectation PREAFF ON PREAFF.Id_ActionProduction = AP.Id_ActionProduction

            JOIN WINS_PeriodeFormation PF ON PF.Id_PeriodeFormation = INS.Id_PeriodeFormation
            JOIN CAT_ParcoursPeriode C_ParPer ON C_ParPer.Id_ParcoursPeriode = PF.Id_ParcoursPeriode 
            JOIN CAT_ProgrammePeriode C_ProgPer ON C_ProgPer.Id_ProgrammePeriode = C_ParPer.Id_ProgrammePeriode
        	JOIN CAT_Programme C_Prog ON C_Prog.Id_Programme = C_ProgPer.Id_Programme
			JOIN CAT_Cycle	C_Cycle ON C_Cycle.Id_Cycle = C_Prog.Id_Cycle
        
        WHERE 
            ( AP.DateDebut >= '" . $hpStart . "' AND AP.DateDebut <= '" . $hpStop . "' ) 
            OR ( AP.DateFin >= '" . $hpStart . "' AND AP.DateFin <= '" . $hpStop . "' ) 
            OR ( AP.DateDebut  < '" . $hpStart . "' AND AP.DateFin > '" . $hpStop . "' )
        GROUP BY POR.Id_Personne, 
            POR.LoginPerso, 
            PERS.Id_Personne, 
            PERS.Nom, 
            PERS.Prenom, 
            PERS.Personne_ID, 
            PERS.DateNaissance, 
            PERS.Code_INE, 
            PERS.Code_Qualite, 
            PERS.TopHandicap,
            INS.Code_Financement 
        ";

        $stmt = $this->emSQL->getConnection()->prepare($sql);
        $resultSet = $stmt->executeQuery();

        return $resultSet->fetchAllAssociative();
    }

    public function getIgorTeacher($getRequest = false): array|string
    {
        $AccountingEstablishmentIgorUid = $this->getAccountingEstablishmentIgorUid();
        $schoolIgorUids = $this->getSchoolIgorUid(hpSync: true, learning360Sync: false);

        $sql = "
        DECLARE @ServeurId		VARCHAR(1)			= (SELECT TOP 1 Valeur FROM WIGOR_Parametres WHERE Nom = 'ServerId')
        DECLARE @URL_EDT		VARCHAR(MAX)		= (SELECT TOP 1 Valeur FROM WIGOR_Parametres WHERE Nom = 'WS-EDT')
        ";

        $sql .= "
        SELECT DISTINCT
            P.CodePers_K AS igorUid,
            POR.Id_Personne AS igor360Uid,
            replace(replace(replace(P.Titre,'MR','M.'),'MME','Mme'),'MLLE','Mlle') AS civility,
            REPLACE(REPLACE(P.Nom, CHAR(13), ''), CHAR(10), '') AS name,
            REPLACE(REPLACE(P.Prenom, CHAR(13), ''), CHAR(10), '') AS firstName,
            P.DateNaissance AS birthDate,
            isnull(P.mail,'') AS personalEmail,
            isnull(P.mailPro,'') AS professionalEmail,
            CONCAT(
                @URL_EDT, 
                'WebPsDyn.aspx?action=posEDTLMS&serverID=', 
                @ServeurId, 
                '&Tel=', 
                POR.LoginPerso, 
                '&date=', 
                CONVERT(VARCHAR, GETDATE(), 101), 
                '&hashURL=', 
                CONVERT(VARCHAR(MAX), 
                HASHBYTES('SHA2_512', 
                CONCAT(@ServeurId, POR.LoginPerso)), 2)
            ) AS planningUrl            
        FROM Personnel P
        INNER JOIN lx_PersonnePortail POR ON POR.NoPersonne = P.CodePers_K AND POR.Site = @ServeurId
        LEFT JOIN Contrat C ON C.CodePers_FK_K = P.CodePers_K
        LEFT OUTER JOIN LigneContrat LC ON LC.NoContrat_FK_K=C.NoContrat_K AND LC.NoAvenant_FK_K=C.NoAvenant_K
        LEFT JOIN Departement DPT 
            ON DPT.NoDepartement_K = substring(LC.NoAction_FK_K,3,4)
            AND CONCAT(DPT.Id_Marque,'-',DPT.Id_Region) in ($schoolIgorUids)             
            
        LEFT JOIN EtablisComptable ETB ON C.NoEtabComptable_FK = ETB.NoEtablisCompt_K

        WHERE
            P.CodePers_K NOT LIKE 'P%'
            AND P.Nom <> 'A SUPPRIMER'
            AND P.Prenom <> '-'
            AND P.Prenom <> '1'
          
            AND 
                (
                    (
                        C.NoContrat_K IS NOT NULL AND ( C.DateFin is null or C.DateFin>'"
            . $this->yearService->getPreviousYear(nbYear: 2)->getStartAt()->format('Y-m-d') . "' )
--                        AND ETB.NoEtablisCompt_K IN ($AccountingEstablishmentIgorUid)
                    )
                    OR 
                    (
                        C.NoContrat_K IS NULL AND P.DateCreation > '"
            . $this->yearService->getPreviousYear()->getStartAt()->format('Y-m-d') . "'
                    )
                )

        GROUP BY POR.Id_Personne, 
            POR.LoginPerso, 
            P.CodePers_K, 
            P.Nom, 
            P.Prenom, 
            P.Titre, 
            P.DateNaissance, 
            P.mail, 
            P.mailPro, 
            P.NoSSpers, 
            P.Tel, 
            P.TelPortable, 
            P.mobilePro, 
            P.IdEdusign
        ORDER BY igorUid
        ";

        if ($getRequest) {
            return $sql;
        }
        $stmt = $this->emSQL->getConnection()->prepare($sql);
        $resultSet = $stmt->executeQuery();

        return $resultSet->fetchAllAssociative();
    }

    public function getIgorRegion(): array
    {
        $sql = "
        SELECT  
            Region_ID as igorUid,
            Libelle as igorName
        FROM 
           Region R";

        $stmt = $this->emSQL->getConnection()->prepare($sql);
        $resultSet = $stmt->executeQuery();

        return $resultSet->fetchAllAssociative();
    }

    public function getIgorRecoveryCourse(): array
    {
        $sql = "
        SELECT        
            E.NoEmpTps, E.DateJours, E.NoJours, E.NoSemaine, E.NoAction, E.NoGroupe, E.TypeActivite, 
            E.Duree, 
                REPLACE(REPLACE(E.Nom, CHAR(13), ''), CHAR(10), '') as Nom,
                E.NoContrat, E.NoAvenant, E.Salle, E.Batiment, E.Flag, 
                REPLACE(REPLACE(E.Matiere, CHAR(13), ''), CHAR(10), '') as Matiere,
                E.DateFin, 
                REPLACE(REPLACE(E.Commentaire, CHAR(13), ''), CHAR(10), '') as Commentaire, E.Attribut, 
            E.NoCours, E.CodeCours, E.Categorie, E.Nbsalle, E.CommLogistique, E.Serveur_id, E.DateCreation, 
            E.DateMaj, E.IdentMaj, E.Actif, E.EstReporte, E.Id_Teams_URL_Ref, E.IdentCreation
        FROM LigneEmpTps E
        LEFT JOIN WINS_ActionProduction AP ON AP.Code=E.NoAction
        LEFT JOIN Departement D ON AP.CodeDepartement=D.NoDepartement_K
        LEFT JOIN Region R ON D.Id_Region=R.Region_ID
        WHERE 
            (DateJours > '2023-08-01')
            AND 
            -- (R.Libelle='Arras' OR R.Libelle='Angers' OR R.Libelle='Grenoble' OR R.Libelle='Grace')
            (R.Libelle='Grenoble')
        ";

        $stmt = $this->emSQL->getConnection()->prepare($sql);
        $resultSet = $stmt->executeQuery();

        return $resultSet->fetchAllAssociative();
    }

    public function getIgorCourse($startAt, $stopAt, $apCodes): array
    {
        $sql = "
        SELECT 
            LigneEmpTps.NoCours AS igorUid,
            DateJours AS startAt,
            DateFin AS stopAt,
            NoAction AS actionProductionCode,
            NoGroupe AS groupNumber,
            TypeActivite AS activityType,
            NoContrat AS contractIgorUid,
            NoAvenant AS amendmentContractNumber,
            Nom AS teacherName, 
            Matiere AS courseModule,
            IdentCreation AS usr,
            STRING_AGG(S.SALLE_K, ';') WITHIN GROUP (ORDER BY S.SALLE_K) AS classroomIgorUids
        FROM LigneEmpTps
        LEFT OUTER JOIN WigorSalles..GRS_RESERVATION R ON LigneEmpTps.NoCours = R.COURS_FK
        LEFT OUTER JOIN WigorSalles..GRS_SALLES S ON R.SALLE_FK = S.SALLE_K
        WHERE 
            LigneEmpTps.NoAction in ($apCodes) 
            and DateJours > '" . $startAt->format('Y-m-d') . "' 
            and DateJours < '" . $stopAt->format('Y-m-d') . "'
        GROUP BY 
            LigneEmpTps.NoCours,
            DateJours,
            DateFin,
            NoAction,
            NoGroupe,
            TypeActivite,
            NoContrat,
            NoAvenant,
            Nom,
            Matiere,
            IdentCreation
        ;";

        $stmt = $this->emSQL->getConnection()->prepare($sql);
        $resultSet = $stmt->executeQuery();
        $datas = $resultSet->fetchAllAssociative();

        //index with igorUid
        $igorCoursesFromIgor = array_combine(array_column($datas, 'igorUid'), $datas);

        return $igorCoursesFromIgor;
    }

    public function getIgorRecoveryCourseClassroom(): array
    {
        $sql = "
        SELECT 
            COURS_FK, 
            SALLE_FK 
        FROM WigorSalles..GRS_RESERVATION RES 
        
        WHERE        
            COURS_FK IN (
                SELECT        
                    E.NoCours
                FROM LigneEmpTps E
                LEFT JOIN WINS_ActionProduction AP ON AP.Code=E.NoAction
                LEFT JOIN Departement D ON AP.CodeDepartement=D.NoDepartement_K
                LEFT JOIN Region R ON D.Id_Region=R.Region_ID
                WHERE 
                    (DateJours > '2023-08-01')
                    AND CodeCours!=0 
                    AND 
                    (R.Libelle='Arras' OR R.Libelle='Angers' OR R.Libelle='Grenoble' OR R.Libelle='Grace')
            )
        ";

        $stmt = $this->emSQL->getConnection()->prepare($sql);
        $resultSet = $stmt->executeQuery();

        return $resultSet->fetchAllAssociative();
    }

    public function getListTeacherClassGroup(Year $year, Region $region): array
    {
        $sql = "SELECT DISTINCT
                p.CodePers_K AS teacher,
                g.Id_Groupe AS classGroup
            FROM LigneEmpTps let
            INNER JOIN WINS_ActionProduction ap ON let.NoAction = ap.Code
            INNER JOIN Departement d ON d.NoDepartement_K = ap.CodeDepartement
            INNER JOIN WIGOR_Marques m ON m.Id = d.Id_Marque
            INNER JOIN Region r ON r.Region_ID = d.Id_Region
            INNER JOIN Contrat c ON let.NoContrat = c.NoContrat_K 
                AND let.NoAvenant = c.NoAvenant_K
            INNER JOIN Personnel p ON c.CodePers_FK_K = p.CodePers_K
            INNER JOIN WINS_Groupe g ON g.Id_ActionProduction = ap.Id_ActionProduction 
                AND g.NoGroupe = let.NoGroupe
            WHERE r.Region_ID = :regionId
                AND CONVERT(date, let.DateJours, 103) > :startAt
                AND CONVERT(date, let.DateJours, 103) < :stopAt
        ";

        $stmt = $this->emSQL->getConnection()->prepare($sql);
        $resultSet = $stmt->executeQuery([
            'regionId' => $region->getId(),
            'startAt' => $year->getStartAt()->format('Y-m-d'),
            'stopAt' => $year->getStopAt()->format('Y-m-d'),
        ]);

        return $resultSet->fetchAllAssociative();
    }

    public function getGroupFlDataSources(Year $currentYear, Year $previousYear): array
    {
        $schoolIgorUids = $this->getSchoolIgorUid(hpSync: true, learning360Sync: true);
        $sql = "SELECT DISTINCT
            ap.Id_ActionProduction GROUP_ID,
            SUBSTRING(ap.Libelle, 1, 38) GROUP_SHORT_NAME,
            ap.Code GROUP_MIDDLE_NAME,
            ap.Libelle GROUP_LONG_NAME,
            ap.DateDebut START_AT,
            ap.DateFin STOP_AT,
            ap.EffectifMaximum MAX_WORKFORCE,
            ae.CodeIgor CODE_SITE,
            CONCAT(m.Id, program_level.Id_Niveau) TRAINING_CODE
            FROM WINS_PeriodeFormation pf
            INNER JOIN Departement d ON d.NoDepartement_K = pf.CodeDepartement
                AND CONCAT(d.Id_Marque,'-',d.Id_Region) IN ($schoolIgorUids)
            INNER JOIN WIGOR_Marques m ON m.Id = d.Id_Marque
            INNER JOIN WINS_Preaffectation pa 
                ON pa.Id_PeriodeFormation = pf.Id_PeriodeFormation AND pa.EstPublic != 2
            INNER JOIN WINS_ActionProduction ap ON ap.Id_ActionProduction = pa.Id_ActionProduction
            INNER JOIN CAT_Module mod ON mod.Id_Module = ap.Id_Module AND mod.Code = 'GEN000'
            INNER JOIN WINS_Groupe ap_group 
                ON ap_group.Id_ActionProduction = ap.Id_ActionProduction AND ap_group.NoGroupe = '10'
            INNER JOIN GENC_Valeur pf_status ON pf_status.Id_Valeur = pf.Id_GENC_Statut
            INNER JOIN CAT_ParcoursPeriode course_period ON course_period.Id_ParcoursPeriode = pf.Id_ParcoursPeriode
            INNER JOIN CAT_Parcours course ON course.Id_Parcours = course_period.Id_Parcours
            INNER JOIN CAT_Programme program ON program.Id_Programme = course.Id_Programme
            INNER JOIN CAT_ProgrammePeriode program_period ON program_period.Id_Programme = program.Id_Programme
            INNER JOIN CAT_Cycle cycle ON  cycle.Id_Cycle = program.Id_Cycle
            INNER JOIN CAT_Niveau program_level ON program_level.Id_Niveau = cycle.Id_Niveau
            INNER JOIN CAT_Niveau program_level_period ON program_level_period.Id_Niveau = program_period.Id_Niveau
            INNER JOIN EtablissementComptable ae ON ae.CodeIgor = d.NoEtabComptable_FK
            WHERE mod.Code IS NOT NULL
                AND ap.DateDebut <= ? 
                AND ap.DateFin >= ?
        ";

        /** @var Connection $connection */
        $connection = $this->emSQL->getConnection();
        $stmt = $connection->prepare($sql);
        $resultSet = $stmt->executeQuery([
            $currentYear->getStopAt()->format('Y-m-d'),
            $previousYear->getStartAt()->format('Y-m-d'),
        ]);

        return $resultSet->fetchAllAssociative();
    }

    public function getTrainingCatalogDataSources(Year $currentYear, Year $previousYear): array
    {
        $sql = "SELECT DISTINCT
            CONCAT(m.Id, program_level.Id_Niveau) EXTERNAL_TRAINING_ID,
            m.LibelleLong BRAND,
            program_level_period.Libelle PROGRAM_LEVEL,
            m.Id ACTIVITY_SECTOR_CODE
            FROM WINS_PeriodeFormation pf
            INNER JOIN Departement d ON d.NoDepartement_K = pf.CodeDepartement
            INNER JOIN WIGOR_Marques m ON m.Id = d.Id_Marque
            INNER JOIN WINS_Preaffectation pa ON pa.Id_PeriodeFormation = pf.Id_PeriodeFormation AND pa.EstPublic != 2
            INNER JOIN WINS_ActionProduction ap ON ap.Id_ActionProduction = pa.Id_ActionProduction
            INNER JOIN CAT_Module mod ON mod.Id_Module = ap.Id_Module AND mod.Code = 'GEN000'
            INNER JOIN WINS_Groupe ap_group 
                ON ap_group.Id_ActionProduction = ap.Id_ActionProduction AND ap_group.NoGroupe = '10'
            INNER JOIN GENC_Valeur pf_status ON pf_status.Id_Valeur = pf.Id_GENC_Statut
            INNER JOIN CAT_ParcoursPeriode course_period ON course_period.Id_ParcoursPeriode = pf.Id_ParcoursPeriode
            INNER JOIN CAT_Parcours course ON course.Id_Parcours = course_period.Id_Parcours
            INNER JOIN CAT_Programme program ON program.Id_Programme = course.Id_Programme
            INNER JOIN CAT_ProgrammePeriode program_period ON program_period.Id_Programme = program.Id_Programme
            INNER JOIN CAT_Cycle cycle ON cycle.Id_Cycle = program.Id_Cycle
            INNER JOIN CAT_Niveau program_level ON program_level.Id_Niveau = cycle.Id_Niveau
            INNER JOIN CAT_Niveau program_level_period ON program_level_period.Id_Niveau = program_period.Id_Niveau
            INNER JOIN EtablissementComptable ae ON ae.CodeIgor = d.NoEtabComptable_FK
            WHERE mod.Code IS NOT NULL
                AND pf.DateDebut <= ? 
                AND pf.DateFin >= ?
        ";

        /** @var Connection $connection */
        $connection = $this->emSQL->getConnection();
        $stmt = $connection->prepare($sql);
        $resultSet = $stmt->executeQuery([
            $currentYear->getStopAt()->format('Y-m-d'),
            $previousYear->getStartAt()->format('Y-m-d'),
        ]);

        return $resultSet->fetchAllAssociative();
    }
}
