<?php

namespace App\Command\SyncMwAndIgor;

use App\Command\MwCommand;
use App\Entity\Contract;
use App\Entity\Hp\HpTeacher;
use App\Entity\Igor\LogIgorImport;
use App\Service\CsvService;
use App\Service\Igor\HydratorService;
use App\Service\Igor\SqlIgorService;
use App\Service\Igor\TypeConverter\ContractTypeConverter;
use Psr\Log\LoggerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Helper\ProgressBar;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\ConsoleOutput;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Contracts\Service\Attribute\Required;

#[AsCommand(
    name: 'app:IgorToMw:contract',
    description: 'Import contracts from Igor to Mw',
)]
class ContractImportCommand extends MwCommand
{
    #[Required] public CsvService $csvService;
    #[Required] public HydratorService $hydratorService;
    #[Required] public LoggerInterface $logger;

    #[Required] public ContractTypeConverter $converter;
    #[Required] public SqlIgorService $sqlIgorService;

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $countCreate = 0;
        $countUpdate = 0;
        $countUpToDate = 0;
        $countError = 0;
        $countIgnore = 0;

        $updatedIds = [];
        $upToDateIds = [];

        $idsBeforeImport = $this->entityManager->getRepository(Contract::class)->getIdsInIgor();

        $this->io->title('get datas');
        $datas = $this->sqlIgorService->getIgorContract();

        $this->io->title('import');

        $progressBar = new ProgressBar(new ConsoleOutput(), count($datas));
        $progressBar->start();

        $references = [];
        foreach ($datas as $data) {
            $persist = true;
            $progressBar->advance();

            //skip duplicate
            $uniqKey = $data['igorUid'] . '-' . $data['amendmentContractNumber'];

            if (key_exists($uniqKey, $references)) {
                continue;
            }
            $references[$uniqKey] = null;

            //data type conversion
            $logs = $this->converter->convert($data);

            #create or update
            if (empty($logs)) {
                //get from bdd
                $contract = $this->entityManager->getRepository(Contract::class)->findOneBy([
                    'igorUid' => $data['igorUid'],
                    'amendmentContractNumber' => $data['amendmentContractNumber'],
                ]);

                //check if upToDate
                if ($contract && $this->hydratorService->isUpToDate($contract, $data)) {
                    $this->entityManager->detach($contract);

                    $countUpToDate++;
                    $upToDateIds[] = $contract->getId();
                    $persist = false;
                } else {
                    $isCreation = false;

                    //create if needed
                    if (!$contract) {
                        $contract = new Contract();
                        $isCreation = true;
                    }

                    try {
                        //hydrate
                        $this->hydratorService->setFromArray($contract, $data);
                        $this->entityManager->persist($contract);

                        //set flags
                        $teacher = $contract->getTeacher();
                        /** @var HpTeacher $hpTeacher */
                        foreach ($teacher->getHpObjects() ?? [] as $hpTeacher) {
                            $hpTeacher->setToSync(true);
                            $this->entityManager->persist($hpTeacher);
                        }

                        if ($isCreation) {
                            $countCreate++;
                        } else {
                            $countUpdate++;
                            $updatedIds[] = $contract->getId();
                        }
                    } catch (\Exception $e) {
                        $countError++;
                        $this->logger->error($e->getMessage());
                    }
                }
            } else {
                $message = 'error during Contract import with key <' . $data['igorUid'] . ">.\n";
                $this->logger->error($message);

                $countError++;

                /** @var LogIgorImport $newLog */
                foreach ($logs as $newLog) {
                    $newLog
                        ->setIgorUid($uniqKey)
                        ->setClassname('Contract');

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

            if ($persist && (($countCreate + $countUpdate + $countError) % 10 === 0)) {
                $this->entityManager->flush();
                $this->entityManager->clear();
            }
        }
        $progressBar->finish();

        $notInIgorIds = array_diff(
            $idsBeforeImport,
            $upToDateIds,
            $updatedIds,
        );

        $this->result = json_encode(
            [
            "Create    : $countCreate",
            "Update    : $countUpdate",
            "UpToDate  : $countUpToDate",
            "Error     : $countError",
            "Delete    : " . count($notInIgorIds),
            "Ignore    : $countIgnore",
            "Total     : "
            . $countCreate + $countUpdate + $countUpToDate + $countError + $countIgnore
            . " lines",
            ],
            JSON_PRETTY_PRINT
        );

        $this->io->writeln("\n" . $this->result);

        !empty($notInIgorIds) && $this->entityManager->getRepository(Contract::class)->delete($notInIgorIds);

        $this->entityManager->flush();
        return Command::SUCCESS;
    }
}
