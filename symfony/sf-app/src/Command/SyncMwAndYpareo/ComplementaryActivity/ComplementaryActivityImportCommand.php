<?php

namespace App\Command\SyncMwAndYpareo\ComplementaryActivity;

use App\Command\MwCommand;
use App\Entity\ComplementaryActivity;
use App\Entity\Igor\LogIgorImport;
use App\Repository\ComplementaryActivityRepository;
use App\Repository\ContractLineRepository;
use App\Service\Igor\HydratorService;
use App\Service\Ypareo\Provider\ComplementaryActivityProvider;
use App\Service\Ypareo\TypeConverter\ComplementaryActivityTypeConverter;
use Psr\Log\LoggerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Helper\ProgressBar;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\ConsoleOutput;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Contracts\Service\Attribute\Required;

#[AsCommand(
    name: 'app:ypareo:import:complementary-activity',
    description: 'Import complementary activity from Ypareo to Mw',
)]
class ComplementaryActivityImportCommand extends MwCommand
{
    #[Required] public ComplementaryActivityTypeConverter $converter;
    #[Required] public HydratorService $hydratorService;
    #[Required] public ComplementaryActivityRepository $complementaryActivityRepository;
    #[Required] public ContractLineRepository $contractLineRepository;
    #[Required] public ComplementaryActivityProvider $complementaryActivityProvider;
    #[Required] public LoggerInterface $logger;

    private int $countCreate = 0;
    private int $countUpdate = 0;
    private int $countUpToDate = 0;
    private int $countError = 0;
    private int $countIgnore = 0;

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $updatedIds = [];
        $upToDateIds = [];

        $idsBeforeImport = $this->complementaryActivityRepository->getIdsInYpareo();

        $this->io->title('get datas');
        $datas = $this->complementaryActivityProvider->findAll()->toArray([
            'ypareoUid',
            'contract',
            'type',
            'cost',
            'quantity',
            'applicationDate',
            'actionProduction',
        ]);

        $this->io->title('import');

        $progressBar = new ProgressBar(new ConsoleOutput(), \count($datas));
        $progressBar->start();
        $references = [];

        foreach ($datas as $data) {
            $progressBar->advance();
            $uniqKey = $data['ypareoUid'];

            if (\key_exists($uniqKey, $references)) {
                continue;
            }

            $references[$uniqKey] = null;
            $logs = $this->converter->convert($data);

            if (empty($logs)) {
                $complementaryActivity = $this->complementaryActivityRepository->findOneBy([
                    'ypareoUid' => (int) $data['ypareoUid'],
                ]);

                if (null !== $complementaryActivity) {
                    if ($this->hydratorService->isUpToDate($complementaryActivity, $data)) {
                        $this->entityManager->detach($complementaryActivity);
                        $this->countUpToDate++;
                        $upToDateIds[] = $complementaryActivity->getId();

                        continue;
                    }

                    $this->countUpdate++;
                    $updatedIds[] = $complementaryActivity->getId();
                    ;
                } else {
                    $this->countCreate++;
                    $complementaryActivity = new ComplementaryActivity();
                }

                try {
                    $this->hydratorService->setFromArray($complementaryActivity, $data);
                    $contractLine = $this->contractLineRepository->findOneBy([
                        'contract' => $complementaryActivity->getContract(),
                        'actionProduction' => $complementaryActivity->getActionProduction(),
                    ]);

                    if (null !== $contractLine) {
                        $complementaryActivity->setContractLine($contractLine);
                    }

                    $this->entityManager->persist($complementaryActivity);
                } catch (\Exception $e) {
                    $this->countError++;
                    $this->logger->error($e->getMessage());
                }
            } else {
                $message = \sprintf("error during complementary activity import with key <%s>\n", $uniqKey);
                $this->logger->error($message);
                $this->countError++;

                /** @var LogIgorImport $newLog */
                foreach ($logs as $newLog) {
                    $newLog
                        ->setIgorUid($uniqKey)
                        ->setClassname(ComplementaryActivity::class);

                    $log = $this->entityManager->getRepository(LogIgorImport::class)->findOneBy([
                        'message' => $newLog->getMessage(),
                        'igorUid' => $newLog->getIgorUid(),
                        'value' => $newLog->getValue(),
                        'classname' => $newLog->getClassname(),
                        'attribName' => $newLog->getAttribName(),
                    ]) ?: $newLog;

                    $this->entityManager->persist($log);
                }
            }

            if (0 === (($this->countCreate + $this->countUpdate + $this->countError) % 10)) {
                $this->entityManager->flush();
                $this->entityManager->clear();
            }
        }

        $progressBar->finish();
        $notInYpareoIds = \array_diff(
            $idsBeforeImport,
            $upToDateIds,
            $updatedIds,
        );
        $totalCount = $this->countCreate
            + $this->countUpdate
            + $this->countUpToDate
            + $this->countError
            + $this->countIgnore;
        $this->result = \json_encode(
            [
                \sprintf('Create    : %d', $this->countCreate),
                \sprintf('Update    : %d', $this->countUpdate),
                \sprintf('UpToDate  : %d', $this->countUpToDate),
                \sprintf('Error     : %d', $this->countError),
                \sprintf('Delete    : %d', \count($notInYpareoIds)),
                \sprintf('Ignore    : %d', $this->countIgnore),
                \sprintf('Total     : %d lines', $totalCount),
            ],
            JSON_PRETTY_PRINT
        );

        $this->io->writeln("\n" . $this->result);
        !empty($notInYpareoIds) && $this->complementaryActivityRepository->delete($notInYpareoIds);
        $this->entityManager->flush();

        return Command::SUCCESS;
    }
}
