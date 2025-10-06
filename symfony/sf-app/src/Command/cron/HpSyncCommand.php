<?php

namespace App\Command\cron;

use App\Command\MwCommand;
use Exception;
use Psr\Log\LoggerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Contracts\Service\Attribute\Required;

/*
php /app/symfony/sf-app/bin/console app:MwToHp:all
php bin/console doctrine:schema:update --force --complete
*/

#[AsCommand(
    name: 'app:MwToHp:all',
    description: 'Sync all between Mw and Hp',
    hidden: false,
)]
class HpSyncCommand extends MwCommand
{
    #[Required] public LoggerInterface $logger;
    private bool $error = false;

    protected function configure(): void
    {
        $this
            ->addOption('yearName', null, InputOption::VALUE_REQUIRED, 'yearName');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $yearName = $input->getOption('yearName');
        if (!$yearName) {
            $this->io->error('--yearName is empty');
            return Command::FAILURE;
        }

        try {
            $this->io->title('-[ Starting hp sync ]-');

            $commands = [
//                ['app:HpToMw:Course'],
//                ['app:MwToHp:Building'],                //doesn't exist - waiting new soap "site" endpoint
                ['app:MwToHp:classroom', '--yearName=' . $yearName],
                ['app:MwToHp:classroomCategory', '--yearName=' . $yearName],
                ['app:MwToHp:promotion', '--yearName=' . $yearName],
                ['app:MwToHp:td', '--yearName=' . $yearName],
                ['app:MwToHp:teacher', '--yearName=' . $yearName],
                ['app:MwToHp:student', '--yearName=' . $yearName],
                ['app:MwToHp:registration', '--yearName=' . $yearName],
                ['app:MwToHp:company', '--yearName=' . $yearName],
                ['app:MwToHp:tutor', '--yearName=' . $yearName],
                ['app:MwToHp:apprenticeship', '--yearName=' . $yearName],
            ];
            $this->lauchCommand($commands);
        } catch (Exception $e) {
            $this->error = true;
        }

        return $this->error ? Command::FAILURE : Command::SUCCESS;
    }
}
