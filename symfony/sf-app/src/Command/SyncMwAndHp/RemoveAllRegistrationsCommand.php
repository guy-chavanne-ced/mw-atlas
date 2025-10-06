<?php

namespace App\Command\SyncMwAndHp;

use App\Entity\Student;
use App\Service\Hyperplanning\HpRegistrationService;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Helper\ProgressBar;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\ConsoleOutput;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Lock\LockFactory;
use Symfony\Contracts\Service\Attribute\Required;

#[AsCommand(
    name: 'app:MwToHp:registration:remove',
    description: 'Remove all student registrations from Mw to Hp',
)]
class RemoveAllRegistrationsCommand extends HpSyncCommand
{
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
        $year = $this->getYear($input);
        if (!$year) {
            return Command::FAILURE;
        }

        $this->hpRegistrationService->init($year, $this->hpParameters);

        $students = $this->entityManager->getRepository(student::class)->findAll();
        $progressBar = new ProgressBar(new ConsoleOutput(), count($students));
        $progressBar->start();
        foreach ($students as $student) {
            $progressBar->advance();
            $student->isInHp($year) && $this->hpRegistrationService->quitTds($student, $year);
            $student->isInHp($year) && $this->hpRegistrationService->quitPromotions($student, $year);
        }
        $progressBar->finish();

        return Command::SUCCESS;
    }
}
