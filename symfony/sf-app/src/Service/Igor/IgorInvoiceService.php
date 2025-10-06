<?php

namespace App\Service\Igor;

use Doctrine\Persistence\ManagerRegistry;
use Doctrine\Persistence\ObjectManager;

class IgorInvoiceService
{
    private ObjectManager $emSQL;

    public function __construct(ManagerRegistry $doctrine)
    {
        $this->emSQL = $doctrine->getManager('sql_server');
    }

    public function getIgorInvoice(): array
    {
        $sql = "
select distinct *
	from 
		(
			select 
				U.Nom RF_Nom
				, U.Prenom RF_Prenom
				, U.Email RF_mail
				, F.NoFacture_K
				, c.NoClient_K 
				, CONVERT(date, F.DateFacture,103) datefacture 
				, F.Typefacture
				, F.NomRaisonSoc 
				, F.TypeClient
				, P.Nom APPRENANT_Nom
				, P.Prenom APPRENANT_Prénom
				, isnull(c.NoSiret,'') siret 
				,case 
					when F.TypeClient IN('O','C') then
						case 
							when( c.NoSiret is null) then 'SIRET VIDE'
							when( len( c.NoSiret) <> 14) then 'PB SIRET'
							ELSE ''
						END
					ELSE ''
				end Cas

			from FACT_EnteteFacture F
				join CompteClient c on F.NoClient_FK =c.NoClient_K
				join ADA_User U on F.CodeUtilisateur=U.IdSpy
				join WINS_Inscription I on I.NoInscription_K = F.NoInscription_FK
				join PERSONNE P on I.Personne_ID=P.Personne_ID

			where F.StatutFacture<>3
			and YEAR(F.DateFacture) >='2023'
			and F.TypeClient in ('O','C')
		) req 

        where req.Cas='PB SIRET'  OR  req.Cas='SIRET VIDE'        
        ";

        $stmt = $this->emSQL->getConnection()->prepare($sql);
        $resultSet = $stmt->executeQuery();

        return $resultSet->fetchAllAssociative();
    }
}
