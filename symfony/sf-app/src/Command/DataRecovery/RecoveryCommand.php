<?php

namespace App\Command\DataRecovery;

use App\Command\MwCommand;
use Exception;
use Psr\Log\LoggerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Contracts\Service\Attribute\Required;

#[AsCommand(
    name: 'app:Recovery:all',
    description: 'Sync all from Igor to Mw',
)]
class RecoveryCommand extends MwCommand
{
    #[Required] public LoggerInterface $logger;
    private bool $error = false;

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        try {
            $this->io->title('-[ Starting import ]-');

            $commands = [
                ['app:Recovery:johnDoe'],
                ['app:MwToHp:teacher', '--igorUid=JOHN_DOE'],
                ['app:Recovery:IgorToMw:course'],
                ['app:Recovery:IgorToMw:courseClassroom'],
                ['app:Recovery:IgorToMw:courseModule'],
                ['app:MwToHp:courseModule'],
                ['app:Recovery:MwToHp:course'],
                ['app:Recovery:HpToMw:CourseFirstSync', "--start=2023-09-01", "--stop=2024-06-30"],
            ];
            $this->lauchCommand($commands);
        } catch (Exception $e) {
            $this->error = true;
        }

        return $this->error ? Command::FAILURE : Command::SUCCESS;
    }
}
