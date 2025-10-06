<?php

namespace App\Csv\CsvFile;

use App\Csv\CsvInterface;
use App\Csv\Mapper\TrainingCatalogMapper;
use App\Repository\YearRepository;
use App\Service\Igor\SqlIgorService;
use App\Service\Ypareo\Provider\DiplomaPreparedProvider;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class TrainingCatalogCsvFile implements CsvInterface
{
    private array $diplomaPreparedYpareoIds = [];

    public function __construct(
        private readonly SqlIgorService $sqlIgorService,
        private readonly YearRepository $yearRepository,
        private readonly DiplomaPreparedProvider $diplomaProvider,
        private readonly array $trainingCatalogLevels,
        private readonly TrainingCatalogMapper $trainingCatalogMapper,
        private readonly ValidatorInterface $validator,
    ) {
    }

    public function getDelimiter(): string
    {
        return ';';
    }

    public function getHeaders(): array
    {
        return [
            'ID_EXTERNE_FORMATION',
            'NOM_FORMATION',
            'CODE_DIPLOME_PREPARE',
            'CODE_SECTEUR_ACTIVITE',
            'IS_FL',
            'COMMENTAIRE',
        ];
    }

    /**
     * @param string[] $parameters
     * @return iterable
     */
    public function getDataSources(array $parameters): iterable
    {
        $currentYear = $this->yearRepository->findOneBy(['name' => $parameters['currentYear']]);
        $previousYear = $this->yearRepository->findOneBy(['name' => $parameters['previousYear']]);
        $this->diplomaPreparedYpareoIds = $this->diplomaProvider->findAllByShortName();

        return $this
            ->sqlIgorService
            ->getTrainingCatalogDataSources($currentYear, $previousYear);
    }

    public function transformDataSourceItemToRow(mixed $item): array
    {
        $trainingCatalog = $this->trainingCatalogMapper->convert($item);

        $errors = $this->validator->validate($trainingCatalog);
        $comment = '';

        if (0 < $errors->count()) {
            foreach ($errors as $error) {
                $comment .= $error->getMessage();
            }
        }

        $diplomaPreparedShortName = null;
        $diplomaPreparedYpareoId = null;

        if (isset($this->trainingCatalogLevels[$item['PROGRAM_LEVEL']])) {
            $diplomaPreparedShortName = $this->trainingCatalogLevels[$item['PROGRAM_LEVEL']];
            $diplomaPreparedYpareoId = $this->diplomaPreparedYpareoIds[$diplomaPreparedShortName];
        }

        return [
            'ID_EXTERNE_FORMATION' => $trainingCatalog->getExternalTrainingId(),
            'NOM_FORMATION' => \sprintf(
                '%s - %s - %s',
                '#RDD',
                $trainingCatalog->getBrand(),
                $diplomaPreparedShortName
            ),
            'CODE_DIPLOME_PREPARE' => $diplomaPreparedYpareoId,
            'CODE_SECTEUR_ACTIVITE' => $trainingCatalog->getSectorActivityCode(),
            'IS_FL' => $trainingCatalog->getIsFl(),
            'COMMENTAIRE' => $comment,
        ];
    }

    public function getFilename(): string
    {
        return 'IGORToYPAREO-CatFormation.csv';
    }
}
