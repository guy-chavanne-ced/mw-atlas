<?php

namespace App\Service;

use App\Entity\ActionProduction;
use App\Entity\Contract;
use App\Entity\ContractLine;
use App\Entity\Coordinator;
use App\Entity\Hp\LogCourseHpSync;
use App\Entity\AccountingEstablishment;
use App\Entity\Igor\Course;
use App\Entity\Teacher;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Contracts\Service\Attribute\Required;

class AssignContractService
{
    #[Required] public EntityManagerInterface $entityManager;

    public function __construct(public array $courseType)
    {
    }

    public function check(Course $course): bool
    {
        $prevContractId = $course->getContractLine()?->getId();
        $persist = $this->assignContract($course);
        if ($persist) {
            if ($prevContractId != $course->getContractLine()?->getId()) {
                $log = new LogCourseHpSync();
                $log
                    ->setAction($course->getIgorUid() ? 'UPDATE' : 'CREATION')
                    ->setCourse($course)
                    ->setPayload(
                        json_encode([
                            'prevContractId' => $prevContractId,
                            'currentContractId' => $course->getContractLine()?->getId()
                        ])
                    );

                $course->addLogsCourseHpSync($log);
                $this->entityManager->persist($log);
            }
            $this->entityManager->persist($course);
        }

        return $persist;
    }

    public function checkApCourses(ActionProduction $ap): void
    {
        $courses = $this->entityManager->getRepository(Course::class)
            ->getForCoordinatorCheck($ap, $this->courseType);

        $persist = false;
        /** @var Course $course */
        foreach ($courses as $course) {
            if (!$course->getHpUid()) {
                continue;
            }

            $this->check($course) && $persist = true;
        }

        $persist
        && $this->entityManager->flush();
    }

    public function checkTeacherCourses(Teacher $teacher): void
    {
        $persist = false;
        /** @var Course $course */
        foreach ($teacher->getCourses() as $course) {
            if (!$course->getHpUid()) {
                continue;
            }

            $this->check($course) && $persist = true;
        }

        $persist
        && $this->entityManager->flush();
    }

    public function assignContract(Course $course): bool
    {
        if (!$course->getClassGroup()) {
            return false;
        }
        if (!$course->getTeacher()) {
            $persist = false;

            $year = $course->getWeek()->getYear();
            if (in_array($course->getActivityType(), $this->courseType)) {
                $contractsMatch = [];
                $contractsMatchIgorUids = [];
                $contractsNotMatchIgorUids = [];
                $coordinators
                    = $course->getPromotion()?->getActionProduction()?->getCoordinators($year)
                    ?: $course->getTd()?->getActionProduction()?->getCoordinators($year);
                /** @var Coordinator $coordinator */
                $coordinator = $coordinators->count() === 1 ? $coordinators->first() : null;

                /** @var Contract $contract */
                foreach ($coordinator?->getTeacher()->getContracts() ?: [] as $contract) {
                    if (
                        ($contract->getStartAt() < $course->getStartAt())
                        and ($contract->getStopAt() === null or $contract->getStopAt() > $course->getStartAt())
                        and $contract->getStatus() !== 'Annulé'
                    ) {
                        $contractsMatch[] = $contract;
                        $contractsMatchIgorUids[] = $contract->getYpareoUid();
                    } else {
                        $contractsNotMatchIgorUids[] = $contract->getYpareoUid();
                    }
                }

                if (count($contractsMatch) === 1) {
                    if ($course->getContractLine()?->getContract() !== $contractsMatch[0]) {
                        $course->getContractLine()->setContract($contractsMatch[0]);
                        $course->setJsonDiag(
                            json_encode([
                                'coordinator' => $coordinator->getTeacher()->getIgorUid(),
                                'contractsNotMatch' => $contractsNotMatchIgorUids,
                                'contractsMatch' => $contractsMatchIgorUids,
                                'result' => $contractsMatch[0]->getYpareoUid(),
                            ], JSON_PRETTY_PRINT)
                        );
                        $persist = true;
                    }
                } else {
                    if ($course->getContractLine()?->getContract() !== null) {
                        $course->getContractLine()->setContract(null);
                        $course->setJsonDiag(
                            json_encode([
                                'coordinator' => $coordinator?->getTeacher()->getIgorUid(),
                                'contractsNotMatch' => $contractsNotMatchIgorUids,
                                'contractsMatch' => $contractsMatchIgorUids,
                                'result' => null,
                            ], JSON_PRETTY_PRINT)
                        );

                        $persist = true;
                    }
                }
            } else {
                if ($course->getContractLine()?->getContract() !== null) {
                    $course->getContractLine()->setContract(null);
                    $course->setJsonDiag(
                        json_encode([
                            'coordinator' => null,
                            'result' => null,
                        ], JSON_PRETTY_PRINT)
                    );
                    $persist = true;
                }
            }
            return $persist;
        }

        $toAssign = [];

        $courseInfos = $this->getCourseInfo($course);
        $contractsFlags = $this->flagContracts($course, $courseInfos);

        //2.3.5
        //Brand Establishments
        //CDU_CDJ_CI_TI
        //apMatch
        $contractsId = array_values(
            array_intersect(
                $contractsFlags['brandEstablishmentsMatch'],
                $contractsFlags['contractType CDU_CDJ_CI_TI'],
                $contractsFlags['apMatch'],
                $contractsFlags['courseTypeMatch'],
            )
        );
        (count($contractsId) === 1)
        && $toAssign[] = $contractsId[0];

        //9
        //Brand Establishments
        //GRAT_INV_SURV
        $contractsId = array_values(
            array_intersect(
                $contractsFlags['brandEstablishmentsMatch'],
                $contractsFlags['contractType GRAT_INV_SURV'],
            )
        );
        (count($contractsId) === 1)
        && $toAssign[] = $contractsId[0];

        //10.11
        //CDD_CDI
        $contractsId = array_values(
            array_intersect(
                $contractsFlags['brandEstablishmentsMatch'],
                $contractsFlags['contractType CDD_CDI'],
            )
        );
        (count($contractsId) === 1)
        && $toAssign[] = $contractsId[0];

        //17
        //CDD_CDI
        $contractsId = array_values(
            array_intersect(
                $contractsFlags['establishmentCeD'],
                $contractsFlags['contractType CDD_CDI'],
            )
        );
        (count($contractsId) === 1)
        && $toAssign[] = $contractsId[0];

        //15
        //Etab NEANT
        //GRAT-INV-SURV
        $contractsId = array_values(
            array_intersect(
                $contractsFlags['establishmentNeant'],
                $contractsFlags['contractType GRAT_INV_SURV'],
            )
        );
        (count($contractsId) === 1)
        && $toAssign[] = $contractsId[0];

        $jsonDiag = $this->getJsonDiag($course, $contractsFlags, $toAssign);

        if (count($toAssign) === 1) {
            //assign contract

            if ($course->getContractLine()?->getContract()?->getId() === $toAssign[0]) {
                if ($course->getJsonDiag() === $jsonDiag) {
                    return false;
                } else {
                    $course->setJsonDiag($jsonDiag);
                    return true;
                }
            } else {
                $course->getContractLine()
                    ?->setContract($this->entityManager->getReference(Contract::class, $toAssign[0]));
                $course->setJsonDiag($jsonDiag);
                return true;
            }
        } else {
            //unassign contract

            if ($course->getContractLine()?->getContract()) {
                $course->getContractLine()->setContract(null);
                $course->setJsonDiag($jsonDiag);
                return true;
            } else {
                if ($course->getJsonDiag() === $jsonDiag) {
                    return false;
                } else {
                    $course->setJsonDiag($jsonDiag);
                    return true;
                }
            }
        }
    }

    private function getCourseInfo(Course $course): array
    {
        $courseInfos = [];
        $courseInfos['brand'] = $course->getClassGroup()->getActionProduction()->getTrainingPeriod()?->getBrand();
        $courseInfos['campus'] = $course->getClassGroup()
            ->getActionProduction()->getTrainingPeriod()?->getRegion()?->getCampus();
        $courseInfos['ap'] = $course->getClassGroup()->getActionProduction();
        $courseInfos['type'] = $course->getActivityType();
        $courseInfos ['teacher'] = $course->getTeacher();

        $brandEstablishments = $this->entityManager->getRepository(AccountingEstablishment::class)
            ->getByBrand($course->getClassGroup()->getActionProduction()->getTrainingPeriod()?->getBrand());
        $brandEstablishmentsId = array_reduce(
            $brandEstablishments,
            function ($carry, AccountingEstablishment $establishment) {
                $carry[] = $establishment->getId();
                return $carry;
            },
            []
        );
        $courseInfos['brandEstablishmentsId'] = array_unique($brandEstablishmentsId);

        $accountingEstablishments = $this->entityManager->getRepository(AccountingEstablishment::class)
            ->getByBrandAndCampus($courseInfos['brand'], $courseInfos['campus']);
        $courseInfos['courseEstablishments'] = ['ASSO' => null, 'SA' => null];
        foreach ($accountingEstablishments as $accountingEstablishment) {
            $accountingEstablishment->isIsAsso()
                ? $courseInfos['courseEstablishments']['ASSO'] = $accountingEstablishment
                : $courseInfos['courseEstablishments']['SA'] = $accountingEstablishment;
        }

        return $courseInfos;
    }

    private function getJsonDiag($course, $contractsFlags, $toAssign)
    {
        $idsTranspose = [];
        /** @var Contract $contract */
        foreach ($course->getTeacher()->getContracts() as $contract) {
            $idsTranspose[$contract->getId()] = $contract->getYpareoUid();
        }

        $diag = [];
        foreach (array_keys($contractsFlags) as $key) {
            !key_exists($key, $diag)
            && $diag[$key] = [];

            foreach ($contractsFlags[$key] as $contractId) {
                $diag[$key][] = $idsTranspose[$contractId];
            }
        }
        $diag['result'] = [];
        foreach ($toAssign as $contractId) {
            $diag['result'][] = $idsTranspose[$contractId];
        }

        return json_encode($diag, JSON_PRETTY_PRINT);
    }

    private function flagContracts(Course $course, $courseInfos): array
    {
        $contractsFlags = [
            'datesNotMatch' => [],
            'brandEstablishmentsMatch' => [],
            'establishmentMatch' => [],
            'establishmentNeant' => [],
            'establishmentCeD' => [],
            'apMatch' => [],
            'brandMatch' => [],
            'courseTypeMatch' => [],
            'contractType CDU_CDJ_CI_TI' => [],
            'contractType GRAT_INV_SURV' => [],
            'contractType CDD_CDI' => [],
            'contractType Other' => [],
        ];

        /** @var Contract $contract */
        foreach ($course->getTeacher()->getContracts() as $contract) {
            $dateMatch = (($contract->getStartAt() < $course->getStartAt())
                and ($contract->getStopAt() === null or $contract->getStopAt() > $course->getStartAt())
                and $contract->getStatus() !== 'Annulé'
            );

            if (!$dateMatch) {
                $contractsFlags['datesNotMatch'][] = $contract->getId();
                continue;
            }

            $apMatch = false;
            $courseTypeMatch = false;
            $brandMatch = false;
            /** @var ContractLine $line */
            foreach ($contract->getContractLines() as $line) {
                if ($line->getActionProduction() === $courseInfos['ap']) {
                    $apMatch = true;
                }
                if ($line->getActivityCode() === $courseInfos['type']) {
                    $courseTypeMatch = true;
                }
                if ($line->getBrand() === $courseInfos['brand']) {
                    $brandMatch = true;
                }
            }

            $apMatch
            && $contractsFlags['apMatch'][] = $contract->getId();

            $courseTypeMatch
            && $contractsFlags['courseTypeMatch'][] = $contract->getId();

            $brandMatch
            && $contractsFlags['brandMatch'][] = $contract->getId();
            $standardContractLabel = $contract->getStandardContract()?->getLabel();

            \in_array($standardContractLabel, ['CDU', 'CDJ', 'CI', 'TI'])
            && $contractsFlags['contractType CDU_CDJ_CI_TI'][] = $contract->getId();

            \in_array($standardContractLabel, ['GRAT', 'INV', 'SURV'])
            && $contractsFlags['contractType GRAT_INV_SURV'][] = $contract->getId();

            \in_array($standardContractLabel, ['CDD', 'CDI'])
            && $contractsFlags['contractType CDD_CDI'][] = $contract->getId();

            !\in_array($standardContractLabel, ['CDU', 'CDJ', 'CI', 'TI'])
            && !\in_array($standardContractLabel, ['GRAT', 'INV', 'SURV'])
            && !\in_array($standardContractLabel, ['CDD', 'CDI'])
            && $contractsFlags['contractType Other'][] = $contract->getId();

            $contract->getAccountingEstablishment()?->getName() === 'NEANT'
            && $contractsFlags['establishmentNeant'][] = $contract->getId();

            ($contract->getAccountingEstablishment()?->getName() === 'Réseau C&D'
                || $contract->getAccountingEstablishment()?->getName() === 'Asso C&D')
            && $contractsFlags['establishmentCeD'][] = $contract->getId();

            match ($contract->getAccountingEstablishment()) {
                $courseInfos['courseEstablishments']['ASSO'] => true,
                $courseInfos['courseEstablishments']['SA'] => true,
                default => false,
            }
            && $contractsFlags['establishmentMatch'][] = $contract->getId();

            in_array($contract->getAccountingEstablishment()?->getId(), $courseInfos['brandEstablishmentsId'])
            && $contractsFlags['brandEstablishmentsMatch'][] = $contract->getId();
        }

        return $contractsFlags;
    }
}
