<?php

namespace App\Command\SyncMwAndHp;

use App\Entity\Hp\Td;
use App\Entity\Igor\ClassGroup;
use App\Service\Hyperplanning\HpTdService;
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
    name: 'app:MwToHp:td',
    description: 'Sync Groups from Mw to Hp',
)]
class TdSyncCommand extends HpSyncCommand
{
    #[Required] public HpTdService $hpService;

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
        $this->io->title('-[ MW -> HP: SYNC TDS ]-');

        $year = $this->getYear($input);
        if (!$year) {
            return Command::FAILURE;
        }

        $this->hpService->init($year, $this->hpParameters);

        ['objects' => $tds, 'error' => $error]
            = $this->getFromCommandLine(Td::class, $input, $year);

        if (isset($error)) {
            $this->io->error($error);
            return Command::FAILURE;
        }

        !isset($tds)
        && $tds = $this->entityManager->getRepository(ClassGroup::class)->findForHpSync($year, 'Td');

        $this->io->writeln(count($tds) . " tds to sync");

        $progressBar = new ProgressBar(new ConsoleOutput(), count($tds));
        $progressBar->start();

        $count = 0;
        foreach ($tds as $td) {
            $progressBar->advance();
            if ($this->hpService->tdSync($td, $year)) {
                $count++;
                $this->entityManager->persist($td);
                $count % 500 === 0 && $count > 0
                && $this->entityManager->flush();
            }
        }
        $progressBar->finish();
        $this->entityManager->flush();

        $this->result = json_encode(['compute' => count($tds), 'sync' => $count], JSON_PRETTY_PRINT);

        return Command::SUCCESS;
    }
}
