<?php

namespace App\Service\Hyperplanning;

use App\Entity\Hp\Promotion;
use App\Entity\Hp\Td;
use App\Entity\Igor\Registration;
use App\Entity\Student;
use App\Entity\Year;
use App\Service\YearService;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;
use Symfony\Contracts\Service\Attribute\Required;

class HpRegistrationService extends HpService
{
    #[Required] public YearService $yearService;

    public function __construct(
        LoggerInterface $logger,
        EntityManagerInterface $entityManager
    ) {
        parent::__construct($logger, $entityManager);
    }

    private function registrationIsOnCurrentYear(Registration $registration)
    {
        return (
            ($registration->getStartAt() >= $this->yearService->getLastDay()
                && $registration->getStopAt() <= $this->yearService->getFirstDay())
            || ($registration->getStartAt() >= $this->yearService->getLastDay()
                && $registration->getStopAt() <= $this->yearService->getFirstDay())
            || ($registration->getStartAt() < $this->yearService->getLastDay()
                && $registration->getStopAt() > $this->yearService->getFirstDay())
        );
    }

    public function add(Registration &$registration, Year $year): bool
    {
        $type = match (get_class($registration->getClassgroup())) {
            Td::class => 'td',
            Promotion::class => 'promotion',
        };

        $this->io->writeln(
            "Add student on $type {$registration->getClassgroup()->getId()} " .
            $registration->getStartAt()->format('Y-m-d') . " - " .
            $registration->getStopAt()->format('Y-m-d')
        );
        if (
            $this->registrationIsOnCurrentYear($registration)
            && $registration->getClassgroup()->getHpObject($year)?->getHpUid()
        ) {
            try {
                if ($registration->getStartAt() < $this->yearService->getFirstDay()) {
                    $start = $this->yearService->getFirstDay();
                } else {
                    $start = $registration->getStartAt();
                }
                $this->io->writeln(
                    "Add on date " .
                    "{$start->format('Y-m-d')}"
                );
                $this->call(
                    match ($type) {
                        'promotion' => 'AjouterEtudiantALaPromotionALaDate',
                        'td' => 'AjouterEtudiantATDOptionALaDate',
                    },
                    $registration
                )(
                    $registration->getStudent()->getHpObject($year)->getHpUid(),
                    $registration->getClassgroup()->getHpObject($year)->getHpUid(),
                    $start->format('Y-m-d')
                );

                if ($registration->getStopAt() < $this->yearService->getLastDay()) {
                    $this->io->writeln(
                        "Remove on date " .
                        "{$registration->getStopAt()->format('Y-m-d')}"
                    );
                    $this->call(
                        match ($type) {
                            'promotion' => 'EnleverEtudiantDeLaPromotionALaDate',
                            'td' => 'EnleverEtudiantDeTDOptionALaDate',
                        },
                        $registration
                    )(
                        $registration->getStudent()->getHpObject($year)->getHpUid(),
                        $registration->getClassgroup()->getHpObject($year)->getHpUid(),
                        $registration->getStopAt()->format('Y-m-d')
                    );
                }
                $registration->setToSync(false);
                return true;
            } catch (\Exception) {
                return false;
            }
        } else {
            $this->io->writeln("Not on {$this->yearService->yearString}");
            return true;
        }
    }

    public function quitTd(Registration $registration, Year $year): void
    {
        $this->io->writeln(
            "EnleverEtudiantDeTDOption {$registration->getStudent()->getId()} {$registration->getClassgroup()->getId()}"
        );
        if (!$registration->getClassgroup()->getHpObject($year)?->getHpUid()) {
            return;
        }
        ['res' => $res, 'error' => $error]
            = $this->call('EnleverEtudiantDeTDOption')(
                $registration->getStudent()->getHpObject($year)->getHpUid(),
                $registration->getClassgroup()->getHpObject($year)->getHpUid()
            );
        $res && $this->io->writeln($res);
        $error && $this->io->writeln($error);
    }

    public function quitPromotion(Registration $registration, Year $year): void
    {
        $this->io->writeln(
            "EnleverEtudiantDeLaPromotion "
            . "{$registration->getStudent()->getId()} {$registration->getClassgroup()->getId()}"
        );
        if (!$registration->getClassgroup()->getHpObject($year)?->getHpUid()) {
            return;
        }
        ['res' => $res, 'error' => $error]
            = $this->call('EnleverEtudiantDeLaPromotion')(
                $registration->getStudent()->getHpObject($year)->getHpUid(),
                $registration->getClassgroup()->getHpObject($year)->getHpUid()
            );
        $res && $this->io->writeln($res);
        $error && $this->io->writeln($error);
    }

    public function quitPromotions(Student $student, Year $year): void
    {
        ['res' => $hpUids] = $this->call('PromotionsEtudiantEntre2Dates')(
            $student->getHpObject($year)->getHpUid(),
            $this->yearService->getFirstDay()->format('Y-m-d'),
            $this->yearService->getLastDay()->format('Y-m-d')
        );

        foreach ($hpUids ?? [] as $hpUid) {
            $this->io->writeln("EnleverEtudiantDeLaPromotion $hpUid");
            ['res' => $res, 'error' => $error]
                = $this->call('EnleverEtudiantDeLaPromotion')($student->getHpObject($year)->getHpUid(), $hpUid);
            $res && $this->io->writeln($res);
            $error && $this->io->writeln($error);
        }
    }

    public function quitTds(Student $student, Year $year): void
    {
        ['res' => $hpUids] = $this->call('TDOptionsEtudiantEntre2Dates')(
            $student->getHpObject($year)->getHpUid(),
            $this->yearService->getFirstDay()->format('Y-m-d'),
            $this->yearService->getLastDay()->format('Y-m-d')
        );

        foreach ($hpUids ?? [] as $hpUid) {
            $this->io->writeln("EnleverEtudiantDeTDOption $hpUid");
            ['res' => $res, 'error' => $error]
                = $this->call('EnleverEtudiantDeTDOption')($student->getHpObject($year)->getHpUid(), $hpUid);
            $res && $this->io->writeln($res);
            $error && $this->io->writeln($error);
        }
    }
}
