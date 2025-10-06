<?php

namespace App\Command\SyncMwAndIgor;

use App\Command\MwCommand;
use App\Entity\Igor\Registration;
use App\Service\Igor\SqlIgorService;
use App\Service\Igor\TypeConverter\RegistrationTypeConverter;
use App\Service\ImportService;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Contracts\Service\Attribute\Required;

#[AsCommand(
    name: 'app:IgorToMw:registration',
    description: 'Import brands from Igor to Mw',
)]
class RegistrationImportCommand extends MwCommand
{
    #[Required] public SqlIgorService $sqlIgorService;
    #[Required] public ImportService $importService;
    #[Required] public RegistrationTypeConverter $converter;

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $this->io->title('get datas');
        $datas = $this->sqlIgorService->getIgorRegistration();

        $this->importService->import(
            datas: $datas,
            fullClassname: Registration::class,
            uniqKey: 'igorUid',
            flags: ['toSync' => true],
            converter: $this->converter,
            flushSize: 200,
            actions: ImportService::CREATE + ImportService::UPDATE + ImportService::DELETE,
            getIdsMethod: Registration::class . ':' . 'getIds',
            onDeleteAction: Registration::class . ':' . 'delete',
        );

        $this->entityManager->getRepository(Registration::class)->markToSync();

        $this->result = $this->importService->printResult();

        return Command::SUCCESS;
    }
}
