<?php

namespace App\Command\SyncMwAndHp;

use App\Entity\Tutor;
use App\Service\Hyperplanning\HpTutorService;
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
    name: 'app:MwToHp:tutor',
    description: 'Sync tutors from Mw to Hp',
)]
class TutorSyncCommand extends HpSyncCommand
{
    #[Required] public HpTutorService $hpService;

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
        $this->io->title('-[ MW -> HP: SYNC TUTORS ]-');

        $year = $this->getYear($input);
        if (!$year) {
            return Command::FAILURE;
        }

        $this->hpService->init($year, $this->hpParameters);

        ['objects' => $tutors, 'error' => $error]
            = $this->getFromCommandLine(Tutor::class, $input, $year);

        if (isset($error)) {
            $this->io->error($error);
            return Command::FAILURE;
        }

        !isset($tutors)
        && $tutors = $this->entityManager->getRepository(Tutor::class)->findForHpSync($year);

        $this->io->writeln(count($tutors) . ' tutors to sync');

        $progressBar = new ProgressBar(new ConsoleOutput(), count($tutors));
        $progressBar->start();

        $count = 0;
        foreach ($tutors as $tutor) {
            $progressBar->advance();
            if ($this->hpService->tutorSync($tutor, $year)) {
                $count++;
                $this->entityManager->persist($tutor);
                $count % 500 === 0 && $count > 0
                && $this->entityManager->flush();
            }
        }
        $progressBar->finish();
        $this->entityManager->flush();

        $this->result = json_encode(['compute' => count($tutors), 'sync' => $count], JSON_PRETTY_PRINT);

        return Command::SUCCESS;
    }
}
