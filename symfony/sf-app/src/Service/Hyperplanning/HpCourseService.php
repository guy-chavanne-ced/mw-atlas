<?php

namespace App\Service\Hyperplanning;

use App\Entity\Contract;
use App\Entity\ContractLine;
use App\Entity\Coordinator;
use App\Entity\Hp\HpObject;
use App\Entity\Hp\LogCourseHpSync;
use App\Entity\Hp\Promotion;
use App\Entity\Hp\Td;
use App\Entity\Igor\Classroom;
use App\Entity\Igor\Course;
use App\Entity\Igor\CourseModule;
use App\Entity\Teacher;
use App\Entity\Week;
use App\Entity\Year;
use App\Repository\Hp\HpObjectRepository;
use App\Service\AssignContractService;
use App\Service\Hyperplanning\TypeConverter\CoordinatorTypeConverter;
use App\Service\Igor\TypeConverter\CourseModuleTypeConverter;
use App\Service\ImportService;
use App\Service\MailerService;
use Doctrine\ORM\EntityManagerInterface;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Psr\Log\LoggerInterface;
use Symfony\Component\Console\Helper\ProgressBar;
use Symfony\Component\Console\Output\ConsoleOutput;
use Symfony\Component\Mime\Email;
use Symfony\Contracts\Service\Attribute\Required;
use Yectep\PhpSpreadsheetBundle\Factory;

class HpCourseService extends HpService
{
    #[Required] public HpDateService $hpDateService;
    #[Required] public AssignContractService $assignContractService;
    #[Required] public ImportService $importService;
    #[Required] public CoordinatorTypeConverter $coordinatorTypeConverter;
    #[Required] public MailerService $mailerService;
    #[Required] public CourseModuleTypeConverter $courseModuleTypeConverter;

    private Year $year;

    private array $ids = [];

    public ?array $fathers = [];
    public ?array $childrenCourses = [];
    public ?array $simplesCourses = [];
    public ?array $childrenOwner = [];
    public ?array $simplesOwner = [];
    public ?array $childrenModifyAt = [];
    public ?array $fathersModifyAt = [];
    public ?array $simplesModifyAt = [];
    public int $countUpdate = 0;
    public int $countCreation = 0;

    public function __construct(
        private readonly array $codesSizes,
        private readonly string $logPath,
        private string $appEnv,
        private string $appYear,
        LoggerInterface $logger,
        EntityManagerInterface $entityManager
    ) {
        parent::__construct($logger, $entityManager);
    }

    public function init(Year $year, $hpParameters): void
    {
        $this->year = $year;
        parent::init($year, $hpParameters);
        $this->hpDateService->init($year);
    }

    public function initObjectsReferences(): void
    {
        /** @var HpObjectRepository $hpObjectRepository */
        $hpObjectRepository = $this->entityManager->getRepository(HpObject::class);

        $this->ids['Teachers'] = [];
        foreach ($hpObjectRepository->getTeachersHpUids($this->year) as $res) {
            $this->ids['Teachers'][$res['hp_uid']] = $res['id'];
        }

        $this->ids['Promotions'] = [];
        foreach ($hpObjectRepository->getPromotionsHpUids($this->year) as $res) {
            $this->ids['Promotions'][$res['hp_uid']] = $res['id'];
        }

        $this->ids['Tds'] = [];
        foreach ($hpObjectRepository->getTdsHpUids($this->year) as $res) {
            $this->ids['Tds'][$res['hp_uid']] = $res['id'];
        }

        $this->ids['CourseModules'] = [];
        foreach ($this->entityManager->getRepository(CourseModule::class)->getHpUids($this->year) as $res) {
            $this->ids['CourseModules'][$res['hp_uid']] = $res['id'];
        }

        $this->ids['Classrooms'] = [];
        foreach ($hpObjectRepository->getClassroomsHpUids($this->year) as $res) {
            $this->ids['Classrooms'][$res['hp_uid']] = $res['id'];
        }

        $this->ids['Weeks'] = [];
        foreach ($this->entityManager->getRepository(Week::class)->findBy(['year' => $this->year]) as $res) {
            for ($i = 0; $i < 7; $i++) {
                $day = $res->getStartAt()->add(new \DateInterval('P' . $i . 'D'));
                $this->ids['Weeks'][$day->format('Y-m-d')] = $res->getId();
            }
        }
    }

    public function isWithinDates($session, $start, $stop): bool
    {
        $dt = new \DateTimeImmutable($session['JourEtHeureDebut']);
        $stop = $stop->add(new \DateInterval('P1D'));

        return $start <= $dt && $dt < $stop;
    }

    public function isUpToDate(Course $course, $session): bool
    {
        return $session['fatherUpdatedAt'] == $course->getHpFatherUpdatedAt()
            and $session['updatedAt'] == $course->getHpUpdatedAt();
    }

    public function update(Course $course, $session): bool
    {
        if ($this->isUpToDate($course, $session) && (string) $session['hpUid'] === $course->getHpUid()) {
            return false;
        } else {
            $course->setTeamsLinkToUpdate(true);
            $course->setHpUid($session['hpUid']);
            $course->setHpFatherUid($session['hpFatherUid']);
            $course->setHpUpdatedAt($session['updatedAt']);
            $course->setHpFatherUpdatedAt($session['fatherUpdatedAt']);
            $course->setStartAt($session['start']);
            $course->setStopAt($session['stop']);
            $course->setShortUniqKey($session['shortUniqKey']);
            $course->setActivityType($session['TypeCours']);
            $course->setOwner($session['owner']);
            $course->setTeacherCounter($session['teacherCounter']);
            $course->setClassgroupCounter($session['classgroupCounter']);

            $course->setTeacher(
                $session['Teacher']
                    ? $this->entityManager->getReference(
                        Teacher::class,
                        $this->ids['Teachers'][$session['Teacher']]
                    )
                    : null
            );

            $course->setPromotion(
                $session['Promotion']
                    ? $this->entityManager
                    ->getReference(Promotion::class, $this->ids['Promotions'][$session['Promotion']])
                    : null
            );

            $course->setTd(
                $session['Td']
                    ? $this->entityManager
                    ->getReference(Td::class, $this->ids['Tds'][$session['Td']])
                    : null
            );

            try {
                $course->setCourseModule(
                    $session['CourseModule']
                        ? $this->entityManager
                        ->getReference(CourseModule::class, $this->ids['CourseModules'][$session['CourseModule']])
                        : null
                );
            } catch (\Exception $e) {
                //todo: a gerer
            }

            $course->clearClassroom();
            foreach ($session['TableauSalle'] as $hpUid) {
                if (key_exists($hpUid, $this->ids['Classrooms'])) {
                    $classroom = $this->entityManager
                        ->getReference(Classroom::class, $this->ids['Classrooms'][$hpUid]);
                    $course->addClassroom(
                        $classroom
                    );
                }
            }

            $course->setWeek(
                $session['start']
                    ? $this->entityManager->getReference(
                        Week::class,
                        $this->ids['Weeks'][$session['start']->format('Y-m-d')]
                    )
                    : null
            );

            $this->assignContractService->assignContract($course);
            $this->addError($course);

            $course->setInHp(true);

            return true;
        }
    }

    private function logHpSync($session, Course &$course)
    {
        $log = new LogCourseHpSync();
        $log->setAction($course->getId() ? 'UPDATE' : 'CREATION')
            ->setCourse($course)
            ->setPayload(
                json_encode(
                    [
                        'hpUid' => $session['hpUid'],
                        'hpFatherUid' => $session['hpFatherUid'],
                        'updatedAt' => $session['updatedAt'],
                        'fatherUpdatedAt' => $session['fatherUpdatedAt'],
                        'start' => $session['start'],
                        'stop' => $session['stop'],
                        'shortUniqKey' => $session['shortUniqKey'],
                        'TypeCours' => $session['TypeCours'],
                        'Teacher' => $session['Teacher'],
                        'Promotion' => $session['Promotion'],
                        'Td' => $session['Td'],
                        'CourseModule' => $session['CourseModule'],
                        'Classrooms' => $session['TableauSalle'],
                    ]
                )
            );
        $course->addLogsCourseHpSync($log);
        $this->entityManager->persist($log);
    }

    public function computeSimplesSessions(&$presentsSessions, $start, $stop)
    {
        $simplesSessions = $this->getSimplesSessions();
        $this->io->writeln('create/update simple sessions');

        $progressBar = new ProgressBar(new ConsoleOutput(), count($simplesSessions));
        $progressBar->start();
        foreach ($simplesSessions as $k => $sessions) {
            $progressBar->advance();
            if ($sessions) {
                foreach ($sessions as $session) {
                    if ($this->isWithinDates($session, $start, $stop)) {
                        $this->parseHpSession($session, $k, true);
                        $course = $this->getCourse($session);

                        if ($this->update($course, $session)) {
                            $this->entityManager->persist($course);
                            $this->logHpSync($session, $course);
                            $course->getId() ? $this->countUpdate++ : $this->countCreation++;

                            if (($this->countUpdate + $this->countCreation) % 500 === 0) {
                                $this->entityManager->flush();
                                $this->entityManager->clear();
                            }
                        }

                        $presentsSessions[] = $session['shortUniqKey'];
                    }
                }
            }
        }
        $progressBar->finish();
        $this->entityManager->flush();
        $this->io->writeln("\n");

        return $simplesSessions;
    }

    public function computeChildrenSessions(&$presentsSessions, $start, $stop)
    {
        $childrenSessions = $this->getChildrenSessions();
        $this->io->writeln('create/update children sessions');

        $progressBar = new ProgressBar(new ConsoleOutput(), count($childrenSessions));
        $progressBar->start();
        foreach ($childrenSessions as $k => $sessions) {
            $progressBar->advance();
            if ($sessions) {
                foreach ($sessions as $session) {
                    if ($this->isWithinDates($session, $start, $stop)) {
                        $this->parseHpSession($session, $k, false);
                        $course = $this->getCourse($session);

                        if ($this->update($course, $session)) {
                            $this->entityManager->persist($course);
                            $this->logHpSync($session, $course);
                            $course->getId() ? $this->countUpdate++ : $this->countCreation++;

                            if (($this->countUpdate + $this->countCreation) % 500 === 0) {
                                $this->entityManager->flush();
                                $this->entityManager->clear();
                            }
                        }

                        $presentsSessions[] = $session['shortUniqKey'];
                    }
                }
            }
        }
        $progressBar->finish();
        $this->entityManager->flush();
        $this->io->writeln("\n");

        return $childrenSessions;
    }

    public function getChildrenSessions(): array
    {
        $childrenSessions = [];
        $this->io->writeln('get children details');
        $progressBar = new ProgressBar(new ConsoleOutput(), count($this->childrenCourses));
        $progressBar->start();
        foreach ($this->childrenCourses as $k => $uid) {
            $progressBar->advance();
            ['res' => $sessions] = $this->call('DetailDesSeancesPlaceesDuCours')($uid);
            foreach ($sessions as $session) {
                $session = (array) $session;
                $session['hpFatherUid'] = $this->fathers[$k];
                $childrenSessions[$k][] = $session;
            }

            file_put_contents(
                $this->logPath . '/logHp/logCourseDetail.log',
                vsprintf('%s;%s;%s;%s;' . "\n", [
                    (new \DateTimeImmutable('now'))->format('Y-m-d-m H:i:s'),
                    'Children sessions',
                    $uid,
                    json_encode($sessions),
                ]),
                FILE_APPEND,
            );
        }
        $progressBar->finish();
        $this->io->writeln('');

        return $childrenSessions;
    }

    public function getSimplesSessions(): array
    {
        $simplesSessions = [];
        $this->io->writeln('get simples details');
        $progressBar = new ProgressBar(new ConsoleOutput(), count($this->simplesCourses));
        $progressBar->start();
        foreach ($this->simplesCourses as $k => $uid) {
            $progressBar->advance();
            ['res' => $sessions] = $this->call('DetailDesSeancesPlaceesDuCours')($uid);
            foreach ($sessions as $session) {
                $session = (array) $session;
                $session['hpFatherUid'] = $uid;
                $simplesSessions[$k][] = $session;
            }
            file_put_contents(
                $this->logPath . '/logHp/logCourseDetail.log',
                vsprintf('%s;%s;%s;%s;' . "\n", [
                    (new \DateTimeImmutable('now'))->format('Y-m-d-m H:i:s'),
                    'Simple sessions',
                    $uid,
                    json_encode($sessions),
                ]),
                FILE_APPEND,
            );
        }
        $progressBar->finish();
        $this->io->writeln('');

        return $simplesSessions;
    }

    public function getCourse($session)
    {
        $course = $this->entityManager->getRepository(Course::class)->getOnHpUpdate($session['shortUniqKey']);

        return $course ?: new Course();
    }

    public function parseHpSession(&$session, $k, $isSimple)
    {
        $session['hpUid'] = $session['Cours'];
        $session['owner'] = $isSimple ? $this->simplesOwner[$k] : $this->childrenOwner[$k];

        //replace µs section with 0
        if ($isSimple) {
            $updatedAt = preg_replace('/\.\d+Z$/', '.0Z', $this->simplesModifyAt[$k]);
            $fatherUpdatedAt = preg_replace('/\.\d+Z$/', '.0Z', $this->simplesModifyAt[$k]);
        } else {
            $updatedAt = preg_replace('/\.\d+Z$/', '.0Z', $this->childrenModifyAt[$k]);
            $fatherUpdatedAt = preg_replace('/\.\d+Z$/', '.0Z', $this->fathersModifyAt[$k]);
        }

        $session['updatedAt'] = \DateTimeImmutable::createFromFormat(
            "Y-m-d\TH:i:s.u\Z",
            $updatedAt,
            new \DateTimeZone('Europe/Paris')
        );

        $session['fatherUpdatedAt'] = \DateTimeImmutable::createFromFormat(
            "Y-m-d\TH:i:s.u\Z",
            $fatherUpdatedAt,
            new \DateTimeZone('Europe/Paris')
        );

        $this->getStartAndStop($session);

        $session['CourseModule'] = $session['Matiere'] ?: null;

        $session['Teacher'] =
            ($session['TableauEnseignant'] && count($session['TableauEnseignant']) === 1)
                ? $session['TableauEnseignant'][0]
                : null;
        $session['teacherCounter'] = count($session['TableauEnseignant']);

        $promotion = count($session['TableauPromotion'] ?: []) == 1 ? $session['TableauPromotion'][0] : null;
        $td = count($session['TableauTDOption'] ?: []) == 1 ? $session['TableauTDOption'][0] : null;

        $session['classgroupCounter'] = count($session['TableauPromotion']) + count($session['TableauTDOption']);

        $session['Promotion'] = $promotion && $td ? null : $promotion;
        $session['Td'] = $promotion && $td ? null : $td;

        $session['shortUniqKey'] = 'CP';
        $session['shortUniqKey'] .= str_pad(
            $session['hpFatherUid'],
            $this->codesSizes['CP'],
            '0',
            STR_PAD_LEFT
        );
        $session['shortUniqKey'] .= '-DD' . $session['start']->format('YmdHis');
        $session['shortUniqKey'] .= '-DF' . $session['stop']->format('YmdHis');

        $session['shortUniqKey'] .= '-AP' . $session['Promotion'];
        $session['shortUniqKey'] .= '-TD' . $session['Td'];
    }

    public function getStartAndStop(&$session): void
    {
        $session['start'] = new \DateTimeImmutable($session['JourEtHeureDebut']);
        $duration = $this->convertDuration($session['Duree']);

        $session['stop'] = $this->ajouterHeuresMinutes(
            $session['JourEtHeureDebut'],
            $duration['AHeure'],
            $duration['AMinute']
        );
    }

    public function getCoursesUids($start, $stop)
    {
        if ($start && $stop) {
            ['res' => $allUids] = $this->call('TousLesCoursEntre2Dates')(
                $start->format('Y-m-d'),
                $stop->format('Y-m-d')
            );
        } else {
            ['res' => $allUids] = $this->call('TousLesCours')();
        }

        $allUids = $allUids ?: [];
        $this->io->writeln(count($allUids) . ' courseUids');

        $sliceSize = 20000;
        $sliceNum = 0;
        $continue = true;

        $this->io->writeln('restrict to placed');
        $slicedUids = [];
        while ($continue) {
            $this->io->writeln("  slice $sliceNum");
            $uids = array_slice($allUids, $sliceNum * $sliceSize, $sliceSize);
            if (($sliceNum + 1) * $sliceSize >= count($allUids)) {
                $continue = false;
            }
            $sliceNum++;
            ['res' => $tmpUids] = $this->call('RestreindreTableauDeCoursAuxCoursPlaces')($uids);
            $slicedUids = array_merge($slicedUids, $tmpUids ?: []);
        }

        $this->io->writeln(count($slicedUids) . ' courseUids to compute');

        $sliceSize = 20000;
        $sliceNum = 0;
        $continue = true;

        while ($continue) {
            $this->io->writeln("  slice $sliceNum");
            $uids = array_slice($slicedUids, $sliceNum * $sliceSize, $sliceSize);
            if (($sliceNum + 1) * $sliceSize >= count($slicedUids)) {
                $continue = false;
            }
            $sliceNum++;

            ['res' => $uids] = $this->call('ClesCoursValidesTableauDeCours')($uids);

            ['res' => $childrenCourses] = $this->call('RestreindreTableauDeCoursAuxCoursFils')($uids);
            ['res' => $childrenCourses] = $this->call('RestreindreTableauDeCoursAuxCoursPlaces')(
                $childrenCourses
            );
            $childrenCourses = $childrenCourses ?: [];

            $fathers = [];
            $errorsFather = [];
            foreach ($childrenCourses as $k => $child) {
                ['res' => $father] = $this->call('CoursPereDeCoursFils')($child);
                if ($father) {
                    $fathers[] = $father;
                } else {
                    $errorsFather[] = $k;
                }
            }
            foreach ($errorsFather as $k) {
                unset($childrenCourses[$k]);
            }
            $childrenCourses = array_values($childrenCourses);

            ['res' => $childrenModifyAt] = $this->call('DatesDernieresModificationsTableauDeCours')(
                $childrenCourses
            );
            ['res' => $fathersModifyAt] = $this->call('DatesDernieresModificationsTableauDeCours')(
                $fathers
            );
            ['res' => $childrenOwner] = $this->call('ProprietairesTableauDeCours')(
                $childrenCourses
            );

            ['res' => $uids] = $this->call('ClesCoursValidesTableauDeCours')($uids);

            ['res' => $simplesCourses] = $this->call('RestreindreTableauDeCoursAuxCoursSimples')($uids);
            ['res' => $simplesCourses] = $this->call('RestreindreTableauDeCoursAuxCoursPlaces')(
                $simplesCourses
            );
            $simplesCourses = $simplesCourses ?: [];

            ['res' => $simplesModifyAt] = $this->call('DatesDernieresModificationsTableauDeCours')(
                $simplesCourses
            );
            ['res' => $simplesOwner] = $this->call('ProprietairesTableauDeCours')(
                $simplesCourses
            );

            $this->fathers = array_merge($this->fathers, $fathers ?: []);
            $this->childrenCourses = array_merge($this->childrenCourses, $childrenCourses ?: []);
            $this->childrenModifyAt = array_merge($this->childrenModifyAt, $childrenModifyAt ?: []);
            $this->fathersModifyAt = array_merge($this->fathersModifyAt, $fathersModifyAt ?: []);
            $this->childrenOwner = array_merge($this->childrenOwner, $childrenOwner ?: []);
            $this->simplesCourses = array_merge($this->simplesCourses, $simplesCourses ?: []);
            $this->simplesModifyAt = array_merge($this->simplesModifyAt, $simplesModifyAt ?: []);
            $this->simplesOwner = array_merge($this->simplesOwner, $simplesOwner ?: []);
        }
        $this->io->writeln('');

        if (!empty($this->getErrors())) {
            throw new \Exception('Soap error while reading courses Uids');
        }
    }

    public function updateCoordinators()
    {
        ['res' => $promotionsIds] = $this->call('ToutesLesPromotions')();
        ['res' => $coordinatorsIds]
            = $this->call('CoordinateursPedagogiquesTableauDePromotions')($promotionsIds);
        $datas = array_map(
            function ($promotionId, $coordinatorId) {
                $coordinatorId === 0 && $coordinatorId = null;

                return ['promotion' => (string) $promotionId, 'coordinator' => $coordinatorId];
            },
            $promotionsIds,
            $coordinatorsIds
        );

        $this->coordinatorTypeConverter->init($this->year);
        $this->importService->import(
            datas: $datas,
            fullClassname: Coordinator::class,
            uniqKey: 'teacher',
            converter: $this->coordinatorTypeConverter,
            actions: ImportService::CREATE + ImportService::UPDATE,
        );

        $this->importService->printResult();
    }

    public function updateCourseModule(): void
    {
        $this->courseModuleTypeConverter->init($this->year);

        $datas = [];
        ['res' => $hpUid] = $this->call('AccederMatiereParLibelleEtCode')('Matière à préciser');
        $hpUid && $datas[] = ['hpUid' => $hpUid, 'igorName' => 'Matière à préciser'];
        ['res' => $hpUid] = $this->call('AccederMatiereParLibelleEtCode')('Réservation de salles');
        $hpUid && $datas[] = ['hpUid' => $hpUid, 'igorName' => 'Réservation de salles'];

        $this->importService->import(
            datas: $datas,
            fullClassname: CourseModule::class,
            uniqKey: 'igorName',
            flags: ['isForbidden' => true],
            converter: $this->courseModuleTypeConverter,
            flushSize: 1,      //Listener on CourseModule.postUpdate ==> flushSize = 1
            actions: ImportService::CREATE + ImportService::UPDATE,
        );

        $sliceSize = 20000;
        $sliceNum = 0;
        $continue = true;

        $idsCourses = array_merge($this->childrenCourses, $this->simplesCourses ?: []);

        $uids = [];
        $labels = [];
        while ($continue) {
            $this->io->writeln("  slice $sliceNum");
            $idsCoursesSliced = array_slice($idsCourses, $sliceNum * $sliceSize, $sliceSize);
            if (($sliceNum + 1) * $sliceSize >= count($idsCourses)) {
                $continue = false;
            }
            $sliceNum++;

            ['res' => $idsCoursesSliced] = $this->call('ClesCoursValidesTableauDeCours')($idsCoursesSliced);

            ['res' => $tmpUids] = $this->call('MatieresTableauDeCours')($idsCoursesSliced);
            $tmpUids = array_unique($tmpUids);

            ['res' => $tmpLabels] = $this->call('LibellesLongsTableauDeMatieres')($tmpUids);

            $uids = array_merge($uids, $tmpUids ?: []);
            $labels = array_merge($labels, $tmpLabels ?: []);
        }

        $datas = array_map(null, $uids, $labels);
        $datas = array_map(function ($pair) {
            return ['hpUid' => (string) $pair[0], 'igorName' => $pair[1]];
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
            converter: $this->courseModuleTypeConverter,
            flushSize: 1,      //Listener on CourseModule.postUpdate ==> flushSize = 1
            actions: ImportService::CREATE + ImportService::UPDATE
        );
        $this->importService->printResult();
    }

    // utilisé par CourseRecoveryCommand -> a supprimer
    public function courseSync(Course &$course): void
    {
        $status = $this->getHpStatus($course);

        $hpWeekNum = $this->hpDateService->getHpWeekNum($course->getStartAt());
        $hpDelay = $this->hpDateService->getHpDateDelay($course->getStartAt());
        $hpDuration = $this->hpDateService->getHpDuration($course->getStartAt(), $course->getStopAt());

        if ($status === 'CREATION_NEEDED') {
            ['res' => $hpUid, 'error' => $error]
                = $this->call('CreerCoursVariableCumulable', $course)(
            //matiere
                    $course->getCourseModule()?->getHpUid(),
                    //duree
                    $hpDuration,
                    //enseignants
                    $course->getContractLine()?->getContract()?->getTeacher()
                        ? [$course->getContractLine()->getContract()->getTeacher()->getHpUid()]
                        : [],
                    //groupes
                    [],
                    //promotions
                    $course->getPromotion()?->getHpUid() ? [$course->getPromotion()?->getHpUid()] : [],
                    //tds/options
                    $course->getTd()?->getHpUid() ? [$course->getTd()?->getHpUid()] : [],
                    //salles
                    $course->getHpClassrooms(),
                    [$hpWeekNum],
                    //semaines
                    1                                                                                   //nombreSeance
                );

            if ($hpUid) {
                $this->call('ModifierTypeCours', $course)(
                    $hpUid,
                    $course->getActivityType()
                );
                $this->call('ModifierPlaceCours', $course)(
                    $hpUid,
                    $hpDelay,
                    [$hpWeekNum],
                    0
                );

                $course->setHpUid($hpUid);

                $shortUniqKey = 'CP';
                $shortUniqKey .= str_pad($hpUid, $this->codesSizes['CP'], '0', STR_PAD_LEFT);
                $shortUniqKey .= '-DD' . $course->getStartAt()->format('YmdHis');
                $shortUniqKey .= '-DF' . $course->getStopAt()->format('YmdHis');

                $course->setShortUniqKey($shortUniqKey);
                $course->setInHp(true);
                $course->setToSync(false);
                $this->log(
                    [
                        'action' => 'courseModule_creation',
                        'context' =>
                            [
                                'igorUid' => $course->getIgorUid(),
                                'hpUid' => $course->getHpUid(),
                            ],
                    ]
                );
            }
        }
        if ($course->getHpUid()) {
            $classGroup = $course->getPromotion() ?: $course->getTd();
            $school =
                ($classGroup?->getActionProduction()->getTrainingPeriod()->getRegion()->getCampus()
                    && $classGroup?->getActionProduction()->getTrainingPeriod()->getBrand())
                    ? [
                    $classGroup->getActionProduction()->getTrainingPeriod()->getBrand()
                    . ' ' . $classGroup->getActionProduction()->getTrainingPeriod()->getRegion()->getCampus(),
                ] : [];

            $familiesValue = $this->transposeFamiliesValues(['ECOLE' => $school]);

            foreach ($familiesValue as $familyName => $labels) {
                $labels
                && $this->setFamilyValues(
                    'Cours',
                    $course->getHpUid(),
                    $labels,
                    $familyName
                );
            }
        }
    }

    public function convertDuration($duration)
    {
        $minuts = round($duration * 24 * 60);
        $hours = intdiv($minuts, 60);
        $minuts = $minuts - 60 * $hours;

        return (['AHeure' => $hours, 'AMinute' => $minuts]);
    }

    public function ajouterHeuresMinutes($datetime, $heures, $minutes)
    {
        $date = new \DateTimeImmutable($datetime);
        $interval = new \DateInterval('PT' . $heures . 'H' . $minutes . 'M');

        return $date->add($interval);
    }

    private function contractMatch(Contract $contract, Course $course): bool
    {
        $match = false;

        if (
            $contract->getStandardContract()?->getLabel() === 'CDI'
            and $contract->getStartAt() <= $course->getStartAt()
            and ($contract->getStopAt() === null or $contract->getStopAt() >= $course->getStartAt())
        ) {
            $match = true;
        } else {
            if (
                $contract->getStartAt() <= $course->getStartAt()
                and $course->getStartAt() <= $contract->getStopAt()
            ) {
                /** @var ContractLine $line */
                foreach ($contract->getContractLines() as $line) {
                    if (
                        $line->getBrand() ===
                        $course->getClassGroup()?->getActionProduction()->getTrainingPeriod()->getBrand()
                    ) {
                        $match = true;
                        break;
                    }
                }
            }
        }

        return $match;
    }

    public function checkIfCoursesExistOnHp($courses)
    {
        $coursesExist = [];
        $coursesDontExist = [];

        /** @var Course $course */
        foreach ($courses as $course) {
            $canBeDeleted = true;
            $exist = false;


            ['res' => $isSimple] = $this->call('CoursEstUnCoursSimple')($course->getHpUid());
            if ($isSimple) {
                $hpFatherUid = $course->getHpUid();
            } else {
                ['res' => $hpFatherUid] = $this->call('CoursPereDeCoursFils')($course->getHpUid());
            }

            $this->call('');
            ['res' => $isValid]
                = $this->call('CleCoursEstValide')($course->getHpUid());
            if ($isValid) {
                ['res' => $isUnplaced]
                    = $this->call('EstCoursNonPlace')($course->getHpUid());
                if (!$isUnplaced) {
                    ['res' => $sessions]
                        = $this->call('DetailDesSeancesPlaceesDuCours')($course->getHpUid());
                    $sessionExist = false;
                    foreach ($sessions as $session) {
                        $session = (array) $session;
                        $this->getStartAndStop($session);
                        if (
                            $session['start']->format('Y-m-d H:i:s')
                            === $course->getStartAt()->format('Y-m-d H:i:s')
                            && $session['stop']->format('Y-m-d H:i:s')
                            === $course->getStopAt()->format('Y-m-d H:i:s')
                        ) {
                            $session['shortUniqKey'] = 'CP';
                            $session['shortUniqKey'] .= str_pad(
                                $hpFatherUid,
                                $this->codesSizes['CP'],
                                '0',
                                STR_PAD_LEFT
                            );
                            $session['shortUniqKey'] .= '-DD' . $session['start']->format('YmdHis');
                            $session['shortUniqKey'] .= '-DF' . $session['stop']->format('YmdHis');

                            $promotion = count($session['TableauPromotion'] ?: []) == 1
                                ? $session['TableauPromotion'][0]
                                : null;
                            $td = count($session['TableauTDOption'] ?: []) == 1
                                ? $session['TableauTDOption'][0]
                                : null;

                            $session['Promotion'] = $promotion && $td ? null : $promotion;
                            $session['Td'] = $promotion && $td ? null : $td;

                            $session['shortUniqKey'] .= '-AP' . $session['Promotion'];
                            $session['shortUniqKey'] .= '-TD' . $session['Td'];

                            if ($session['shortUniqKey'] === $course->getShortUniqKey()) {
                                $sessionExist = true;
                            }
                        }
                    }
                    if ($sessionExist) {
                        $exist = true;
                    }
                }
            }
            if ($exist) {
                $coursesExist[] = $course;
            } else {
                $coursesDontExist[] = $course;
            }
        }

        return ['coursesExist' => $coursesExist, 'coursesDontExist' => $coursesDontExist];
    }

    public function deleteCourses($courses)
    {
        /** @var Course $toDelete */
        foreach ($courses as $course) {
            $course->setInHp(false);
            $course->setHpUid(null);

            $this->entityManager->persist($course);

            $log = new LogCourseHpSync();
            $course->addLogsCourseHpSync($log);
            $log->setAction('DELETION');

            $this->entityManager->persist($course);
            $this->entityManager->persist($log);
        }
        $this->entityManager->flush();
    }

    public function sendDeletionEmail($toDeleteOk, $toDeleteKo)
    {
        $factory = new Factory();
        $spreadsheet = $factory->createSpreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $header = [
            'detectedAt',
            'hpUid',
            'igorUid',
            'mwUid',
            'startAt',
            'stopAt',
            'weekNumber',
            'apCode',
            'groupNumber',
            'courseModule',
            'teacherLastName',
            'teacherFirstName',
            'campus',
            'brand',
            'deletionStatus',
        ];
        foreach ($header as $column => $head) {
            $sheet->setCellValue([$column + 1, 1], $head);
        }

        $now = (new \DateTimeImmutable('now'))->format('Y-m-d H:i:s');

        $row = 2;
        /** @var Course $course */
        foreach ($toDeleteOk as $course) {
            $column = 1;
            $sheet->setCellValue([$column++, $row], $now);
            $sheet->setCellValue([$column++, $row], $course->getHpUid());
            $sheet->setCellValue([$column++, $row], $course->getIgorUid());
            $sheet->setCellValue([$column++, $row], $course->getId());
            $sheet->setCellValue([$column++, $row], $course->getStartAt()?->format('Y-m-d H:i:s'));
            $sheet->setCellValue([$column++, $row], $course->getStopAt()?->format('Y-m-d H:i:s'));
            $sheet->setCellValue([$column++, $row], $course->getWeek()?->getNumber());
            $sheet->setCellValue(
                [$column++, $row],
                $course->getClassGroup()?->getActionProduction()?->getActionProductionCode()
            );
            $sheet->setCellValue([$column++, $row], $course->getClassGroup()?->getGroupNumber());
            $sheet->setCellValue([$column++, $row], $course->getCourseModule()?->getHpName());
            $sheet->setCellValue([$column++, $row], $course->getTeacher()?->getHpLastName());
            $sheet->setCellValue([$column++, $row], $course->getTeacher()?->getHpFirstName());
            $sheet->setCellValue(
                [$column++, $row],
                $course->getClassGroup()?->getActionProduction()
                       ?->getTrainingPeriod()?->getRegion()?->getCampus()?->getHpName()
            );
            $sheet->setCellValue(
                [$column++, $row],
                $course->getClassGroup()?->getActionProduction()?->getTrainingPeriod()?->getBrand()?->getHpName()
            );
            $sheet->setCellValue([$column++, $row], 'not in hp, deletion passed');
            $row++;
        }
        foreach ($toDeleteKo as $course) {
            $column = 1;
            $sheet->setCellValue([$column++, $row], $now);
            $sheet->setCellValue([$column++, $row], $course->getHpUid());
            $sheet->setCellValue([$column++, $row], $course->getIgorUid());
            $sheet->setCellValue([$column++, $row], $course->getId());
            $sheet->setCellValue([$column++, $row], $course->getStartAt()?->format('Y-m-d H:i:s'));
            $sheet->setCellValue([$column++, $row], $course->getStopAt()?->format('Y-m-d H:i:s'));
            $sheet->setCellValue([$column++, $row], $course->getWeek()?->getNumber());
            $sheet->setCellValue(
                [$column++, $row],
                $course->getClassGroup()?->getActionProduction()?->getActionProductionCode()
            );
            $sheet->setCellValue([$column++, $row], $course->getClassGroup()?->getGroupNumber());
            $sheet->setCellValue([$column++, $row], $course->getCourseModule()?->getHpName());
            $sheet->setCellValue([$column++, $row], $course->getTeacher()?->getHpLastName());
            $sheet->setCellValue([$column++, $row], $course->getTeacher()?->getHpFirstName());
            $sheet->setCellValue(
                [$column++, $row],
                $course->getClassGroup()?->getActionProduction()
                       ?->getTrainingPeriod()?->getRegion()->getCampus()?->getHpName()
            );
            $sheet->setCellValue(
                [$column++, $row],
                $course->getClassGroup()?->getActionProduction()?->getTrainingPeriod()?->getBrand()?->getHpName()
            );
            $sheet->setCellValue([$column++, $row], 'in hp, deletion blocked');
            $row++;
        }

        $writerXlsx = IOFactory::createWriter(
            $spreadsheet,
            'Xlsx'
        );
        $fileName = sys_get_temp_dir() . '/' . 'coursesDeletion.xlsx';
        $writerXlsx->save($fileName);

        $email = (new Email())
            ->from('noreply.middleware@competences-developpement.fr')
            ->subject(
                vsprintf(
                    "HpMw - %s%s. Alerte Tentative de suppression de cours: %s ok, %s en erreur",
                    [$this->appEnv, $this->appYear, count($toDeleteOk), count($toDeleteKo)]
                )
            )
            ->html(
                '<p>Bonjour,</p><p>Veuillez trouver en pièce jointe, la liste des cours que le systeme essaie de '
                . 'supprimer</p>'
            )
            ->attachFromPath($fileName);

        $recipients = $this->mailerService->getEmails('app:HpToMw:course');

        foreach ($recipients as $recipient) {
            $email->addTo(trim($recipient));
        }

        try {
            $this->mailerService->mailer->send($email);
        } catch (\Exception $e) {
            throw new \Exception(
                'Alerte Tentative de suppression de cours - cannot send email ' . $e->getMessage()
            );
        }
        $this->io->success('Deletion email is sent');
    }

    public function addError(Course &$course): void
    {
//        if (!$course->getTeacher()) {
//            $course->setError(true);
//            $course->setErrorLog(
//                ($course->getErrorLog() ? $course->getErrorLog() . ' | ' : '') . 'pas d\'intervenant (HYP)'
//            );
//        }
//        if (!$course->getContract()) {
//            $course->setError(true);
//            $course->setErrorLog(
//                ($course->getErrorLog() ? $course->getErrorLog() . ' | ' : '') . 'pas de contrat (IGOR)'
//            );
//        }
//        if (!$course->getActivityType()) {
//            $course->setError(true);
//            $course->setErrorLog(
//                ($course->getErrorLog() ? $course->getErrorLog() . ' | ' : '') . 'pas de type d\'activité (HYP)'
//            );
//        }
    }
}
