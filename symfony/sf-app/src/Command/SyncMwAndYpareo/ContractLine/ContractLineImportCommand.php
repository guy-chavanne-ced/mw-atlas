<?php

namespace App\Command\SyncMwAndYpareo\ContractLine;

use App\Command\MwCommand;
use App\Entity\ContractLine;
use App\Entity\Hp\HpTeacher;
use App\Entity\Igor\LogIgorImport;
use App\Repository\ContractLineRepository;
use App\Service\Igor\HydratorService;
use App\Service\Ypareo\Provider\ContractLineProvider;
use App\Service\Ypareo\TypeConverter\ContractLineTypeConverter;
use Psr\Log\LoggerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Helper\ProgressBar;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\ConsoleOutput;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Contracts\Service\Attribute\Required;

#[AsCommand(
    name: 'app:ypareo:import:contract-line',
    description: 'Import contract lines from Ypareo to Mw',
)]
class ContractLineImportCommand extends MwCommand
{
    #[Required] public ContractLineTypeConverter $converter;
    #[Required] public HydratorService $hydratorService;
    #[Required] public ContractLineRepository $contractLineRepository;
    #[Required] public ContractLineProvider $contractLineProvider;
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

        $idsBeforeImport = $this->contractLineRepository->getIdsInYpareo();

        $this->io->title('get datas');
        $datas = $this->contractLineProvider->findAll()->toArray([
            'ypareoUid',
            'contract',
            'actionProduction',
            'courseType',
            'cost',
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
                $contractLine = $this->contractLineRepository->findOneBy([
                    'ypareoUid' => (int) $data['ypareoUid'],
                ]);

                if (null !== $contractLine) {
                    if ($this->hydratorService->isUpToDate($contractLine, $data)) {
                        $this->entityManager->detach($contractLine);
                        $this->countUpToDate++;
                        $upToDateIds[] = $contractLine->getId();

                        continue;
                    }

                    $this->countUpdate++;
                    $updatedIds[] = $contractLine->getId();
                } else {
                    $this->countCreate++;
                    $contractLine = new ContractLine();
                }

                try {
                    $this->hydratorService->setFromArray($contractLine, $data);
                    $this->entityManager->persist($contractLine);
                    $teacher = $contractLine->getContract()->getTeacher();
                    /** @var HpTeacher $hpTeacher */
                    foreach ($teacher->getHpObjects() ?? [] as $hpTeacher) {
                        $hpTeacher->setToSync(true);
                        $this->entityManager->persist($hpTeacher);
                    }
                } catch (\Exception $e) {
                    $this->countError++;
                    $this->logger->error($e->getMessage());
                }
            } else {
                $message = \sprintf("error during contract line import with key <%s>\n", $data['ypareoUid']);
                $this->logger->error($message);
                $this->countError++;

                /** @var LogIgorImport $newLog */
                foreach ($logs as $newLog) {
                    $newLog
                        ->setIgorUid($uniqKey)
                        ->setClassname(ContractLine::class);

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
        !empty($notInYpareoIds) && $this->contractLineRepository->delete($notInYpareoIds);
        $this->entityManager->flush();

        return Command::SUCCESS;
    }
}
