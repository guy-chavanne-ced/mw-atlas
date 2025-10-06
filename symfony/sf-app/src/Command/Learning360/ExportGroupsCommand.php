<?php

namespace App\Command\Learning360;

use App\Entity\Igor\Brand;
use App\Entity\School;
use App\Repository\Hp\PromotionRepository;
use App\Repository\Hp\TdRepository;
use App\Repository\Igor\BrandRepository;
use App\Repository\SchoolRepository;
use App\Repository\TrainingPeriodRepository;
use App\Service\Learning360\SynchronizationService;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\NonUniqueResultException;
use Psr\Log\LoggerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Helper\ProgressBar;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\ConsoleOutput;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Lock\LockFactory;

#[AsCommand(name: 'app:l360:export:groups', description: 'Exports groups to 360Learning')]
class ExportGroupsCommand extends L360MwCommand
{
    public function __construct(
        private readonly SynchronizationService $synchronizationService,
        private readonly BrandRepository $brandRepository,
        private readonly TrainingPeriodRepository $trainingPeriodRepository,
        private readonly SchoolRepository $schoolRepository,
        private readonly PromotionRepository $promotionRepository,
        private readonly TdRepository $tdRepository,
        EntityManagerInterface $entityManager,
        LoggerInterface $logger,
        LockFactory $lockFactory,
    ) {
        parent::__construct(
            entityManager: $entityManager,
            logger: $logger,
            lockFactory: $lockFactory
        );
    }

    protected function configure(): void
    {
        parent::configure();

        $this
            ->addOption(
                name: 'brand-id',
                shortcut: null,
                mode: InputOption::VALUE_REQUIRED,
                description: 'Export a single brand by id'
            )
            ->addOption(
                name: 'school-id',
                shortcut: null,
                mode: InputOption::VALUE_REQUIRED,
                description: 'Export a single school by id'
            )
            ->addOption(
                name: 'training-period-id',
                shortcut: null,
                mode: InputOption::VALUE_REQUIRED,
                description: 'Export a single training period by id'
            )
            ->addOption(
                name: 'promotion-id',
                shortcut: null,
                mode: InputOption::VALUE_REQUIRED,
                description: 'Export a single promotion by id'
            )
            ->addOption(
                name: 'td-id',
                shortcut: null,
                mode: InputOption::VALUE_REQUIRED,
                description: 'Export a single td by id'
            );
    }

    /**
     * @param InputInterface $input
     * @param OutputInterface $output
     * @return int
     * @throws NonUniqueResultException
     * @todo make new queries in each repositories to find only necessary data
     */
    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $this->io->title('-[ ATLAS -> 360Learning : EXPORT GROUPS ]-');

        $options = [
            'brand' => $input->getOption('brand-id'),
            'school' => $input->getOption('school-id'),
            'training_period' => $input->getOption('training-period-id'),
            'promotion' => $input->getOption('promotion-id'),
            'td' => $input->getOption('td-id'),
        ];

        $provided = array_filter($options);
        if (count($provided) > 1) {
            $this->io->error(
                'You can only specify ONE of: --brand-id, --school-id, --training-period-id, --promotion-id, --td-id.'
            );
            return Command::FAILURE;
        }

        $groupList = [];

        if (count($provided) === 0) {
            $groupList = [
                'brands' => $this->brandRepository->findAll(),
                'schools' => $this->schoolRepository->findSchoolsFor360LearningExport(),
                'training_periods' => $this->trainingPeriodRepository->findTrainingPeriodsFor360LearningExport(),
                'promotions' => $this->promotionRepository->findPromotionsFor360LearningExport(),
                'td' => $this->tdRepository->findTdsFor360LearningExport(),
            ];
        } else {
            $key = array_key_first($provided);
            $id = $provided[$key];
            switch ($key) {
                case 'brand':
                    $entity = $this->brandRepository->find($id);
                    $groupList = ['brands' => $entity ? [$entity] : []];
                    break;
                case 'school':
                    $entity = $this->schoolRepository->find($id);
                    $groupList = ['schools' => $entity ? [$entity] : []];
                    break;
                case 'training_period':
                    $entity = $this->trainingPeriodRepository->find($id);
                    $groupList = ['training_periods' => $entity ? [$entity] : []];
                    break;
                case 'promotion':
                    $entity = $this->promotionRepository->find($id);
                    $groupList = ['promotions' => $entity ? [$entity] : []];
                    break;
                case 'td':
                    $entity = $this->tdRepository->find($id);
                    $groupList = ['td' => $entity ? [$entity] : []];
                    break;
            }

            if (isset($groupList) && empty(array_filter($groupList))) {
                $this->io->error("No entity found with id $id for $key");
                return Command::FAILURE;
            }
        }

        $persistCount = 0;
        $groupsCount = array_sum(array_map(callback: 'count', array: $groupList));
        $this->io->writeln("$groupsCount groups to export");

        $progressBar = new ProgressBar(new ConsoleOutput(), $groupsCount);
        $progressBar->start();

        foreach ($groupList as $index => $group) {
            $normalizedIndexString = ucfirst(string: str_replace(search: '_', replace: ' ', subject: $index));
            $this->io->writeln(sprintf("\nExporting %s", $normalizedIndexString));

            foreach ($group as $item) {
                $progressBar->advance();
                if ($item instanceof Brand || $item instanceof School || $item->isInIgor()) {
                    if ($this->synchronizationService->synchronize($item)) {
                        $persistCount++;
                        $this->entityManager->persist($item);
                        if ($persistCount % 500 === 0 && $persistCount > 0) {
                            $this->entityManager->flush();
                        }
                    }
                }
            }
        }

        $this->entityManager->flush();
        $progressBar->finish();
        $this->result = json_encode([
            'compute' => $groupsCount,
            'sync' => $persistCount
        ], JSON_PRETTY_PRINT);
        return Command::SUCCESS;
    }
}
