<?php

namespace App\Service;

use App\Entity\Igor\LogIgorImport;
use App\Enum\ErrorSourceEnum;
use App\Event\AppErrorEvent;
use App\Service\Igor\TypeConverter\TypeConverter;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\PersistentCollection;
use Symfony\Component\Console\Helper\ProgressBar;
use Symfony\Component\Console\Input\StringInput;
use Symfony\Component\Console\Output\ConsoleOutput;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;
use Symfony\Component\PropertyAccess\PropertyAccess;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
use Symfony\Contracts\Service\Attribute\Required;

class ImportService
{
    #[Required] public EntityManagerInterface $entityManager;
    #[Required] public NormalizerInterface $normalizer;
    #[Required] public EventDispatcherInterface $dispatcher;

    public const CREATE = 1;
    public const UPDATE = 2;
    public const DELETE = 4;

    protected SymfonyStyle $io;

    public int $countCreate = 0;
    public int $countUpdate = 0;
    public int $countUpToDate = 0;
    public int $countDelete = 0;
    public int $countError = 0;
    public int $countIgnore = 0;

    public array $updatedIds = [];
    public array $upToDateIds = [];
    public array $differences = [];

    protected string $fullClassname;
    protected string $classname;
    protected ?string $uniqKey;
    protected ?string $logClass = null;
    protected ?string $getIdsMethod = null;

    public function __construct()
    {
        $this->io = new SymfonyStyle(new StringInput(''), new ConsoleOutput());
    }

    private function clearCounters(): void
    {
        $this->countCreate = 0;
        $this->countUpdate = 0;
        $this->countUpToDate = 0;
        $this->countDelete = 0;
        $this->countError = 0;
        $this->countIgnore = 0;
    }

    public function init($fullClassname, $uniqKey, $logClass, $getIdsMethod, $clearCounters = true): void
    {
        $this->fullClassname = $fullClassname;
        $explode = explode('\\', $fullClassname);
        $this->classname = end($explode);
        $this->uniqKey = $uniqKey;

        if ($clearCounters) {
            $this->clearCounters();
        }

        $this->logClass = $logClass;
        $this->getIdsMethod = $getIdsMethod;
    }

    public function import(
        $datas,
        $fullClassname,
        $uniqKey = null,
        $flags = null,
        TypeConverter $converter = null,
        $flushSize = 2000,
        $actions = self::CREATE + self::UPDATE,
        $getIdsMethod = null,
        $onDeleteAction = null,
        $logClass = null,
        $clearCounters = true
    ): void {
        ini_set('memory_limit', '-1');
        $this->init($fullClassname, $uniqKey, $logClass, $getIdsMethod, $clearCounters);

        match ($actions) {
            self::CREATE => $this->io->writeln('Create'),
            self::UPDATE => $this->io->writeln('Update'),
            self::DELETE => $this->io->writeln('Delete'),
            self::CREATE + self::UPDATE => $this->io->writeln('Create and Update'),
            self::CREATE + self::DELETE => $this->io->writeln('Create and Delete'),
            self::UPDATE + self::DELETE => $this->io->writeln('Update and Delete'),
            self::CREATE + self::UPDATE + self::DELETE => $this->io->writeln('Create, Update and Delete'),
        };

        $idsBeforeImport = $this->getIds($getIdsMethod);

        $progressBar = new ProgressBar(new ConsoleOutput(), count($datas));
        $progressBar->start();

        foreach ($datas as $data) {
            $progressBar->advance();

            $converter ? $logs = $converter->convert($data) : $logs = [];
            $persist = false;
            if (empty($logs)) {
                $data
                && $persist = $this->createOrUpdate($data, $flags, $actions);
            } else {
                $this->logErrors($data, $logs);
                $persist = true;
            }

            if ($persist && ($this->countCreate + $this->countUpdate) % $flushSize === 0) {
                $this->entityManager->flush();
                $this->entityManager->clear();
            }
        }
        $this->entityManager->flush();

        $idsAfterImport = $this->getIds($getIdsMethod);

        //if delete action
        if ($idsBeforeImport && $onDeleteAction && ($actions & self::DELETE)) {
            [$className, $method] = str_contains($onDeleteAction, ':')
                ? explode(':', $onDeleteAction)
                : [$this->fullClassname, $onDeleteAction];
            $notInIgorIds = array_diff(
                $idsBeforeImport,
                $this->upToDateIds,
                $this->updatedIds,
            );
            $this->entityManager->getRepository($className)->$method($notInIgorIds);

            $this->countDelete = count($notInIgorIds);
        }

        $this->logCreate($logClass, $idsBeforeImport, $idsAfterImport);
        $this->logUpdate();

        $progressBar->finish();
        $this->io->writeln('');

        $this->entityManager->flush();
    }

    public function createOrUpdate($data, $flags = [], $actions = true): bool
    {
        //get from bdd
        $repository = $this->entityManager->getRepository($this->fullClassname);
        if (method_exists($repository, 'findForImport')) {
            $object = $repository->findForImport($data);
        } else {
            $object = $this->entityManager->getRepository($this->fullClassname)
                ->findOneBy([$this->uniqKey => $data[$this->uniqKey]]);
        }

        //check if upToDate
        if ($object && $this->isUpToDate($object, $data, $differences)) {
            $isPersist = false;
            $this->countUpToDate++;
            $this->upToDateIds[] = $object->getId();
        } else {
            $isPersist = true;
            $isCreation = false;

            //create if needed
            if (!$object && $actions & self::CREATE) {
                $object = new $this->fullClassname();
                $isCreation = true;
            }
            if (!$object) {
                return false;
            }

            //update if needed
            if ($isCreation || $actions & self::UPDATE) {
                try {
                    if (!$isCreation) {
                        if ($this->logClass && $differences) {
                            $this->differences = array_merge($this->differences, $differences);
                        }
                    }

                    //add flags
                    $flags && $data = array_merge($flags, $data);
                    //hydrate
                    $this->setFromArray($object, $data);
                    $this->entityManager->persist($object);
                    if ($isCreation) {
                        $this->countCreate++;
                    } else {
                        $this->countUpdate++;
                        $this->updatedIds[] = $object->getId();
                    }
                } catch (\Exception $e) {
                    $this->dispatcher->dispatch(new AppErrorEvent($e, ErrorSourceEnum::CONSOLE_ERROR));
                    $this->countError++;
                }
            }
        }

        return $isPersist;
    }

    private function logUpdate(): void
    {
        $creationDates = array_reduce($this->differences, function ($creationDates, $diff) {
            if (!key_exists($diff['id'], $creationDates)) {
                $object = $this->entityManager->find($this->fullClassname, $diff['id']);
                $creationDates[$diff['id']] = $object?->getUpdatedAt();
            }

            return $creationDates;
        }, []);

        foreach ($this->differences as $difference) {
            $log = new $this->logClass();
            $log->setAction('Update');
            $log->setObjectId($difference['id']);
            $log->setAttribute($difference['key']);
//            $log->setOldValue($difference['oldValue']);
//            $log->setNewValue($difference['newValue']);
            $log->setLoggedAt($creationDates[$difference['id']]);
            $this->entityManager->persist($log);
        }
        $this->entityManager->flush();
    }

    private function logCreate($logClass, $idsBeforeImport, $idsAfterImport): void
    {
        if ($logClass && $idsBeforeImport && $idsAfterImport) {
            $newIds = array_diff($idsAfterImport, $idsBeforeImport);
            foreach ($newIds as $id) {
                $object = $this->entityManager->find($this->fullClassname, $id);
                $attributes = $this->normalizer->normalize($object, null, ['groups' => ['log:create']]);

                foreach ($attributes as $key => $value) {
                    if ($value !== null) {
                        $log = new $this->logClass();
                        $log->setAction('Create');
                        $log->setObjectId($object->getId());
                        $log->setAttribute($key);
                        $log->setOldValue(null);
                        $log->setNewValue($value);
                        $log->setLoggedAt($object->getCreatedAt());
                        $this->entityManager->persist($log);
                    }
                }
                $this->entityManager->flush();
            }
        }
    }

    private function getIds($getIdsMethod)
    {
        if ($getIdsMethod) {
            [$className, $method] = str_contains($getIdsMethod, ':')
                ? explode(':', $getIdsMethod)
                : [$this->fullClassname, $getIdsMethod];

            return $this->entityManager->getRepository($className)->$method();
        }

        return null;
    }

    public function setFromArray(&$object, $data): void
    {
        $propertyAccessor = PropertyAccess::createPropertyAccessor();
        foreach ($data as $key => $value) {
            $propertyAccessor->setValue($object, $key, $value);
        }
    }

    public function isUpToDate($object, $data, &$differences = []): bool
    {
        $propertyAccessor = PropertyAccess::createPropertyAccessor();
        foreach ($data as $key => $value) {
            if (
                (gettype($value) === 'object'
                    && (get_class($value) === 'DateTimeImmutable' || get_class($value) === 'DateTime'))
                ||
                (gettype($propertyAccessor->getValue($object, $key)) === 'object'
                    && (get_class($propertyAccessor->getValue($object, $key)) === 'DateTimeImmutable'
                        || get_class($propertyAccessor->getValue($object, $key)) === 'DateTime'))
            ) {
                if ($propertyAccessor->getValue($object, $key)?->getTimestamp() !== $value?->getTimestamp()) {
                    $differences[] = [
                        'id' => $object->getId(),
                        'key' => $key,
//                        'oldValue' => $propertyAccessor->getValue($object, $key)?->format('Y-m-d H:i:s'),
//                        'newValue' => $value?->format('Y-m-d H:i:s'),
                    ];
                }
            } elseif (
                gettype($propertyAccessor->getValue($object, $key)) === 'object'
                && get_class($propertyAccessor->getValue($object, $key)) === PersistentCollection::class
            ) {
                if (
                    array_map(fn($obj) => $obj->getId(), $propertyAccessor->getValue($object, $key)->toArray())
                    !== array_map(fn($obj) => $obj->getId(), $value)
                ) {
                    $differences[] = [
                        'id' => $object->getId(),
                        'key' => $key,
                        'oldValue' => implode(
                            ',',
                            array_map(
                                fn($obj) => $obj->getId(),
                                $propertyAccessor->getValue($object, $key)->toArray()
                            )
                        ),
                        'newValue' => implode(
                            ',',
                            array_map(
                                fn($obj) => $obj->getId(),
                                $value
                            )
                        ),
                    ];
                }
            } elseif ($propertyAccessor->getValue($object, $key) !== $value) {
                $differences[] = [
                    'id' => $object->getId(),
                    'key' => $key,
                    // todo: remettre le log des valeurs
//                    'oldValue' => (string) $propertyAccessor->getValue($object, $key),
//                    'newValue' => (string) $value,
                ];
            }
        }
        if (!empty($differences)) {
        }

        return empty($differences);
    }

    public function printResult(): string
    {
        $result = [
            "Create    : $this->countCreate",
            "Update    : $this->countUpdate",
            "UpToDate  : $this->countUpToDate",
            "Delete    : $this->countDelete",
            "Error     : $this->countError",
            "Ignore    : $this->countIgnore",
            "Total     : "
            . $this->countCreate + $this->countUpdate + $this->countUpToDate + $this->countError + $this->countIgnore
            . " lines",
        ];

        $this->io->writeln('');
        foreach ($result as $line) {
            $this->io->writeln($line);
        }
        $this->io->writeln('');

        return json_encode($result, JSON_PRETTY_PRINT);
    }

    protected function logErrors($data, $logs): void
    {
        /** @var LogIgorImport $newLog */
        foreach ($logs as $newLog) {
            $value = $data[$this->uniqKey];
            is_object($value) && $value = $value->getIgorUid();

            $newLog
                ->setIgorUid($value)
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
        //        $message = 'error during ' . $this->classname . ' import with key <' . $value . ">.\n";
        //        $this->logger->error($message);

        $this->countError++;
    }
}
