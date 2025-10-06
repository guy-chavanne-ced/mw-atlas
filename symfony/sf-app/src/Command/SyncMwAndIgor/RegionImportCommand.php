<?php

namespace App\Command\SyncMwAndIgor;

use App\Command\MwCommand;
use App\Entity\Igor\Region;
use App\Service\Igor\SqlIgorService;
use App\Service\Igor\TypeConverter\RegionTypeConverter;
use App\Service\ImportService;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Contracts\Service\Attribute\Required;

#[AsCommand(
    name: 'app:IgorToMw:region',
    description: 'Import brands from Igor to Mw',
    hidden: false,
)]
class RegionImportCommand extends MwCommand
{
    #[Required] public RegionTypeConverter $converter;
    #[Required] public SqlIgorService $sqlIgorService;
    #[Required] public ImportService $importService;

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $this->io->title('get datas');
        $datas = $this->sqlIgorService->getIgorRegion();

        $this->io->title('import');
        $this->importService->import(
            $datas,
            Region::class,
            'igorUid',
            converter: $this->converter
        );
        $this->result = $this->importService->printResult();

        return Command::SUCCESS;
    }
}
