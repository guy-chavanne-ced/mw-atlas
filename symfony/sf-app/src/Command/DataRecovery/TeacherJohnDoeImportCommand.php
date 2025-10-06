<?php

namespace App\Command\DataRecovery;

use App\Command\SyncMwAndIgor\ImportCommand;
use App\Entity\Teacher;
use App\Service\Igor\TypeConverter\TeacherTypeConverter;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Contracts\Service\Attribute\Required;

#[AsCommand(
    name: 'app:Recovery:johnDoe',
    description: 'Import teachers from Igor to MW',
)]
class TeacherJohnDoeImportCommand extends ImportCommand
{
    #[Required] public TeacherTypeConverter $converter;

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $this->csvService->datas[] = [
            "igorUid" => "JOHN_DOE",
            "civility" => "M.",
            "name" => "DOE",
            "firstName" => "John",
            "birthDate" => "",
            "personalEmail" => "",
            "professionalEmail" => "",
        ];
        $this->import(Teacher::class, 'igorUid', ['inIgor' => true, 'toSync' => true], $this->converter);

        return Command::SUCCESS;
    }
}
