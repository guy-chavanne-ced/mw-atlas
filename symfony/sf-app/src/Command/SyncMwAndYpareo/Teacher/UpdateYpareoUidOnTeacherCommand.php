<?php

namespace App\Command\SyncMwAndYpareo\Teacher;

use App\Command\MwCommand;
use App\Entity\Teacher;
use App\Service\ImportService;
use App\Service\Ypareo\Provider\TeacherProvider;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Contracts\Service\Attribute\Required;

#[AsCommand(
    name: 'app:ypareo:import:teacher:update-yapreo-uid',
    description: 'Update ypareo uid field in MW',
    hidden: false,
)]
class UpdateYpareoUidOnTeacherCommand extends MwCommand
{
    #[Required] public TeacherProvider $teacherProvider;
    #[Required] public ImportService $importService;

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $datas = $this->teacherProvider->getYpareoTeachersForUpdateYpareoUid()->toArray([
            'igorUid',
            'ypareoUid',
            'socialSecurityNumber',
        ]);
        $this->importService->import(
            $datas,
            Teacher::class,
            'igorUid',
            ['inYpareo' => true, 'toSync' => true],
            null,
            2000,
            ImportService::UPDATE
        );
        $this->result = $this->importService->printResult();

        return Command::SUCCESS;
    }
}
