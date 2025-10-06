<?php

namespace App\Command\SyncMwAndYpareo\Contract;

use App\Command\MwCommand;
use App\Entity\Contract;
use App\Entity\Hp\HpTeacher;
use App\Entity\Igor\LogIgorImport;
use App\Repository\ContractRepository;
use App\Service\Igor\HydratorService;
use App\Service\Ypareo\Provider\ContractProvider;
use App\Service\Ypareo\TypeConverter\ContractTypeConverter;
use Psr\Log\LoggerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Helper\ProgressBar;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\ConsoleOutput;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Contracts\Service\Attribute\Required;

#[AsCommand(
    name: 'app:ypareo:import:contract',
    description: 'Import contracts from Ypareo to Mw',
)]
class ContractImportCommand extends MwCommand
{
    #[Required] public ContractTypeConverter $converter;
    #[Required] public HydratorService $hydratorService;
    #[Required] public ContractRepository $contractRepository;
    #[Required] public ContractProvider $contractProvider;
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

        $idsBeforeImport = $this->contractRepository->getIdsInYpareo();

        $this->io->title('get datas');
        $datas = $this->contractProvider->findAll()->toArray([
            'ypareoUid',
            'teacher',
            'accountingEstablishment',
            'contractStatus',
            'standardContract',
            'startAt',
            'stopAt',
            'amendmentContractNumber',
        ]);

        $this->io->title('import');

        $progressBar = new ProgressBar(new ConsoleOutput(), count($datas));
        $progressBar->start();
        $references = [];

        foreach ($datas as $data) {
            $progressBar->advance();
            $uniqKey = \sprintf('%s-%s', $data['ypareoUid'], $data['amendmentContractNumber']);

            if (\key_exists($uniqKey, $references)) {
                continue;
            }

            $references[$uniqKey] = null;
            $logs = $this->converter->convert($data);

            if (empty($logs)) {
                $contract = $this->contractRepository->findOneBy([
                    'ypareoUid' => $data['ypareoUid'],
                    'amendmentContractNumber' => $data['amendmentContractNumber'],
                ]);

                if (null !== $contract) {
                    if ($this->hydratorService->isUpToDate($contract, $data)) {
                        $this->entityManager->detach($contract);
                        $this->countUpToDate++;
                        $upToDateIds[] = $contract->getId();

                        continue;
                    }

                    $this->countUpdate++;
                    $updatedIds[] = $contract->getId();
                } else {
                    $this->countCreate++;
                    $contract = new Contract();
                }

                try {
                    $this->hydratorService->setFromArray($contract, $data);
                    $this->entityManager->persist($contract);
                    $teacher = $contract->getTeacher();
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
                $message = \sprintf("error during Contract import with key <%s>\n", $data['ypareoUid']);
                $this->logger->error($message);
                $this->countError++;

                /** @var LogIgorImport $newLog */
                foreach ($logs as $newLog) {
                    $newLog
                        ->setIgorUid($uniqKey)
                        ->setClassname(Contract::class);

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
        !empty($notInYpareoIds) && $this->contractRepository->delete($notInYpareoIds);
        $this->entityManager->flush();

        return Command::SUCCESS;
    }
}
