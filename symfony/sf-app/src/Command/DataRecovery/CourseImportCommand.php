<?php

namespace App\Command\DataRecovery;

use App\Command\SyncMwAndIgor\ImportCommand;
use App\Service\Igor\TypeConverter\CourseTypeConverter;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Contracts\Service\Attribute\Required;

#[AsCommand(
    name: 'app:Recovery:IgorToMw:course',
    description: 'Import brands from Igor to Mw',
)]
class CourseImportCommand extends ImportCommand
{
    #[Required] public CourseTypeConverter $converter;

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $this->import('App\Entity\Igor\Course', 'igorUid', ['inIgor' => true, 'toSync' => true], $this->converter);

        return Command::SUCCESS;
    }
}
