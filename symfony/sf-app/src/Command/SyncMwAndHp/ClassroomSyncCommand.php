<?php

namespace App\Command\SyncMwAndHp;

use App\Entity\Igor\Classroom;
use App\Service\Hyperplanning\HpClassroomService;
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
    name: 'app:MwToHp:classroom',
    description: 'Sync classrooms from Mw to Hp',
)]
class ClassroomSyncCommand extends HpSyncCommand
{
    #[Required] public HpClassroomService $hpService;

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
        $this->io->title('-[ MW -> HP: SYNC CLASSROOMS ]-');

        $year = $this->getYear($input);
        if (!$year) {
            return Command::FAILURE;
        }

        $this->hpService->init($year, $this->hpParameters);

        ['objects' => $classrooms, 'error' => $error]
            = $this->getFromCommandLine(Classroom::class, $input, $year);

        if (isset($error)) {
            $this->io->error($error);
            return Command::FAILURE;
        }

        !isset($classrooms)
        && $classrooms = $this->entityManager->getRepository(Classroom::class)->findAll();

        $this->io->writeln(count($classrooms) . " classrooms to sync");

        $progressBar = new ProgressBar(new ConsoleOutput(), count($classrooms));
        $progressBar->start();

        $count = 0;
        foreach ($classrooms as $k => $classroom) {
            $progressBar->advance();
            if ($this->hpService->classroomSync($classroom, $year)) {
                $count++;
                $this->entityManager->persist($classroom);
                $count % 500 === 0 && $count > 0
                && $this->entityManager->flush();
            }
        }
        $progressBar->finish();
        $this->entityManager->flush();

        $this->result = json_encode(['compute' => count($classrooms), 'sync' => $count], JSON_PRETTY_PRINT);

        return Command::SUCCESS;
    }
}
