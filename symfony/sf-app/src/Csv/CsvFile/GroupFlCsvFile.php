<?php

namespace App\Csv\CsvFile;

use App\Csv\CsvInterface;
use App\Csv\Mapper\GroupFlMapper;
use App\Entity\Year;
use App\Repository\YearRepository;
use App\Service\Igor\SqlIgorService;

class GroupFlCsvFile implements CsvInterface
{
    private Year $previousYear;
    private Year $currentYear;

    public function __construct(
        private readonly SqlIgorService $sqlIgorService,
        private readonly YearRepository $yearRepository,
        private readonly GroupFlMapper $groupFlMapper,
    ) {
    }

    public function getDelimiter(): string
    {
        return ';';
    }

    public function getHeaders(): array
    {
        return [
            'ID_Externe',
            'NOM_GROUPE',
            'ABREGE_GROUPE',
            'ETENDU_GROUPE',
            'CODE_FORMATION',
            'CODE_PERIODE',
            'DATE_DEBUT',
            'DATE_FIN',
            'CODE_SITE',
            'EFFECTIF_MAXI',
            'MODULAIRE',
            'CAL_PLANNING',
            'GROUPE_PLANNING',
        ];
    }

    /**
     * @param string[] $parameters
     * @return iterable
     */
    public function getDataSources(array $parameters): iterable
    {
        $this->currentYear = $this->yearRepository->findOneBy(['name' => $parameters['currentYear']]);
        $this->previousYear = $this->yearRepository->findOneBy(['name' => $parameters['previousYear']]);

        return $this
            ->sqlIgorService
            ->getGroupFlDataSources($this->currentYear, $this->previousYear);
    }

    public function transformDataSourceItemToRow(mixed $item): array
    {
        $groupFl = $this->groupFlMapper->convert($item, $this->previousYear, $this->currentYear);

        return [
            $groupFl->getGroupId(),
            $groupFl->getGroupShortName(),
            $groupFl->getGroupMidlleName(),
            $groupFl->getGroupLongName(),
            $groupFl->getTrainingCode(),
            $groupFl->getPeriodCode()->value,
            $groupFl->getStartAt()->format('d/m/Y'),
            $groupFl->getStopAt()->format('d/m/Y'),
            $groupFl->getEstablishmentCode(),
            $groupFl->getMaxWorkforce(),
            $groupFl->getModular(),
            $groupFl->getCalendarPlanning(),
            $groupFl->getGroupPlanning(),
        ];
    }

    public function getFilename(): string
    {
        return 'IGORToYPAREO-GroupeFL.csv';
    }
}
