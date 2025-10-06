<?php

namespace App\Command\SyncMwAndHp;

use App\Entity\Company;
use App\Service\Hyperplanning\HpCompanyService;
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
    name: 'app:MwToHp:company',
    description: 'Sync companies from Mw to Hp',
)]
class CompanySyncCommand extends HpSyncCommand
{
    #[Required] public HpCompanyService $hpService;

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
        $this->io->title('-[ MW -> HP: SYNC COMPANIES ]-');

        $year = $this->getYear($input);
        if (!$year) {
            return Command::FAILURE;
        }

        $this->hpService->init($year, $this->hpParameters);

        ['objects' => $companies, 'error' => $error]
            = $this->getFromCommandLine(Company::class, $input, $year);

        if (isset($error)) {
            $this->io->error($error);
            return Command::FAILURE;
        }

        !isset($companies)
        && $companies = $this->entityManager->getRepository(Company::class)->findForHpSync($year);

        $this->io->writeln(count($companies) . ' companies to sync');

        $progressBar = new ProgressBar(new ConsoleOutput(), count($companies));
        $progressBar->start();

        $count = 0;
        foreach ($companies as $company) {
            $progressBar->advance();
            if ($this->hpService->companySync($company, $year)) {
                $count++;
                $this->entityManager->persist($company);
                $count % 500 === 0 && $count > 0
                && $this->entityManager->flush();
            }
        }
        $progressBar->finish();
        $this->entityManager->flush();

        $this->result = json_encode(['compute' => count($companies), 'sync' => $count], JSON_PRETTY_PRINT);

        return Command::SUCCESS;
    }
}
