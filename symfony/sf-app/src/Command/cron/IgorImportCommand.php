<?php

namespace App\Command\cron;

use App\Command\MwCommand;
use Exception;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Psr\Log\LoggerInterface;
use Symfony\Contracts\Service\Attribute\Required;

#[AsCommand(
    name: 'app:IgorToMw:all',
    description: 'Sync all from Igor to Mw',
    hidden: false,
)]
class IgorImportCommand extends MwCommand
{
    #[Required] public LoggerInterface $logger;
    private bool $error = false;

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        try {
            $this->io->title('-[ Starting import ]-');

            $commands = [
                ['app:IgorToMw:teacher'],
                ['app:IgorToMw:brand'],
                ['app:IgorToMw:campus'],
                ['app:IgorToMw:region'],
                ['app:IgorToMw:school'],
                ['app:IgorToMw:establishment'],
                ['app:IgorToMw:schoolEstablishment'],
                ['app:IgorToMw:building'],
                ['app:IgorToMw:establishment'],
                ['app:IgorToMw:trainingPeriod'],
                ['app:IgorToMw:ap'],
                ['app:IgorToMw:apLink'],
                ['app:IgorToMw:classroomCategory'],
                ['app:IgorToMw:classroom'],
                ['app:IgorToMw:classGroup'],
                ['app:IgorToMw:contract'],
                ['app:IgorToMw:contractLine'],
                ['app:IgorToMw:assignContract'],
                ['app:IgorToMw:student'],
                ['app:IgorToMw:company'],
                ['app:IgorToMw:tutor'],
                ['app:IgorToMw:apprenticeship'],
                ['app:IgorToMw:apprenticeshipPeriod'],
                ['app:IgorToMw:registration'],
//                ['app:IgorToMw:courseCheck', '--week=3'],
//                ['app:IgorToMw:generatedWeek', '--past'],
            ];
            $this->lauchCommand($commands);
        } catch (Exception $e) {
            $this->error = true;
        }

        return $this->error ? Command::FAILURE : Command::SUCCESS;
    }
}
