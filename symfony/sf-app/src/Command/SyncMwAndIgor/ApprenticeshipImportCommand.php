<?php

namespace App\Command\SyncMwAndIgor;

use App\Command\MwCommand;
use App\Entity\Apprenticeship;
use App\Service\Igor\SqlIgorService;
use App\Service\Igor\TypeConverter\ApprenticeshipTypeConverter;
use App\Service\ImportService;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Contracts\Service\Attribute\Required;

#[AsCommand(
    name: 'app:IgorToMw:apprenticeship',
)]
class ApprenticeshipImportCommand extends MwCommand
{
    #[Required] public ApprenticeshipTypeConverter $converter;
    #[Required] public SqlIgorService $sqlIgorService;
    #[Required] public ImportService $importService;

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $this->io->title('get datas');
        $datas = $this->sqlIgorService->getIgorApprenticeship();

        $this->io->title('import');
        $this->importService->import(
            datas: $datas,
            fullClassname: Apprenticeship::class,
            uniqKey: 'igorUid',
            flags: ['inIgor' => true, 'toSync' => true],
            converter: $this->converter
        );

        $this->result = $this->importService->printResult();

//        $this->entityManager->getRepository(Apprenticeship::class)->markToSync(); //todo check is ready

        return Command::SUCCESS;
    }
}
