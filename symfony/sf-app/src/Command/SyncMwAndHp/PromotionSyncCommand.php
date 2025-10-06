<?php

namespace App\Command\SyncMwAndHp;

use App\Entity\Hp\Promotion;
use App\Entity\Igor\ClassGroup;
use App\Service\Hyperplanning\HpPromotionsService;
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
    name: 'app:MwToHp:promotion',
    description: 'Sync Groups from Mw to Hp',
)]
class PromotionSyncCommand extends HpSyncCommand
{
    #[Required] public HpPromotionsService $hpService;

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
        $this->io->title('-[ MW -> HP: SYNC PROMOTIONS ]-');

        $year = $this->getYear($input);
        if (!$year) {
            return Command::FAILURE;
        }

        $this->hpService->init($year, $this->hpParameters);

        ['objects' => $promotions, 'error' => $error]
            = $this->getFromCommandLine(Promotion::class, $input, $year);

        if (isset($error)) {
            $this->io->error($error);
            return Command::FAILURE;
        }

        !isset($promotions)
        && $promotions = $this->entityManager->getRepository(ClassGroup::class)->findForHpSync($year, 'Promotion');

        $this->io->writeln(count($promotions) . " promotions to sync");

        $progressBar = new ProgressBar(new ConsoleOutput(), count($promotions));
        $progressBar->start();

        $countPromotion = 0;
        foreach ($promotions as $promotion) {
            $progressBar->advance();

            if ($this->hpService->promotionSync($promotion, $year)) {
                $countPromotion++;
                $this->entityManager->persist($promotion);
                $countPromotion % 500 === 0 && $countPromotion > 0
                && $this->entityManager->flush();
            }
        }
        $progressBar->finish();
        $this->entityManager->flush();


        //Sync "partitions" with HP
        $promotions = $this->entityManager->getRepository(Promotion::class)->findAll();
        $this->io->writeln('Promotion to sync: ' . count($promotions));

        $progressBar = new ProgressBar(new ConsoleOutput(), count($promotions));
        $progressBar->start();

        $countPartition = 0;
        foreach ($promotions as $promotion) {
            $progressBar->advance();
            if ($this->hpService->partitionsSync($promotion, $year)) {
                $countPartition++;
                $this->entityManager->persist($promotion);
                $countPartition % 500 === 0 && $countPartition > 0
                && $this->entityManager->flush();
            }
        }
        $progressBar->finish();
        $this->entityManager->flush();

        $this->result = json_encode(
            ['compute' => count($promotions), 'syncPromotion' => $countPromotion],
            JSON_PRETTY_PRINT
        );

        return Command::SUCCESS;
    }
}
