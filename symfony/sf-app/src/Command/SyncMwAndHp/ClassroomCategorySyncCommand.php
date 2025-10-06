<?php

namespace App\Command\SyncMwAndHp;

use App\Entity\Igor\ClassroomCategory;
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
    name: 'app:MwToHp:classroomCategory',
    description: 'Sync classrooms from Mw to Hp',
)]
class ClassroomCategorySyncCommand extends HpSyncCommand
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
        $this->io->title('-[ MW -> HP: CREATE CLASSROOMS CATEGORIES ]-');

        $year = $this->getYear($input);
        if (!$year) {
            return Command::FAILURE;
        }

        $this->hpService->init($year, $this->hpParameters);

        ['objects' => $categories, 'error' => $error]
            = $this->getFromCommandLine(ClassroomCategory::class, $input, $year);

        if (isset($error)) {
            $this->io->error($error);
            return Command::FAILURE;
        }

        !isset($categories)
        && $categories = $this->entityManager->getRepository(ClassroomCategory::class)->findall();

        $this->io->writeln(count($categories) . " classrooms Categories to sync : ");

        $progressBar = new ProgressBar(new ConsoleOutput(), count($categories));
        $progressBar->start();

        $count = 0;
        /** @var ClassroomCategory $category */
        foreach ($categories as $category) {
            $progressBar->advance();
            if ($this->hpService->classroomCategorySync($category, $year)) {
                $count++;
                $this->entityManager->persist($category);
                $count % 500 === 0 && $count > 0
                && $this->entityManager->flush();
            };

            $category->isInHp($year)
            && $this->hpService->classroomCategoryAddClassrooms($category, $year);
        }
        $progressBar->finish();
        $this->entityManager->flush();

        $this->result = json_encode(['compute' => count($categories), 'sync' => $count], JSON_PRETTY_PRINT);

        return Command::SUCCESS;
    }
}
