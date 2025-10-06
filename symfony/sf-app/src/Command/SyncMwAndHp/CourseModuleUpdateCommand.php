<?php

namespace App\Command\SyncMwAndHp;

use App\Command\MwCommand;
use App\Entity\Igor\CourseModule;
use App\Service\Hyperplanning\HpSoapService;
use App\Service\ImportService;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Contracts\Service\Attribute\Required;

#[AsCommand(
    name: 'app:HpToMw:courseModuleUpdate',
    description: 'Update Mw courseModule from Hp',
)]
class CourseModuleUpdateCommand extends MwCommand
{
    #[Required] public HpSoapService $hpSoapService;
    #[Required] public ImportService $importService;

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $datas = $this->entityManager->getRepository(CourseModule::class)->getHpUids();
        $hpUids = array_map(function ($data) {
            return $data['hp_uid'];
        }, $datas);

        $hpUids = array_unique($hpUids);

        ['res' => $hpUids] = $this->hpSoapService->call('ClesMatieresValidesTableauDeMatieres')($hpUids);
        ['res' => $labels] = $this->hpSoapService->call('LibellesLongsTableauDeMatieres')($hpUids);

        $datas = array_map(null, $hpUids, $labels);
        $datas = array_map(function ($pair) {
            return ['hpUid' => (string)$pair[0], 'igorName' => $pair[1]];
        }, $datas);

        //skip empty igorName
        $datas = array_filter($datas, function ($data) {
            return $data['igorName'] == '' ? null : $data;
        });

        $this->importService->import(
            datas: $datas,
            fullClassname: CourseModule::class,
            uniqKey: 'hpUid',
            flags: ['isForbidden' => false],
            flushSize: 1,                           //Listener on CourseModule.postUpdate ==> flushSize = 1
            actions: ImportService::UPDATE,
        );

        $this->importService->printResult();

        $datas = [];
        ['res' => $hpUid] = $this->hpSoapService->call('AccederMatiereParLibelleEtCode')('Matière à préciser');
        $hpUid && $datas[] = ['hpUid' => $hpUid, 'igorName' => 'Matière à préciser'];
        ['res' => $hpUid] = $this->hpSoapService->call('AccederMatiereParLibelleEtCode')('Réservation de salles');
        $hpUid && $datas[] = ['hpUid' => $hpUid, 'igorName' => 'Réservation de salles'];

        $this->importService->import(
            datas: $datas,
            fullClassname: CourseModule::class,
            uniqKey: 'igorName',
            flags: ['isForbidden' => true],
            flushSize: 1,                           //Listener on CourseModule.postUpdate ==> flushSize = 1
            actions: ImportService::CREATE + ImportService::UPDATE,
        );

        return Command::SUCCESS;
    }
}
