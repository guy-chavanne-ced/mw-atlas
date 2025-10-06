<?php

namespace App\Command\SyncMwAndHp;

use App\Entity\Igor\Registration;
use App\Entity\Student;
use App\Service\Hyperplanning\HpRegistrationService;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Lock\LockFactory;
use Symfony\Contracts\Service\Attribute\Required;

#[AsCommand(
    name: 'app:MwToHp:registration',
    description: 'Sync Groups from Mw to Hp',
)]
class RegistrationSyncCommand extends HpSyncCommand
{
    #[Required] public LoggerInterface $logger;
    #[Required] public HpRegistrationService $hpRegistrationService;

    public function __construct(
        public $hpParameters,
        EntityManagerInterface $entityManager,
        LoggerInterface $logger,
        LockFactory $lockFactory
    ) {
        parent::__construct($entityManager, $logger, $lockFactory);
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $this->io->title('-[ MW -> HP: SYNC REGISTRATIONS ]-');

        $year = $this->getYear($input);
        if (!$year) {
            return Command::FAILURE;
        }

        $this->hpRegistrationService->init($year, $this->hpParameters);

        $students = $this->entityManager->getRepository(Student::class)->findForHpRegistrationSync($year);

        $this->io->success(count($students) . ' students to register');

        /** @var Student $student */
        foreach ($students as $k => $student) {
            $hasError = false;

            if (!$student->getHpObject($year)?->getHpUid()) {
                $this->io->writeln("\n{$student->getId()} - {$student->getIgorUid()} - not in HP");
                continue;
            }
            $this->io->writeln("\n{$student->getId()} - {$student->getIgorUid()}");

            $quitClassGroup = [];
            $registrations = $student->getStudentPromotions(merge: true, filterOnToSync: false);
            /** @var Registration $registration */
            foreach ($registrations as $registration) {
                if (!in_array($registration->getClassgroup()->getIgorUid(), $quitClassGroup)) {
                    $quitClassGroup[] = $registration->getClassgroup()->getIgorUid();
                    $this->hpRegistrationService->quitPromotion($registration, $year);
                }
                if (!$this->hpRegistrationService->add($registration, $year)) {
                    $hasError = true;
                }
            }

            $quitClassGroup = [];
            $registrations = $student->getStudentTds(merge: true, filterOnToSync: false);
            /** @var Registration $registration */
            foreach ($registrations as $registration) {
                if (!in_array($registration->getClassgroup()->getIgorUid(), $quitClassGroup)) {
                    $quitClassGroup[] = $registration->getClassgroup()->getIgorUid();
                    $this->hpRegistrationService->quitTd($registration, $year);
                }
                if (!$this->hpRegistrationService->add($registration, $year)) {
                    $hasError = true;
                }
            }

            if (!$hasError) {
                $student->getHpObject($year)->setRegistrationToSync(false);
                $this->entityManager->persist($student);
                if ($k > 0 && $k % 100 == 0) {
                    $this->io->success('flush');
                    $this->entityManager->flush();
                }
            }
        }
        $this->entityManager->flush();

        return Command::SUCCESS;
    }
}
