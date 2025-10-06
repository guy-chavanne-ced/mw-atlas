<?php

namespace App\Command\SyncMwAndHp;

use App\Entity\Apprenticeship;
use App\Entity\Company;
use App\Service\Hyperplanning\HpApprenticeshipService;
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
    name: 'app:MwToHp:apprenticeship',
    description: 'Sync apprenticeships from Mw to Hp',
)]
class ApprenticeshipSyncCommand extends HpSyncCommand
{
    #[Required] public HpApprenticeshipService $hpService;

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
        $this->io->title('-[ MW -> HP: SYNC APPRENTICESHIPS ]-');

        $year = $this->getYear($input);
        if (!$year) {
            return Command::FAILURE;
        }

        $this->hpService->init($year, $this->hpParameters);

        ['objects' => $apprenticeships, 'error' => $error]
            = $this->getFromCommandLine(Company::class, $input, $year);

        if (isset($error)) {
            $this->io->error($error);
            return Command::FAILURE;
        }

        !isset($apprenticeships)
        && $apprenticeships = $this->entityManager->getRepository(Apprenticeship::class)->findForHpSync($year);

        $this->io->writeln(count($apprenticeships) . ' apprenticeships to sync');

        $progressBar = new ProgressBar(new ConsoleOutput(), count($apprenticeships));
        $progressBar->start();

        $count = 0;
        foreach ($apprenticeships as $apprenticeship) {
            $progressBar->advance();
            if ($this->hpService->apprenticeshipSync($apprenticeship, $year)) {
                $count++;
                $this->entityManager->persist($apprenticeship);
                $count % 500 === 0 && $count > 0
                && $this->entityManager->flush();
            }
        }
        $progressBar->finish();
        $this->entityManager->flush();

        $this->result = json_encode(['compute' => count($apprenticeships), 'sync' => $count], JSON_PRETTY_PRINT);

        return Command::SUCCESS;
    }
}
