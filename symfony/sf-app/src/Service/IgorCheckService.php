<?php

namespace App\Service;

use App\Entity\ActionProduction;
use App\Entity\Igor\Course;
use App\Entity\Igor\IgorCourse;
use App\Service\Igor\IgorCourseService;
use App\Service\Igor\SqlIgorService;
use App\Service\Igor\TypeConverter\CourseCheckTypeConverter;
use App\Service\Igor\TypeConverter\IgorCourseTypeConverter;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Input\StringInput;
use Symfony\Component\Console\Output\ConsoleOutput;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Contracts\Service\Attribute\Required;

class IgorCheckService
{
    #[Required] public EntityManagerInterface $entityManager;
    #[Required] public SqlIgorService $sqlIgorService;
    #[Required] public IgorCourseService $igorCourseService;
    #[Required] public CourseCheckTypeConverter $courseCheckTypeConverter;
    #[Required] public ImportService $importService;
    #[Required] public IgorCourseTypeConverter $igorCourseTypeConverter;

    protected SymfonyStyle $io;
    private array $igorCoursesFromIgor;
    private array $igorUidsFromMw;
    private array $igorUidsFromIgor;
    private array $igorUidsNotInMw;
    private array $igorUidsNotInIgor;
    private array $toCheck;
    private int $countError;
    private $result;

    public function __construct()
    {
        $this->io = new SymfonyStyle(new StringInput(''), new ConsoleOutput());
    }

    public function getApCodes(): string
    {
        return implode(
            ',',
            array_map(function ($res) {
                return $res['action_production_code'];
            }, $this->entityManager->getRepository(ActionProduction::class)->getIgorCodes(withLyon: false))
        );
    }

    public function getIgorData($start, $stop, $apCodes)
    {
        $this->igorCoursesFromIgor = $this->sqlIgorService->getIgorCourse($start, $stop, $apCodes);
    }

    public function getMwData($start, $stop, $apCodes)
    {
        $this->igorUidsFromMw = $this->entityManager->getRepository(Course::class)
            ->getIgorUidByDatesAndApCodes($start, $stop, $apCodes);
    }

    public function sortDatas()
    {
        $this->igorUidsFromIgor = array_keys($this->igorCoursesFromIgor);
        $this->igorUidsNotInMw = array_diff($this->igorUidsFromIgor, $this->igorUidsFromMw);
        $this->igorUidsNotInIgor = array_diff($this->igorUidsFromMw, $this->igorUidsFromIgor);

        $this->toCheck = array_intersect($this->igorUidsFromIgor, $this->igorUidsFromMw);
    }

    public function compareIgorWithMw()
    {
        $this->countError = 0;
        foreach ($this->toCheck as $igorUid) {
            $course = $this->entityManager->getRepository(Course::class)->findOneBy(['igorUid' => $igorUid]);

            if ($errors = $this->compare($course, $this->igorCoursesFromIgor[$course->getIgorUid()])) {
                $this->countError++;

                if (
                    ($course->getIgorError()
                        ? (json_decode($course->getIgorError(), true))['errors']
                        : null)
                    !== $errors
                ) {
                    $course->setIgorError(
                        json_encode(
                            [
                                'errors' => $errors,
                                'usr' => $this->igorCoursesFromIgor[$course->getIgorUid()]['usr'],
                                'detectAt' => (new \DateTimeImmutable('now'))->format('Y-m-d H:i:s'),
                            ],
                            JSON_PRETTY_PRINT
                        )
                    );
                    $this->entityManager->persist($course);
                }
            } else {
                if ($course->getIgorError() !== null) {
                    $course->setIgorError(null);
                    $this->entityManager->persist($course);
                }
            }
        }
        $this->entityManager->flush();
    }


    private function compare($course, $igorValues): ?array
    {
        $errors = [];
        $payload = $this->igorCourseService->getPayload($course);
        $payload['intervenantNom'] = strtolower($payload['intervenantNom'] . ' ' . $payload['intervenantPrenom']);
        unset($payload['intervenantPrenom']);

        $this->courseCheckTypeConverter->convert($igorValues);

        $keyMapping = [
            "idCours" => "igorUid",
            "codeAction" => "actionProductionCode",
            "codeGroupe" => "groupNumber",
            "matiere" => "courseModule",
            "dateDebut" => "startAt",
            "dateFin" => "stopAt",
            "codeContrat" => "contractIgorUid",
            "noAvenant" => "amendmentContractNumber",
            "typeActivite" => "activityType",
            "intervenantNom" => "teacherName",
            "salles" => "classroomIgorUids"
        ];

        // compare
        foreach ($keyMapping as $key1 => $key2) {
            if ($key1 === 'salles') {
                $salles1 = $payload[$key1] ?: [];
                $salles2 = $igorValues[$key2] ?: [];
                sort($salles1);
                sort($salles2);
                if ($salles1 !== $salles2) {
                    $errors[] =
                        "$key2: " . json_encode($payload[$key1]) . " - " . json_encode(
                            $igorValues[$key2]
                        );
                }
            } else {
                if (
                    trim(mb_strtolower($payload[$key1], 'UTF-8')) !== trim(
                        mb_strtolower($igorValues[$key2], 'UTF-8')
                    )
                ) {
                    $errors[] =
                        "$key2: " . $payload[$key1] . " - " . $igorValues[$key2];
                }
            }
        }

        if (empty($errors)) {
            return null;
        } else {
            return $errors;
        }
    }

    public function manageNotInIgor()
    {
        foreach ($this->igorUidsNotInIgor as $igorUid) {
            $course = $this->entityManager->getRepository(Course::class)->findOneBy(['igorUid' => $igorUid]);
            $errors = ['not found'];

            if (
                ($course->getIgorError()
                    ? (json_decode($course->getIgorError(), true))['errors']
                    : null)
                !== $errors
            ) {
                $course->setIgorError(
                    json_encode(
                        [
                            'errors' => $errors,
                            'detectAt' => (new \DateTimeImmutable('now'))->format('Y-m-d H:i:s'),
                        ],
                        JSON_PRETTY_PRINT
                    )
                );
            }
        }
    }

    public function manageNotInMw($start, $stop)
    {
        $igorUidsNotInMw = $this->igorUidsNotInMw;

        $igorCoursesNotInMw = array_filter(
            $this->igorCoursesFromIgor,
            function ($igorCourse) use ($igorUidsNotInMw) {
                return in_array($igorCourse['igorUid'], $igorUidsNotInMw);
            }
        );

        $this->io->writeln('');
        $this->importService->import(
            datas: $igorCoursesNotInMw,
            fullClassname: IgorCourse::class,
            uniqKey: 'igorUid',
            converter: $this->igorCourseTypeConverter,
            actions: ImportService::CREATE + ImportService::UPDATE + ImportService::DELETE,
            getIdsMethod: IgorCourse::class . ':getIdsInIgor',
            onDeleteAction: IgorCourse::class . ':delete',
        );

        $this->importService->printResult();
    }

    public function printStat(): string
    {
        $result = [];
        $result[] = 'courses from Mw    : ' . count($this->igorUidsFromMw);
        $result[] = 'not in igor        : ' . count($this->igorUidsNotInIgor);
        $result[] = 'in Mw and Igor     : ' . count($this->toCheck);
        $result[] = 'courses with error : ' . $this->countError;
        $result[] = 'not in mw          : ' . count($this->igorUidsNotInMw);

        foreach ($result as $line) {
            $this->io->writeln($line);
        }

        return json_encode($result, JSON_PRETTY_PRINT);
    }
}
