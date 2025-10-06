<?php

namespace App\Command\Learning360;

use App\Command\MwCommand;
use App\Entity\Year;
use Psr\Log\LoggerInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Contracts\Service\Attribute\Required;

abstract class L360MwCommand extends MwCommand
{
    #[Required] public LoggerInterface $logger;

    protected function configure(): void
    {
        $this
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
        $object = $error = null;

        ($igorUid = $input->getOption('igorUid'))
        && $object = $this->entityManager->getRepository($className)->findOneBy(['igorUid' => $igorUid]);
        ($id = $input->getOption('id'))
        && $object = $this->entityManager->getRepository($className)->findOneBy(['id' => $id]);

        if (!isset($object)) {
            $error = 'Not Found';
        }

        return ['objects' => [$object], 'error' => $error];
    }
}
