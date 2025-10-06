<?php

namespace App\Command\SyncMwAndHp;

use App\Command\MwCommand;
use App\Service\Hyperplanning\HpService;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Helper\ProgressBar;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\ConsoleOutput;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\Lock\LockFactory;
use Symfony\Contracts\Service\Attribute\Required;

#[AsCommand(
    name: 'app:MwToHp:clearFamilyLabels',
    description: 'Add a short description for your command',
)]
class ClearFamilyLabelsCommand extends MwCommand
{
    #[Required] public HpService $hpService;

    public function __construct(
        EntityManagerInterface $entityManager,
        LoggerInterface $logger,
        LockFactory $lockFactory,
        public $hp_families
    ) {
        parent::__construct($entityManager, $logger, $lockFactory);
    }

    protected function configure(): void
    {
        $this
            ->addOption('family', null, InputOption::VALUE_REQUIRED);
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        $family = $input->getOption('family') ?: null;

        $classnames = [];
        if ($family) {
            foreach ($this->hp_families['family_use'] as $classname => $families) {
                in_array($family, $families) && $classnames[] = $classname;
            }
        }

        $this->hpService->initFamilies([$family]);

        foreach ($classnames as $classname) {
            $io->writeln("remove family $family on $classname");
            $getFunction = match ($classname) {
                'Promotion' => 'ToutesLesPromotions',
                'Td' => 'TousLesTDOptions',
                'Student' => 'TousLesEtudiants',
                'Teacher' => 'TousLesEnseignants',
            };
            $objectType = match ($classname) {
                'Promotion' => 'Promotion',
                'Td' => 'TDOption',
                'Student' => 'Etudiant',
                'Teacher' => 'Enseignant',
            };
            ['res' => $hpUids] = $this->hpService->call($getFunction)();
            $progressBar = new ProgressBar(new ConsoleOutput(), count($hpUids));
            $progressBar->start();
            foreach ($hpUids as $hpUid) {
                $progressBar->advance();
                $this->hpService->setFamilyValues($objectType, $hpUid, [], $family);
            }
            $progressBar->finish();
        }

        $io->writeln("remove labels on family $family");

        $size = 1000;
        $count = 0;
        $labels = array_slice($this->hpService->labels[$family], $size * $count++, $size);

        while (count($labels) != 0) {
            $this->hpService->call('SupprimerTableauDeRubriques')(array_values($labels));

            $labels = array_slice($this->hpService->labels[$family], $size * $count++, $size);
        }

        return Command::SUCCESS;
    }
}
