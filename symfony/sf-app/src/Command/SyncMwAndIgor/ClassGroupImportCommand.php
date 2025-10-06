<?php

namespace App\Command\SyncMwAndIgor;

use App\Command\MwCommand;
use App\Entity\Hp\Promotion;
use App\Entity\Hp\Td;
use App\Repository\Igor\ClassGroupRepository;
use App\Service\Igor\SqlIgorService;
use App\Service\Igor\TypeConverter\PromotionTypeConverter;
use App\Service\Igor\TypeConverter\TdTypeConverter;
use App\Service\ImportService;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Contracts\Service\Attribute\Required;

#[AsCommand(
    name: 'app:IgorToMw:classGroup',
    description: 'Import groups from Igor to Mw',
)]
class ClassGroupImportCommand extends MwCommand
{
    #[Required] public PromotionTypeConverter $promotionTypeConverter;
    #[Required] public TdTypeConverter $tdTypeConverter;
    #[Required] public SqlIgorService $sqlIgorService;
    #[Required] public ImportService $importService;
    #[Required] public ClassGroupRepository $classGroupRepository;

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $this->io->title('Promotions: get datas');
        $datas = $this->sqlIgorService->getIgorPromotion();

        $this->io->title('import');
        $idsBeforeImport = $this->classGroupRepository->getIdsInIgor('promotion');
        $this->importService->import(
            $datas,
            Promotion::class,
            'igorUid',
            ['toSync' => true],
            $this->promotionTypeConverter
        );
        $notInIgorIds = array_diff(
            $idsBeforeImport,
            $this->importService->upToDateIds,
            $this->importService->updatedIds,
        );
        $this->importService->countDelete = count($notInIgorIds);
        $this->classGroupRepository->markNotInIgor($notInIgorIds);
        $this->result = "promotion: " . $this->importService->printResult();

        $this->io->title('Tds: get datas');
        $datas = $this->sqlIgorService->getIgorTd();

        $this->io->title('import');
        $idsBeforeImport = $this->classGroupRepository->getIdsInIgor('td');
        $this->importService->import(
            datas: $datas,
            fullClassname: Td::class,
            uniqKey: 'igorUid',
            flags: ['toSync' => true],
            converter: $this->tdTypeConverter,
        );
        $notInIgorIds = array_diff(
            $idsBeforeImport,
            $this->importService->upToDateIds,
            $this->importService->updatedIds,
        );
        $this->importService->countDelete = count($notInIgorIds);
        $this->classGroupRepository->markNotInIgor($notInIgorIds);
        $this->result .= "\ntd: " . $this->importService->printResult();

        $this->classGroupRepository->markToSync();

        return Command::SUCCESS;
    }
}
