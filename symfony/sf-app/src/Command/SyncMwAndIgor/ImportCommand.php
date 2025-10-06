<?php

namespace App\Command\SyncMwAndIgor;

use App\Command\MwCommand;
use App\Entity\Igor\LogIgorImport;
use App\Event\ImportErrorEvent;
use App\Service\CsvService;
use App\Service\Igor\HydratorService;
use App\Service\Igor\TypeConverter\TypeConverter;
use Psr\Log\LoggerInterface;
use Symfony\Component\Console\Helper\ProgressBar;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\ConsoleOutput;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Contracts\EventDispatcher\EventDispatcherInterface;
use Symfony\Contracts\Service\Attribute\Required;

abstract class ImportCommand extends MwCommand
{
    public array $datas;
    #[Required] public CsvService $csvService;
    #[Required] public HydratorService $hydratorService;
    #[Required] public LoggerInterface $logger;
    #[Required] public EventDispatcherInterface $eventDispatcher;

    protected int $countCreate = 0;
    protected int $countUpdate = 0;
    protected int $countUpToDate = 0;
    protected int $countDelete = 0;
    protected int $countError = 0;
    protected int $countIgnore = 0;

    public array $updatedIds = [];
    public array $upToDateIds = [];

    protected string $fullClassname;
    protected string $classname;
    protected string $uniqKey;

    protected InputInterface $input;
    protected OutputInterface $output;

    public function init($fullClassname, $uniqKey): void
    {
        $this->fullClassname = $fullClassname;
        $explode = explode('\\', $fullClassname);
        $this->classname = end($explode);
        $this->uniqKey = $uniqKey;
    }

    public function import($fullClassname, $uniqKey, $flags = null, TypeConverter $converter = null): void
    {
        ini_set('memory_limit', '-1');

        $this->init($fullClassname, $uniqKey);

        $datas = $this->datas ?: $this->csvService->getData($this->getName());
        $progressBar = new ProgressBar(new ConsoleOutput(), count($datas));
        $progressBar->start();

        $references = [];

        foreach ($datas as $data) {
            $persist = null;
            $progressBar->advance();


            //data type conversion
            $converter ? $logs = $converter->convert($data) : $logs = [];

            if (empty($logs)) {
                $data &&
                $persist = $this->createOrUpdate($data, $flags);
            } else {
                $this->logErrors($data, $logs);
                $persist = true;
            }

            if ($persist && (($this->countCreate + $this->countUpdate + $this->countError) % 2000 === 0)) {
                $this->entityManager->flush();
                $this->entityManager->clear();
            }
        }
        $progressBar->finish();
        $this->io->writeln("");

        $this->entityManager->flush();
    }

    public function createOrUpdate($data, $flags = []): bool
    {
        $persist = true;

        //get from bdd
        $repository = $this->entityManager->getRepository($this->fullClassname);
        if (method_exists($repository, 'findForImport')) {
            $object = $repository->findForImport($data);
        } else {
            $object = $this->entityManager->getRepository($this->fullClassname)
                                          ->findOneBy([$this->uniqKey => $data[$this->uniqKey]]);
        }

        //check if upToDate
        if ($object && $this->hydratorService->isUpToDate($object, $data)) {
            $this->countUpToDate++;
            $this->upToDateIds[] = $object->getId();
            $persist = false;
        } else {
            $isCreation = false;

            //create if needed
            if (!$object) {
                $object = new $this->fullClassname();
                $isCreation = true;
            }

            try {
                //add flags
                $flags && $data = array_merge($flags, $data);
                //hydrate
                $this->hydratorService->setFromArray($object, $data);
                $this->entityManager->persist($object);

                if ($isCreation) {
                    $this->countCreate++;
                } else {
                    $this->countUpdate++;
                    $this->updatedIds[] = $object->getId();
                }
            } catch (\Exception $e) {
                $this->countError++;
                $this->logger->error($e->getMessage());

                $this->eventDispatcher->dispatch(new ImportErrorEvent($e));
            }
        }

        return $persist;
    }

    protected function logErrors($data, $logs): void
    {
        /** @var LogIgorImport $newLog */
        foreach ($logs as $newLog) {
            $newLog
                ->setIgorUid($data[$this->uniqKey])
                ->setClassname($this->classname);

            $log = $this->entityManager->getRepository(LogIgorImport::class)->findOneBy([
                'message' => $newLog->getMessage(),
                'igorUid' => $newLog->getIgorUid(),
                'value' => $newLog->getValue(),
                'classname' => $newLog->getClassname(),
                'attribName' => $newLog->getAttribName(),
            ]) ?: $newLog;

            $log->update();

            $this->entityManager->persist($log);
        }
        $message = 'error during ' . $this->classname . ' import with key <' . $data[$this->uniqKey] . ">.\n";
        $this->logger->error($message);

        $this->countError++;
    }

    public function setCountDelete($value): void
    {
        $this->countDelete = $value;
    }

    protected function printResult(): void
    {
        $this->io->writeln("Create    : $this->countCreate");
        $this->io->writeln("Update    : $this->countUpdate");
        $this->io->writeln("UpToDate  : $this->countUpToDate");
        $this->io->writeln("Delete    : $this->countDelete");
        $this->io->writeln("Error     : $this->countError");
        $this->io->writeln("Ignore    : $this->countIgnore");
        $this->io->writeln(
            "Total     : "
            . $this->countCreate + $this->countUpdate + $this->countUpToDate + $this->countError + $this->countIgnore
            . " lines"
        );

        $this->result = json_encode([
            'Create' => $this->countCreate,
            'Update' => $this->countUpdate,
            'UpToDate' => $this->countUpToDate,
            'Delete' => $this->countDelete,
            'Error' => $this->countError,
            'Ignore' => $this->countIgnore,
        ], JSON_PRETTY_PRINT);
    }
}
