<?php

namespace App\Command\SyncMwAndIgor;

use App\Command\MwCommand;
use App\Entity\School;
use App\Service\Igor\SqlIgorService;
use App\Service\Igor\TypeConverter\SchoolTypeConverter;
use App\Service\ImportService;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Contracts\Service\Attribute\Required;

#[AsCommand(
    name: 'app:IgorToMw:school',
    description: 'Add a short description for your command',
)]
class SchoolImportCommand extends MwCommand
{
    #[Required] public SchoolTypeConverter $converter;
    #[Required] public SqlIgorService $sqlIgorService;
    #[Required] public ImportService $importService;

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $this->io->title('get datas');
        $datas = $this->sqlIgorService->getIgorSchool();

        $this->io->title('import');
        $this->importService->import(
            $datas,
            School::class,
            'igorUid',
            converter: $this->converter
        );
        $this->result = $this->importService->printResult();

        return Command::SUCCESS;
    }
}
