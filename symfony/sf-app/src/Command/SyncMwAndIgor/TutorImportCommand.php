<?php

namespace App\Command\SyncMwAndIgor;

use App\Command\MwCommand;
use App\Entity\Tutor;
use App\Service\Igor\SqlIgorService;
use App\Service\ImportService;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Contracts\Service\Attribute\Required;

#[AsCommand(
    name: 'app:IgorToMw:tutor',
    description: 'Add a short description for your command',
)]
class TutorImportCommand extends MwCommand
{
    #[Required] public SqlIgorService $sqlIgorService;
    #[Required] public ImportService $importService;

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $this->io->title('get datas');
        $datas = $this->sqlIgorService->getIgorTutor();

        $this->io->title('import');
        $this->importService->import(
            $datas,
            fullClassname: Tutor::class,
            uniqKey: 'igorUid',
            flags: ['inIgor' => true, 'toSync' => true],
            actions: ImportService::CREATE + ImportService::UPDATE
        );
        $this->result = $this->importService->printResult();

//        $this->entityManager->getRepository(Tutor::class)->markToSync();//todo check is ready

        return Command::SUCCESS;
    }
}
