<?php

namespace App\Command\SyncMwAndHp;

use App\Command\MwCommand;
use App\Entity\Igor\Course;
use App\Entity\Year;
use Psr\Log\LoggerInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Contracts\Service\Attribute\Required;

abstract class HpSyncCommand extends MwCommand
{
    #[Required] public LoggerInterface $logger;

    protected function configure(): void
    {
        $this
            ->addOption('hpUid', null, InputOption::VALUE_REQUIRED)
            ->addOption('igorUid', null, InputOption::VALUE_REQUIRED)
            ->addOption('id', null, InputOption::VALUE_REQUIRED)
            ->addOption('yearName', null, InputOption::VALUE_REQUIRED, 'yearName');
    }

    protected function getYear($input)
    {
        $yearName = $input->getOption('yearName');
        if (!($year = $this->entityManager->getRepository(Year::class)->findOneBy(['name' => $yearName]))) {
            $this->io->error("Cannot find year $yearName");
        }
        return $year;
    }

    protected function getFromCommandLine($className, $input, Year $year = null): array
    {
        $objects = $error = null;

        ($hpUid = $input->getOption('hpUid'))
        && $object = $this->entityManager->getRepository($className)->findOneBy(['hpUid' => $hpUid]);
        ($igorUid = $input->getOption('igorUid'))
        && $object = $this->entityManager->getRepository($className)->findOneBy(['igorUid' => $igorUid]);
        ($id = $input->getOption('id'))
        && $object = $this->entityManager->getRepository($className)->findOneBy(['id' => $id]);

        if (isset($object)) {
            if (
                get_class($object) === Course::class
            ) {
                $object->setToSync(true);
            } else {
                $object->getHpObject($year)?->setToSync(true);
            }
            $objects = [$object];
        } elseif ($hpUid || $igorUid || $id) {
            $error = 'Not Found';
        }

        return ['objects' => $objects, 'error' => $error];
    }
}
