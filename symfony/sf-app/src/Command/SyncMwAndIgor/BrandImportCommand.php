<?php

namespace App\Command\SyncMwAndIgor;

use App\Command\MwCommand;
use App\Entity\Igor\Brand;
use App\Service\Igor\SqlIgorService;
use App\Service\Igor\TypeConverter\BrandTypeConverter;
use App\Service\ImportService;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Contracts\Service\Attribute\Required;

#[AsCommand(
    name: 'app:IgorToMw:brand',
    description: 'Import brands from Igor to Mw',
    hidden: false,
)]
class BrandImportCommand extends MwCommand
{
    #[Required] public BrandTypeConverter $converter;
    #[Required] public SqlIgorService $sqlIgorService;
    #[Required] public ImportService $importService;

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $this->io->title('get datas');
        $datas = $this->sqlIgorService->getIgorBrand();

        $this->io->title('import');
        $this->importService->import(
            $datas,
            Brand::class,
            'igorUid',
            converter: $this->converter
        );
        $this->result = $this->importService->printResult();

        return Command::SUCCESS;
    }
}
