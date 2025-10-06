<?php

namespace App\Command\SyncMwAndIgor;

use App\Command\MwCommand;
use App\Entity\ContractLine;
use App\Entity\Hp\HpTeacher;
use App\Entity\Igor\LogIgorImport;
use App\Service\CsvService;
use App\Service\Igor\HydratorService;
use App\Service\Igor\SqlIgorService;
use App\Service\Igor\TypeConverter\ContractLineTypeConverter;
use Psr\Log\LoggerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Helper\ProgressBar;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\ConsoleOutput;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Contracts\Service\Attribute\Required;

#[AsCommand(
    name: 'app:IgorToMw:contractLine',
    description: 'Import contracts lines from Igor to Mw',
)]
class ContractLineImportCommand extends MwCommand
{
    #[Required] public CsvService $csvService;
    #[Required] public HydratorService $hydratorService;
    #[Required] public LoggerInterface $logger;

    #[Required] public ContractLineTypeConverter $converter;
    #[Required] public SqlIgorService $sqlIgorService;

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        $countCreate = 0;
        $countUpdate = 0;
        $countUpToDate = 0;
        $countError = 0;
        $countIgnore = 0;

        $updatedIds = [];
        $upToDateIds = [];

        $idsBeforeImport = $this->entityManager->getRepository(ContractLine::class)->getIdsInIgor();

        $this->io->title('get datas');
        $datas = $this->sqlIgorService->getIgorContractLine();

        $this->io->title('import');
        $progressBar = new ProgressBar(new ConsoleOutput(), count($datas));
        $progressBar->start();

        $references = [];
        foreach ($datas as $k => $data) {
            $progressBar->advance();

            $persist = true;
            $uniqKey = vsprintf("%s-%s-%s-%s", [
                $data['contract'],
                $data['brand'],
                $data['actionProduction'],
                $data['activityCode'],
            ]);


            //data type conversion
            $logs = $this->converter->convert($data);
            if (!$data) {
                continue;
            }

            #create or update
            if (empty($logs)) {
                //get from bdd
                $contractLine = $this->entityManager->getRepository(ContractLine::class)->findOneBy([
                    'contract' => $data['contract'],
                    'brand' => $data['brand'],
                    'actionProduction' => $data['actionProduction'],
                    'activityCode' => $data['activityCode'],
                ]);

                //check if upToDate
                if ($contractLine && $this->hydratorService->isUpToDate($contractLine, $data)) {
                    $this->entityManager->detach($contractLine);

                    $countUpToDate++;
                    $upToDateIds[] = $contractLine->getId();
                    $persist = false;
                } else {
                    $isCreation = false;

                    //create if needed
                    if (!$contractLine) {
                        $contractLine = new ContractLine();
                        $isCreation = true;
                    }

                    try {
                        //hydrate
                        $this->hydratorService->setFromArray($contractLine, $data);
                        $this->entityManager->persist($contractLine);

                        //set flags
                        $teacher = $contractLine->getContract()->getTeacher();
                        /** @var HpTeacher $hpTeacher */
                        foreach ($teacher->getHpObjects() as $hpTeacher) {
                            $hpTeacher->setToSync(true);
                            $this->entityManager->persist($hpTeacher);
                        }

                        if ($isCreation) {
                            $countCreate++;
                        } else {
                            $countUpdate++;
                            $updatedIds[] = $contractLine->getId();
                        }
                    } catch (\Exception $e) {
                        $countError++;
                        $this->logger->error($e->getMessage());
                    }
                }
            } else {
                $countError++;

                /** @var LogIgorImport $newLog */
                foreach ($logs as $newLog) {
                    $newLog
                        ->setIgorUid($uniqKey)
                        ->setClassname('ContractLine');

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
            if ($persist && (($countUpdate + $countCreate + $countError) % 200 === 0)) {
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
            . " lines"
            ],
            JSON_PRETTY_PRINT
        );

        $this->io->writeln("\n" . $this->result);

        !empty($notInIgorIds) && $this->entityManager->getRepository(ContractLine::class)->delete($notInIgorIds);

        $this->entityManager->flush();
        return Command::SUCCESS;
    }
}
