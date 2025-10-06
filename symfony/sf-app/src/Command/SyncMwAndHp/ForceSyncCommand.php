<?php

namespace App\Command\SyncMwAndHp;

use App\Command\MwCommand;
use App\Entity\Hp\HpObject;
use App\Entity\Year;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Lock\LockFactory;

#[AsCommand(
    name: 'app:MwToHp:forceSync',
    description: 'Add a short description for your command',
)]
class ForceSyncCommand extends MwCommand
{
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
            ->addOption('family', null, InputOption::VALUE_REQUIRED)
            ->addOption('object', null, InputOption::VALUE_REQUIRED)
            ->addOption('yearName', null, InputOption::VALUE_REQUIRED, 'yearName');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $family = $input->getOption('family') ?: null;
        $object = $input->getOption('object') ?: null;
        $yearName = $input->getOption('yearName');
        if (!($year = $this->entityManager->getRepository(Year::class)->findOneBy(['name' => $yearName]))) {
            $this->io->error("Cannot find year $yearName");
            return Command::FAILURE;
        }

        $classnames = [];

        if ($object === 'All') {
            foreach ($this->hp_families['family_use'] as $classname => $families) {
                $classnames[] = $classname;
            }
        } else {
            if ($family) {
                foreach ($this->hp_families['family_use'] as $classname => $families) {
                    in_array($family, $families) && $classnames[] = $classname;
                }
            } elseif ($object) {
                $classnames = [$object];
            }
        }


        foreach ($classnames as $classname) {
            $this->entityManager->getRepository(HpObject::class)->markToSync(strtolower($classname), $year);
        }

        return Command::SUCCESS;
    }
}
