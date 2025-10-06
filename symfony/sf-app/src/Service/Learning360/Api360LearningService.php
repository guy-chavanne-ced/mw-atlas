<?php

namespace App\Service\Learning360;

use App\Entity\Hp\Promotion;
use App\Entity\Hp\Td;
use App\Entity\Igor\Brand;
use App\Entity\Igor\ClassGroup;
use App\Entity\Igor\Registration;
use App\Entity\Student;
use App\Entity\Teacher;
use App\Entity\Learning360Brand;
use App\Entity\Learning360GroupTeacher;
use App\Entity\Learning360Object;
use App\Entity\Learning360Promotion;
use App\Entity\Learning360School;
use App\Entity\Learning360SchoolTeacher;
use App\Entity\Learning360Student;
use App\Entity\Learning360Td;
use App\Entity\Learning360Teacher;
use App\Entity\Learning360TrainingPeriod;
use App\Entity\School;
use App\Entity\TrainingPeriod;
use App\Repository\Igor\BrandRepository;
use App\Repository\Igor\RegistrationRepository;
use App\Repository\TeacherRepository;
use App\Repository\Learning360\Learning360ObjectRepository;
use App\Repository\SchoolRepository;
use App\Repository\TrainingPeriodRepository;
use DateInterval;
use DateTime;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;
use Symfony\Component\Console\Helper\ProgressBar;
use Symfony\Component\Console\Input\StringInput;
use Symfony\Component\Console\Output\ConsoleOutput;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\HttpClient\HttpClient;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Contracts\HttpClient\Exception\TransportExceptionInterface;
use Symfony\Contracts\Service\Attribute\Required;

class Api360LearningService
{
    #[required] public BrandRepository $brandRepository;
    #[Required] public SchoolRepository $schoolRepository;
    #[Required] public TrainingPeriodRepository $trainingPeriodRepository;
    #[Required] public RegistrationRepository $registrationRepository;
    #[Required] public TeacherRepository $teacherRepository;
    #[Required] public Learning360ObjectRepository $learning360ObjectRepository;
    #[Required] public EntityManagerInterface $em;

    protected SymfonyStyle $io;

    //trainingPeriod
    private string $idCustomField;
    private string $value;
    private LoggerInterface $logger;


    public function __construct(
        private readonly array $customsFields,
        private readonly string $root,
        private readonly string $rootTeacher,
        private readonly string $baseUrl,
        private readonly string $connection,
        LoggerInterface $logger
    ) {
        $this->logger = $logger;
        $this->io = new SymfonyStyle(new StringInput(''), new ConsoleOutput());
    }


    //  public static $baseUrl = 'https://reseau-cd.staging.360learning-dev.com/api/v1/';
    // public static $connection = '?apiKey=b08b1480ce734ceaa6a81fd8655276ba&company=64101f52bc34cab62428f801';
    public $groupService;

    // FUNCTIONS API //////////////


    public function constructionUrl($entity)
    {
        $url = $this->baseUrl . $entity . $this->connection;

        return $url;
    }

    public function checkBack($response)
    {
        $statusCode = $response->getStatusCode();
        if ($statusCode == Response::HTTP_OK) {
            $content = $response->getContent();

            return $content;
        } else {
            return null;
        }
    }

    /**
     * @throws TransportExceptionInterface
     */
    public function getApi($url)
    {
        $client = HttpClient::create([
            'verify_peer' => false,
            'verify_host' => false,
        ]);
        $response = $client->request('GET', $url);

        return $this->checkBack($response);
    }


    /**
     * @throws TransportExceptionInterface
     * @throws TransportExceptionInterface
     */
    public function postApi($url, $payload, $type)
    {
        $client = HttpClient::create();
        $response = $client->request('POST', $url, ['json' => $payload,]);
        $json = json_decode($this->checkBack($response), true);

        if ($json != null) {
            $id = match ($type) {
                'group' => $json['id'],
                'user' => $json['_id'],
                default => null,
            };
        } else {
            $id = null;
        }

        return $id;
    }

    /**
     * @throws TransportExceptionInterface
     */
    public function putApi($url, $payload)
    {
        $client = HttpClient::create();
        $response = $client->request('PUT', $url, ['json' => $payload]);

        return $this->checkBack($response);
    }

    public function deleteApi($url)
    {
        $client = HttpClient::create();
        $response = $client->request('DELETE', $url);

        return $this->checkBack($response);
    }
    //FUNCTIONS GROUPS ////////////

    /**
     * @throws TransportExceptionInterface
     */
    public function getGroup($idGroup)
    {
        $entity = 'groups/' . $idGroup;
        $url = $this->constructionUrl($entity);

        return $this->getApi($url);
    }

    public function getGroups(): array
    {
        $entity = 'groups';
        $url = $this->constructionUrl($entity);
        $groups = $this->getApi($url);
        $groups = json_decode($groups, true);
        $resGroups = [];
        foreach ($groups as $group) {
            if (isset($group['parent']) && isset($group['custom']) && isset($group['_id'])) {
                $resGroups[] = $group;
            }
        }

        return $resGroups;
    }

    /**
     * @throws TransportExceptionInterface
     */
    public function postGroup($payload)
    {
        $entity = 'groups/';
        $url = $this->constructionUrl($entity);

        return $this->postApi($url, $payload, 'group');
    }

    /**
     * @throws TransportExceptionInterface
     */
    public function putGroup($idGroup, $payload)
    {
        $entity = 'groups/' . $idGroup;
        $url = $this->constructionUrl($entity);

        return $this->putApi($url, $payload);
    }


    public function addGroup($id360Group, $id360Person, $role)
    {
        $payload = [
            'role' => $role,
        ];
        $entity = 'groups/' . $id360Group . '/users/' . $id360Person;
        $url = $this->constructionUrl($entity);

        return $this->putApi($url, $payload);
    }


    public function removeGroup($id360Group, $id360Person)
    {
        $entity = 'groups/' . $id360Group . '/users/' . $id360Person;
        $url = $this->constructionUrl($entity);

        return $this->deleteApi($url);
    }

    // FUNCTIONS COURSE //////


    public function getCourse($idCourse)
    {
        $entity = 'courses/' . $idCourse;
        $url = $this->constructionUrl($entity);

        return $this->getApi($url);
    }

    // FUNCTIONS USERS /////

    public function getUser($email)
    {
        $entity = 'users/' . $email;
        $url = $this->constructionUrl($entity);
        $res = $this->getApi($url);

        return json_decode($res, true);
    }

    public function getUsers()
    {
        $entity = 'users';
        $url = $this->constructionUrl($entity);

        return $this->getApi($url);
    }

    public function postUser($payload)
    {
        $entity = 'users/';
        $url = $this->constructionUrl($entity);

        $res = $this->postApi($url, $payload, 'user');

        return $res;
    }

    public function putUser($idUser, $payload)
    {
        $entity = 'users/' . $idUser;
        $url = $this->constructionUrl($entity);

        return $this->putApi($url, $payload);
    }

    public function deleteUser($email)
    {
        $email = str_replace('@', '%40', $email);
        $entity = 'users/' . $email;
        $url = $this->constructionUrl($entity);

        return $this->deleteApi($url);
    }

    public function putCustomField($idUser, $listCustomFields)
    {
        $payload = [
            "customFields" =>
                $listCustomFields,

        ];

        return $this->putUser($idUser, $payload);
    }

    private function putUserInGroup(mixed $idGroupTeacher, string $userEmail, array $payload): void
    {
        $entity = 'groups/' . $idGroupTeacher . '/users/' . $userEmail;
        $url = $this->constructionUrl($entity);
        $this->putApi($url, $payload);
    }

    //FUNCTIONS ADVANCE


    public function addCustomField(array $listCustomFields, $id, $value): array
    {
        $listCustomFields[] = [
            "customField" => $id,
            "value" => $value,
        ];

        return $listCustomFields;
    }

    public function getStatus($user): string
    {
        $getClass = get_class($user);
        if ($getClass == Student::Class or $getClass == Teacher::Class) {
            $inIgor = $user->isInIgor();
        } else {
            $inIgor = true;
        }
        // $inIgor = $user->isInIgor();

        $learning360Object = $user->getLearning360Object();
        if ($learning360Object) {
            $id360 = $learning360Object->getLearning360Uid();
            $toSync = $learning360Object->isToSync();
        } else {
            $id360 = null;
            $toSync = null;
        }


        if ($inIgor === true && $id360 === null) {
            return 'creation';
        } elseif ($inIgor === true && $id360 != null && $toSync === true) {
            return 'update';
        } elseif (
            $inIgor === true && $id360 != null && get_class(
                $user
            ) === Teacher::Class && $user->getLearning360GroupTeacher() == null
        ) {
            return 'update';
        } else {
            return 'upToDate';
        }
    }

    //// Student Function ////////////


    public function setStudentCustomField($student): array
    {
        $listCustomFields = [];
        $registrations = $student->getRegistrations();
        /** @var Registration $registration */
        $campuses = [];
        foreach ($registrations as $registration) {
            $campuses[] = $registration->getClassgroup()->getActionProduction()
                ->getTrainingPeriod()->getRegion()->getCampus()->getHpName();
        }
        $campuses = array_unique($campuses);
        if (count($campuses) != 0) {
            $campus = $campuses[0] = $registration->getClassgroup()
                ->getActionProduction()->getTrainingPeriod()->getRegion()->getCampus()
                ->getHpName();
        } else {
            $campus = null;
        }
        $brands = [];
        $brands = $student->getBrands();
        $brands = array_unique($brands);
        if (count($brands) != 0) {
            $brand = $brands[0];
        } else {
            $brand = null;
        }
        $listValueCustomFields = [];

        $listValueCustomFields['Campus'] = $campus;
        $listValueCustomFields['Civility'] = $student->getCivility();
        $listValueCustomFields['Curses'] = 'TODO';
        $listValueCustomFields['Cycle'] = 'TODO';
        $listValueCustomFields['Debut_PF'] = 'TODO';
        $listValueCustomFields['Fin_PF'] = 'TODO';
        $listValueCustomFields['Function'] = 'Apprenant';
        $listValueCustomFields['Handicap'] = 'TODO';
        $listValueCustomFields['Inscription'] = 'TODO';
        $listValueCustomFields['Marque'] = $brand;

        foreach ($listValueCustomFields as $customField => $value) {
            if ($value != null) {
                $listCustomFields = $this->addCustomField(
                    $listCustomFields,
                    $this->customsFields[$customField],
                    $value
                );
            }
        }

        return $listCustomFields;
    }

    //TODO utiliser deleteUser pour supprimer l'utilisateur
    public function getDateToDesactivate($user): ?string
    {
        $dateFin = new DateTime(date('Y-m-d'));

        $getClass = get_class($user);
        if ($getClass == Student::Class) {
            $dateToDeactivate = $dateFin->add(new DateInterval('P60D'));
        } elseif ($getClass == Teacher::Class) {
            $dateToDeactivate = $dateFin->add(new DateInterval('P730D'));
        } else {
            $dateToDeactivate = null;
        }

        return $dateToDeactivate->format('Y-m-d');
    }

    public function creatStudentIn360(Student $student): ?Learning360Student
    {
        $name = $student->getFirstName();
        $lastName = $student->getHpLastName();
        $email = $student->getProfessionalEmail();

        $payload = [
            'mail' => $email,
            'firstName' => $name,
            'lastName' => $lastName,
            "password" => "You-beautiless-dinner-plate-of-peccant-garter-snake-hormone",//TODO
            //TODO ID IGOR
            "custom" => $student->getIgorUid(), //TODO

        ];

        $id360l = $this->postUser($payload);
        if ($id360l != null) {
            $listCustomFields = [];
            $listCustomFields = $this->setStudentCustomField($student);
            $resCustom = $this->putCustomField($id360l, $listCustomFields);

            //push in DB
            $student360 = new Learning360Student();
            $student360->setLearning360Uid($id360l);
            $student360->setToSync(0);
            $student360->setStudent($student);
            $this->em->persist($student360);


            return ($student360);
        } else {
            return null;
        }
    }


    public function updateStudentIn360($student): ?Learning360Student
    {
        $name = $student->getFirstName();
        $lastName = $student->getHpLastName();
        $email = $student->getProfessionalEmail();
        $id360l = $student->getLearning360Object()->getLearning360Uid();

        $payload = [

            'mail' => $email,
            'firstName' => $name,
            'lastName' => $lastName,
            "password" => "You-beautiless-dinner-plate-of-peccant-garter-snake-hormone",
            'custom' => $student->getIgorUid(),//TODO
            //TODO ID IGOR

        ];

        $this->putUser($id360l, $payload);

        $listCustomFields = [];
        $listCustomFields = $this->setStudentCustomField($student);
        $resCustom = $this->putCustomField($id360l, $listCustomFields);

        if ($id360l !== null & $resCustom !== null) {
            $student->getLearning360Object()->setToSync(0);
            $this->em->persist($student);
        }


        return $student->getLearning360Object();
    }

    public function desactivateStudentIn360($student, $date)
    {
        $payload = [
            'toDeactivateAt' => $date,
        ];
        $id360l = $student->getLearning360Object()->getLearning360Uid();
        $this->putUser($id360l, $payload);
        $student->getLearning360Object()->setToSync(0);
        $this->em->persist($student);

        return $student->getLearning360Object();
    }

    public function desactivateUser($user, $date)
    {
        $payload = [
            'toDeactivateAt' => $date,
        ];
        $id360l = $user->getLearning360Object()->getLearning360Uid();
        $this->putUser($id360l, $payload);
        $user->getLearning360Object()->setToSync(0);
        $this->em->persist($user);


        return $user->getLearning360Object();
    }

    //// Teacher Function ////////////


    public function getTeacherCustomField($teacher): array
    {
        $brands = [];
        $listValueCustomFields = [];
        $listCustomFields = [];
        $brands = $teacher->getBrands();
        $brands = array_unique($brands);
        if (count($brands) != 0) {
            $brand = $brands[0];
        } else {
            $brand = null;
        }


        $listValueCustomFields['Civility'] = $teacher->getCivility();
        $listValueCustomFields['Debut_Contract'] = 'TODO';
        $listValueCustomFields['Fin_Contract'] = 'TODO';
        $listValueCustomFields['Function'] = 'Formateur'; // TODO a clarifier
        $listValueCustomFields['Marque'] = $brand;

        foreach ($listValueCustomFields as $customField => $value) {
            if ($value != null) {
                $listCustomFields = $this->addCustomField(
                    $listCustomFields,
                    $this->customsFields[$customField],
                    $value
                );
            }
        }

        return $listCustomFields;
    }

    public function createGroupTeacher($teacher): ?Learning360GroupTeacher
    {
        /** @var Teacher $teacher */

        $payload = [
            'name' => $teacher->getFirstName(),
            'public' => 'false',
            'parent' => $this->rootTeacher,

        ];

        $idGroupTeacher = $this->postGroup($payload);
        if (!empty($idGroupTeacher)) {
            $groupTeacher = new Learning360GroupTeacher();
            $groupTeacher->setTeacher($teacher);
            $groupTeacher->setToSync(0);
            $groupTeacher->setLearning360Uid($idGroupTeacher);

            $this->em->persist($groupTeacher);


            $payload = ['role' => 'author'];
            $userEmail = $teacher->getHpEmailAddress();

            $this->putUserInGroup($idGroupTeacher, $userEmail, $payload);

            return ($groupTeacher);
        } else {
            return null;
        }
    }


    public function createTeacherIn360(mixed $teacher): ?Learning360Teacher
    {
        /** @var Teacher $teacher */
        $name = $teacher->getHpFirstName();
        $lastName = $teacher->getHpLastName();
        $email = $teacher->getHpEmailAddress();


        $payload = [

            'mail' => $email,
            'firstName' => $name,
            'lastName' => $lastName,
            "password" => "You-beautiless-dinner-plate-of-peccant-garter-snake-hormone",//TODO
            "custom" => $teacher->getIgorUid(),
            //TODO ID IGOR

        ];

        $id360l = $this->postUser($payload);
        if (!empty($id360l)) {
            $listCustomFields = [];
            $listCustomFields = $this->getTeacherCustomField($teacher);
            $resCustom = $this->putCustomField($id360l, $listCustomFields);


            //push in DB
            $teacher360 = new Learning360Teacher();
            $teacher360->setLearning360Uid($id360l);
            //$teacher360->setToSync(0);
            $teacher360->setTeacher($teacher);
            $this->em->persist($teacher360);

            return ($teacher360);
        } else {
            return null;
        }
    }


    public function createTeacherAndGroup($teacher)
    {
        //create teacher
        $teacher360 = $this->createTeacherIn360($teacher);
        if ($teacher360 != null) {
            // create teacher group
            $learning36GroupTeacher = $this->createGroupTeacher($teacher);
            $idGroup = $learning36GroupTeacher->getLearning360Uid();

            $teacher360->setToSync(0);

            return $teacher360;
        }
    }

    public function updateTeacherIn360(mixed $teacher)
    {
        $name = $teacher->getFirstName();
        $lastName = $teacher->getHpLastName();
        $email = $teacher->getProfessionalEmail();
        $id360l = $teacher->getLearning360Object()->getLearning360Uid();

        $payload = [

            'mail' => $email,
            'firstName' => $name,
            'lastName' => $lastName,
            'custom' => $teacher->getIgorUid(),
            //TODO ID IGOR

        ];

        $idTeacher = $this->putUser($id360l, $payload);


        $listCustomFields = $this->getTeacherCustomField($teacher);
        $resCustom = $this->putCustomField($id360l, $listCustomFields);


        $learning36GroupTeacher = $this->createGroupTeacher($teacher);

        // $idgroup = $learning36GroupTeacher->getLearning360Uid();

        if ($idTeacher !== null & $resCustom !== null && $learning36GroupTeacher !== null) {
            $teacher->getLearning360Object()->setToSync(0);
            $this->em->persist($teacher);
        }

        return $teacher->getLearning360Object();
    }

    public function desactivateTeacherIn360(mixed $teacher, string $date): ?Learning360Teacher
    {
        $payload = [
            'toDeactivateAt' => $date,
        ];
        $id360l = $teacher->getLearning360Object()->getLearning360Uid();
        $this->putUser($id360l, $payload);
        $teacher->getLearning360Object()->setToSync(0);
        $this->em->persist($teacher);

        return $teacher->getLearning360Object();
    }


    //function advenced for Group

    private function getIdParentBrand()
    {
        return $this->root;
    }

    private function getIdParentSchool($school)
    {
        return $school->getBrand()->getLearning360Object()->getLearning360Uid();
    }

    private function getIdParentTrainingPeriod($trainingPeriod)
    {
        return 'TODO';
    }

    private function getIdParentPromotion($promotion)
    {
        return $promotion->getActionProduction()->getTrainingPeriod()->getLearning360Object()->getLearning360Uid();
    }

    public function setPayloadBrand($brand, $idParent): array
    {
        $payload = [
            'name' => $brand->getIgorLongName(),
            'public' => 'false',
            'parent' => $idParent,
        ];

        return $payload;
    }


    public function setPayloadSchool($school, $idParent): array
    {
        $payload = [
            'name' => $school->getBrand()->getIgorLongName() . $school->getRegion()->getCampus(),
            'public' => 'false',
            'parent' => $idParent,
        ];

        return $payload;
    }

    public function setPayloadTrainingPeriod($trainingPeriod, $idParent): array
    {
        $payload = [
            'name' => $trainingPeriod->getName(),
            'public' => 'false',
            'parent' => $idParent,
        ];

        return $payload;
    }

    public function setPayloadPromotion($promotion, $idParent): array
    {
        $payload = [
            'name' => $promotion->getIgorName(),
            'public' => 'false',
            'parent' => $idParent,
        ];

        return $payload;
    }

    private function setBrandInMw($brand, mixed $id360l)
    {
        $brand360 = new Learning360Brand();
        $brand360->setLearning360Uid($id360l);
        $brand360->setBrand($brand);
        $brand360->setToSync(1);
        $this->em->persist($brand360);

        return $brand360;
    }

    private function setSchoolInMw($school, mixed $id360l)
    {
        $school360 = new Learning360School();
        $school360->setLearning360Uid($id360l);
        $school360->setSchool($school);
        $school360->setToSync(1);
        $this->em->persist($school360);

        return $school360;
    }

    private function setTrainingPeriodInMw($trainingPeriod, mixed $id360l)
    {
        $trainingPeriod360 = new Learning360TrainingPeriod();
        $trainingPeriod360->setLearning360Uid($id360l);
        $trainingPeriod360->setTrainingPeriod($trainingPeriod);
        $trainingPeriod360->setToSync(1);
        $this->em->persist($trainingPeriod360);

        return $trainingPeriod360;
    }

    private function setPromotionInMw($promotion, mixed $id360l)
    {
        $promotion360 = new Learning360Promotion();
        $promotion360->setLearning360Uid($id360l);
        $promotion360->setPromotion($promotion);
        $promotion360->setToSync(1);
        $this->em->persist($promotion360);

        return $promotion360;
    }

    /**
     * @throws TransportExceptionInterface
     */
    public function creatGroupIn360($group): ?bool
    {
        //distinguer quel type de group
        $typeGroup = get_class($group);
        if ($typeGroup == Brand::class) {
            /** @var Brand $group */
            $idParent = $this->getIdParentBrand();
            $payload = $this->setPayloadBrand($group, $idParent);

            $id360l = $this->postGroup($payload);
            if ($id360l != null) {
                $group360 = $this->setBrandInMw($group, $id360l);

                return true;
            } else {
                return false;
            }
        } elseif ($typeGroup == School::class) {
            /** @var School $group */
            $idParentSchool = $this->getIdParentSchool($group);
            $payloadSchool = $this->setPayloadSchool($group, $idParentSchool);
            $id360l = $this->postGroup($payloadSchool);

            //$idParentSchoolTeacher

            if ($id360l != null) {
                $group360 = $this->setSchoolInMw($group, $id360l);

                return true;
            } else {
                return false;
            }
        } elseif ($typeGroup == TrainingPeriod::class) {
            /** @var TrainingPeriod $group */
            $idParent = $this->getIdParentTrainingPeriod($group);
            $payload = $this->setPayloadTrainingPeriod($group, $idParent);

            $id360l = $this->postGroup($payload);
            if ($id360l != null) {
                $group360 = $this->setTrainingPeriodInMw($group, $id360l);

                return true;
            } else {
                return false;
            }
        } elseif ($typeGroup == Promotion::class) {
            /** @var Promotion $group */
            $idParent = $this->getIdParentPromotion($group);
            $payload = $this->setPayloadPromotion($group, $idParent);

            $id360l = $this->postGroup($payload);
            if ($id360l != null) {
                $group360 = $this->setPromotionInMw($group, $id360l);

                return true;
            } else {
                return false;
            }
        } else {
            return false;
        }
        // remplir le payload en lonction du group
    }

    /**
     * @throws TransportExceptionInterface
     */
    public function updateGroupIn360($group): ?bool
    {
        //distinguer quel type de group
        $typeGroup = get_class($group);
        $idGroup360 = $group->getLearning360Object()->getLearning360Uid();
        // remplir le payload en lonction du group

        if ($typeGroup == Brand::class) {
            $idParent = $this->getIdParentBrand($group);
            $payload = $this->setPayloadBrand($group, $idParent);
        } elseif ($typeGroup == School::class) {
            /** @var School $group */
            $idParent = $this->getIdParentSchool($group);
            $payload = $this->setPayloadSchool($group, $idParent);
        } elseif ($typeGroup == TrainingPeriod::class) {
            /** @var TrainingPeriod $group */
            $idParent = $this->getIdParentTrainingPeriod($group);
            $payload = $this->setPayloadTrainingPeriod($group, $idParent);
        } elseif ($typeGroup == Promotion::class) {
            /** @var Promotion $group */
            $idParent = $this->getIdParentPromotion($group);
            $payload = $this->setPayloadPromotion($group, $idParent);
        } else {
            return false;
        }

        $resPut = $this->putGroup($idGroup360, $payload);
        if ($resPut != null) {
            $group->getLearning360Object()->setToSync(1);
            $this->em->persist($group);


            return true;
        } else {
            return false;
        }
    }

    public function syncBrand(): void
    {
        $turn = 0;
        $numberPersist = 0;
        $brands = $this->em->getRepository(Brand::class)->findAll();
        foreach ($brands as $brand) {
            $turn++;

            $status = $this->getStatus($brand);// marche pas isInIgor n'existe pas sur brand

            switch ($status) {
                case 'creation':
                    $teacher = $this->creatGroupIn360($brand);
                    $numberPersist++;
                    break;
                case 'update':
                    $student360 = $this->updateGroupIn360($brand);
                    $numberPersist++;
                    break;

                case 'upToDate':
                    $brand->getLearning360Object()->setToSync(1);

                    break;
            }
            if ($numberPersist >= 200) {
                $this->em->flush();
                $numberPersist = 0;
            }
            {
            if ($turn == 1) {
                break;
            }
            }
        }
    }

    public function syncSchool(): void
    {
        $turn = 0;
        $numberPersist = 0;
        $schools = $this->em->getRepository(School::class)->findAll();
        foreach ($schools as $school) {
            $turn++;

            $status = $this->getStatus($school);// marche pas isInIgor n'existe pas sur brand

            switch ($status) {
                case 'creation':
                    $teacher = $this->creatGroupIn360($school);
                    $numberPersist++;
                    break;
                case 'update':
                    $student360 = $this->updateGroupIn360($school);
                    $numberPersist++;
                    break;
                case 'deactivate': //TODO poser la question
                    break;
                case 'upToDate':
                    $school->getLearning360Object()->setToSync(1);

                    break;
            }
            if ($numberPersist >= 200) {
                $this->em->flush();
                $numberPersist = 0;
            }
            {
            if ($turn == 1) {
                break;
            }
            }
        }
    }

    public function syncTrainingPeriod(): void
    {
        $turn = 0;
        $numberPersist = 0;
        $trainingPeriods = $this->em->getRepository(TrainingPeriod::class)->findAll();

        foreach ($trainingPeriods as $trainingPeriod) {
            $turn++;

            $status = $this->getStatus($trainingPeriod);// marche pas isInIgor n'existe pas sur brand

            switch ($status) {
                case 'creation':
                    $teacher = $this->creatGroupIn360($trainingPeriod);
                    $numberPersist++;
                    break;
                case 'update':
                    $student360 = $this->updateGroupIn360($trainingPeriod);
                    $numberPersist++;
                    break;
                case 'deactivate': //TODO poser la question
                    break;
                case 'upToDate':
                    $trainingPeriod->getLearning360Object()->setToSync(1);

                    break;
            }
            if ($numberPersist >= 200) {
                $this->em->flush();
                $numberPersist = 0;
            }
            {
            if ($turn == 1) {
                break;
            }
            }
        }
    }

    public function syncPromotion(): void
    {
        $turn = 0;
        $numberPersist = 0;
        $promotions = $this->em->getRepository(Promotion::class)->findAll();
        foreach ($promotions as $promotion) {
            $turn++;

            $status = $this->getStatus($promotion);// marche pas isInIgor n'existe pas sur brand

            switch ($status) {
                case 'creation':
                    $teacher = $this->creatGroupIn360($promotion);
                    $numberPersist++;
                    break;
                case 'update':
                    $student360 = $this->updateGroupIn360($promotion);
                    $numberPersist++;
                    break;
                case 'deactivate': //TODO poser la question
                    break;
                case 'upToDate':
                    $promotion->getLearning360Object()->setToSync(1);

                    break;
            }
            if ($numberPersist >= 200) {
                $this->em->flush();
                $numberPersist = 0;
            }
            {
            if ($turn == 1) {
                break;
            }
            }
        }
    }

    public function level2BrandImport($groups)
    {
        $allId360Parent [] = $this->root;

        $countPersist = 0;
        $progressBar = new ProgressBar(new ConsoleOutput(), count($groups));
        foreach ($groups as $group) {
            $progressBar->advance();
            if (in_array($group['parent'], $allId360Parent)) {
                $brand = $this->brandRepository->findOneBy(['igorUid' => $group['custom']]);

                /** @var Learning360Brand $learning360Object */
                $learning360Object = $this->em->getRepository(Learning360Brand::class)
                    ->findOneBy(['learning360Uid' => $group['_id']]);

                if ($learning360Object) {
                    if ($brand !== $learning360Object->getBrand()) {
                        $learning360Object->setBrand($brand);
                        $this->em->persist($learning360Object);
                        $countPersist++;
                    }
                } else {
                    $learning360Object = new Learning360Brand();
                    $learning360Object->setLearning360Uid($group['_id']);
                    $learning360Object->setBrand($brand);
                    $learning360Object->setToSync(0);
                    $learning360Object->setToSyncRight(0);
                    $this->em->persist($learning360Object);
                    $countPersist++;
                }

                if ($countPersist && $countPersist % 200 === 0) {
                    $this->em->flush();
                }
            }
        }
        $progressBar->finish();
        $this->io->writeln('');

        $this->em->flush();
    }

    public function level3SchoolImport($groups)
    {
        $allId360Parent = $this->learning360ObjectRepository->allId360('Brand');
        $allId360Parent = array_filter($allId360Parent, fn($id) => $id !== $this->rootTeacher);

        $countPersist = 0;
        $progressBar = new ProgressBar(new ConsoleOutput(), count($groups));
        foreach ($groups as $group) {
            $progressBar->advance();
            if (in_array($group['parent'], $allId360Parent)) {
                $school = $this->schoolRepository->findOneBy(['igorUid' => $group['custom']]);

                /** @var Learning360School $learning360Object */
                $learning360Object = $this->em->getRepository(Learning360School::class)
                    ->findOneBy(['learning360Uid' => $group['_id']]);
                if ($learning360Object) {
                    if ($school !== $learning360Object->getSchool()) {
                        $learning360Object->setSchool($school);
                        $this->em->persist($learning360Object);
                        $countPersist++;
                    }
                } else {
                    $learning360Object = new Learning360School();
                    $learning360Object->setLearning360Uid($group['_id']);
                    $learning360Object->setSchool($school);
                    $learning360Object->setToSync(0);
                    $learning360Object->setToSyncRight(0);
                    $this->em->persist($learning360Object);
                    $countPersist++;
                }
            }
            if ($countPersist && $countPersist % 200 === 0) {
                $this->em->flush();
            }
        }
        $progressBar->finish();
        $this->io->writeln('');

        $this->em->flush();
    }

    public function level3TeacherGroupImport($groups)
    {
        $groups = array_filter($groups, function ($group) {
            return str_starts_with($group['custom'], '999_IntersCetD-');
        });

        $countPersist = 0;
        $progressBar = new ProgressBar(new ConsoleOutput(), count($groups));
        foreach ($groups as $k => $group) {
            $progressBar->advance();
            if ($group['parent'] == $this->rootTeacher) {
                $group = $this->getGroup($group['_id']);
                $group = json_decode($group, true);
                $teacher = null;

                $igor360Uid = str_replace('999_IntersCetD-', '', $group['custom']);
                $teacher = $this->teacherRepository->findOneBy(['igor360Uid' => $igor360Uid]);

                /** @var Learning360GroupTeacher $learning360Object */
                $learning360Object = $this->em->getRepository(Learning360GroupTeacher::class)
                    ->findOneBy(['learning360Uid' => $group['_id']]);
                if ($learning360Object) {
                    if ($teacher !== $learning360Object->getTeacher()) {
                        $learning360Object->setTeacher($teacher);
                        $this->em->persist($learning360Object);
                        $countPersist++;
                    }
                } else {
                    $learning360Object = new Learning360GroupTeacher();
                    $learning360Object->setTeacher($teacher);
                    $learning360Object->setToSync(0);
                    $learning360Object->setLearning360Uid($group['_id']);
                    $this->em->persist($learning360Object);
                    $countPersist++;
                }
            }

            if ($k > 0 && $k % 200 === 0) {
                sleep(1);
            }
            if ($countPersist && $countPersist % 200 === 0) {
                $this->em->flush();
            }
        }
        $progressBar->finish();
        $this->io->writeln('');

        $this->em->flush();
    }


    public function level4STrainingPeriodImport($groups)
    {
        $allId360Parent = $this->learning360ObjectRepository->allId360('School');

        $groups = array_filter($groups, function ($group) {
            return str_starts_with($group['custom'], 'PF_');
        });

        $countPersist = 0;
        $progressBar = new ProgressBar(new ConsoleOutput(), count($groups));
        foreach ($groups as $group) {
            $progressBar->advance();
            if (in_array($group['parent'], $allId360Parent)) {
                $custom = str_replace("PF_", "", $group['custom']);
                $trainingPeriod = $this->trainingPeriodRepository->findOneBy(['igorUid' => $custom]);

                /** @var Learning360TrainingPeriod $learning360Object */
                $learning360Object = $this->em->getRepository(Learning360TrainingPeriod::class)
                    ->findOneBy(['learning360Uid' => $group['_id']]);
                if ($learning360Object) {
                    if ($trainingPeriod !== $learning360Object->getTrainingPeriod()) {
                        $learning360Object->setTrainingPeriod($trainingPeriod);
                        $this->em->persist($learning360Object);
                        $countPersist++;
                    }
                } else {
                    $learning360Object = new Learning360TrainingPeriod();
                    $learning360Object->setLearning360Uid($group['_id']);
                    $learning360Object->setTrainingPeriod($trainingPeriod);
                    $learning360Object->setToSync(0);
                    $learning360Object->setToSyncRight(0);
                    $this->em->persist($learning360Object);
                    $countPersist++;
                }

                if ($countPersist && $countPersist % 200 === 0) {
                    $this->em->flush();
                }
            }
        }
        $progressBar->finish();
        $this->io->writeln('');

        $this->em->flush();
    }

    public function level4TeacherGroupImport($groups)
    {
        $allId360Parent = $this->learning360ObjectRepository->allId360('School');

        $groups = array_filter($groups, function ($group) {
            return str_starts_with($group['custom'], '999_IntersMarqueCampus-');
        });

        $countPersist = 0;
        $progressBar = new ProgressBar(new ConsoleOutput(), count($groups));
        foreach ($groups as $group) {
            $progressBar->advance();
            if (in_array($group['parent'], $allId360Parent)) {
                $custom = str_replace("999_IntersMarqueCampus-", "", $group['custom']);
                $school = $this->schoolRepository->findOneBy(['igorUid' => $custom]);

                /** @var learning360SchoolTeacher $learning360Object */
                $learning360Object = $this->em->getRepository(learning360SchoolTeacher::class)
                    ->findOneBy(['learning360Uid' => $group['_id']]);
                if ($learning360Object) {
                    if ($school !== $learning360Object->getSchool()) {
                        $learning360Object->setSchool($school);
                        $this->em->persist($learning360Object);
                        $countPersist++;
                    }
                } else {
                    $learning360Object = new learning360SchoolTeacher();
                    $learning360Object->setLearning360Uid($group['_id']);
                    $learning360Object->setSchool($school);
                    $learning360Object->setToSync(0);
                    $learning360Object->setToSyncRight(0);
                    $this->em->persist($learning360Object);
                    $countPersist++;
                }
                if ($countPersist && $countPersist % 200 === 0) {
                    $this->em->flush();
                }
            }
        }
        $progressBar->finish();
        $this->io->writeln('');

        $this->em->flush();
    }


    public function level5ClassGroupImport($groups)
    {
        $allId360Parent = $this->learning360ObjectRepository->allId360('TrainingPeriod');

        $groups = array_filter($groups, function ($group) {
            return str_starts_with($group['custom'], 'GRP_');
        });

        $countPersist = 0;
        $progressBar = new ProgressBar(new ConsoleOutput(), count($groups));
        foreach ($groups as $group) {
            $progressBar->advance();
            if (in_array($group['parent'], $allId360Parent)) {
                $custom = str_replace("GRP_", "", $group['custom']);
                $classGroup = $this->em->getRepository(ClassGroup::class)->findOneBy(['igorUid' => $custom]);

                if ($classGroup && get_class($classGroup) === Td::class) {
                    /** @var learning360Td $learning360Object */
                    $learning360Object = $this->em->getRepository(learning360Td::class)
                        ->findOneBy(['learning360Uid' => $group['_id']]);
                    if ($learning360Object) {
                        if ($classGroup !== $learning360Object->getTd()) {
                            $learning360Object->setTd($classGroup);
                            $this->em->persist($learning360Object);
                            $countPersist++;
                        }
                    } else {
                        $learning360Object = new learning360Td();
                        $learning360Object->setLearning360Uid($group['_id']);
                        $learning360Object->setTd($classGroup);
                        $learning360Object->setToSync(0);
                        $learning360Object->setToSyncRight(0);
                        $this->em->persist($learning360Object);
                        $countPersist++;
                    }
                } elseif ($classGroup && get_class($classGroup) === Promotion::class) {
                    /** @var learning360Promotion $learning360Object */
                    $learning360Object = $this->em->getRepository(learning360Promotion::class)
                        ->findOneBy(['learning360Uid' => $group['_id']]);
                    if ($learning360Object) {
                        if ($classGroup !== $learning360Object->getPromotion()) {
                            $learning360Object->setPromotion($classGroup);
                            $this->em->persist($learning360Object);
                            $countPersist++;
                        }
                    } else {
                        $learning360Object = new learning360Promotion();
                        $learning360Object->setLearning360Uid($group['_id']);
                        $learning360Object->setPromotion($classGroup);
                        $learning360Object->setToSync(0);
                        $learning360Object->setToSyncRight(0);
                        $this->em->persist($learning360Object);
                        $countPersist++;
                    }
                }
                if ($countPersist && $countPersist % 200 === 0) {
                    $this->em->flush();
                }
            }
        }
        $progressBar->finish();
        $this->io->writeln('');

        $this->em->flush();
    }


    public function getCurrentGroups($id360Person): array
    {
        $listIdGroups = [];
        $res = $this->getUser($id360Person);

        if (isset($res['groups'])) {
            $listGroups = $res['groups']; //= json_decode($res);

            foreach ($listGroups as $group) {
                if (isset($group['_id'])) {
                    $listIdGroups [] = $group['_id'];
                }
            }

            return $listIdGroups;
        } else {
            return [];
        }
    }

    public function getStudentGoalGroups($student)
    {
        $listIdClasses = $this->registrationRepository->findValidRegistrationForStudent($student->getId());

        $goalGroup = $this->getLisGoalClean($listIdClasses);
        // $goalGroup [] = '64e6fd6134c90b883a756874';//epsi bordeux
        // $goalGroup [] = '64e6fd635f8808718dc0f36a';//wis bordeux

        return $goalGroup;
    }

    public function getLisGoalClean(array $tableIdGroup): array
    {
        $goalGroupClean = [];
        foreach ($tableIdGroup as $line) {
            foreach ($line as $item) {
                if (!in_array($item, $goalGroupClean)) {
                    $goalGroupClean[] = $item;
                }
            }
        }

        return $goalGroupClean;
    }

    public function getTeacherGoalGroups($teacher)
    {
        $goalGroup = [];

        $goalGroup [] = '64e6fd6134c90b883a756874';//epsi bordeux
        $goalGroup [] = '64e6fd635f8808718dc0f36a';//wis bordeux

        return $goalGroup;
    }

    public function toAssign($currentGroup, $goalGroup)
    {
        return array_values(array_diff($goalGroup, $currentGroup));
    }

    public function toUnassign($currentGroup, $goalGroup)
    {
        return array_values(array_diff($currentGroup, $goalGroup));
    }

    public function syncGroup($person, $idPerson360)
    {
        $currentGroup = $this->getCurrentGroups($idPerson360);
        $role = '';
        $getClass = get_class($person);
        if ($getClass == Student::Class) {
            $goalGroup = $this->getStudentGoalGroups($person);
        } elseif ($getClass == Teacher::Class) {
            $goalGroup = $this->getTeacherGoalGroups($person);
        }


        $toAssign = $this->toAssign($currentGroup, $goalGroup);
        $toUnassign = $this->toUnassign($currentGroup, $goalGroup);
        $toUnassign = $this->clearToUnassign($toUnassign);
        if ($goalGroup == null || $goalGroup == []) {
            $toUnassign = array_diff($toUnassign, $_ENV['THREE_SIXTY_LEARNING_STAND_BY_GROUP']);
        }


        foreach ($toAssign as $group) {
            $role = $this->getRole($person, $group);
            $this->addGroup($group, $idPerson360, $role);
        }
        foreach ($toUnassign as $group) {
            $this->removeGroup($group, $idPerson360);//TODO
        }
    }

    public function getRole(object $person, string $idGroup360): string
    {
        $getClass = get_class($person);
        if ($getClass == Student::Class) {
            $role = 'Apprenant';
        } elseif ($getClass == Teacher::Class) {
            $learning360Promotion = $this
                ->em
                ->getRepository(Learning360Promotion::class)
                ->findOneBy(['learning360Uid' => $idGroup360]);
            $learning360Td = $this
                ->em
                ->getRepository(Learning360Td::class)
                ->findOneBy(['learning360Uid' => $idGroup360]);
            $learning360GroupTeacher = $this
                ->em
                ->getRepository(Learning360GroupTeacher::class)
                ->findOneBy(['learning360Uid' => $idGroup360]);
            if (
                $learning360Promotion != null or
                $learning360Td != null
            ) {
                $role = 'Animateur';
            } elseif ($learning360GroupTeacher != null) {
                $role = 'Auteur';
            } else {
                $role = 'Apprenant';
            }
        }

        return $role;
    }

    public function clearToUnassign(array $toUnassign): array
    {
        $toUnassignClean = [];
        foreach ($toUnassign as $item) {
            if ($this->em->getRepository(Learning360Object::class)->findBy(['learning360Uid' => $item]) != null) {
                $toUnassignClean [] = $item;
            }
        }

        return $toUnassignClean;
    }


    public function setToDesactivate(object $user360)
    {
        $dateToDesactivate = null;
        if ($user360->getType() == 'Student') {
            $listIdGroup360 = $this->getCurrentGroups($user360->getLearning360Uid());
            foreach ($listIdGroup360 as $idGroup360) {
                $learning360Promotion = $this
                    ->em
                    ->getRepository(Learning360Promotion::class)
                    ->findBy(['learning360Uid' => $idGroup360]);
                $learning360Td = $this
                    ->em
                    ->getRepository(Learning360Td::class)
                    ->findBy(['learning360Uid' => $idGroup360]);
                if (
                    $learning360Promotion != null or
                    $learning360Td != null
                ) {
                    $newDate = $this->registrationRepository->findDateToDesactivateForStudent($idGroup360);

                    if ($newDate !== null) {
                        if (
                            $dateToDesactivate === null
                            || new \DateTime($newDate) > new \DateTime($dateToDesactivate)
                        ) {
                            $dateToDesactivate = $newDate;
                        }
                    }
                }
            }

            if ($dateToDesactivate !== null) {
                $payload = [
                    'toDeactivateAt' => $dateToDesactivate,
                ];
                $this->putUser($user360->getLearning360Uid(), $payload);
                $user360->setToSync(0);
                $this->em->persist($user360);
            }
        } elseif ($user360->getType() == 'Teacher') {
        }
    }


    public function getUserLinks($email)
    {
        $entity = 'customuserlinks/?mail=' . $email;
        $connectionLinks = '&' . substr($this->connection, 1);
        $url = $this->baseUrl . $entity . $connectionLinks;
        $res = $this->getApi($url);

        return json_decode($res, true);
    }


    public function getCurrentLinks($id360Person): array
    {
        $listTypeLinks = [];
        $res = $this->getUser($id360Person); //recupéré l'eamail'
        if (isset($res['mail'])) {
            $email = $res['mail']; //= json_decode($res);

            $listLinks = $this->getUserLinks($email);

            foreach ($listLinks as $link) {
                if (isset($link['type'])) {
                    $listTypeLinks [] = [
                        'type' => $link['type'],
                        'url' => $link['url'],
                    ];
                }
            }

            return $listTypeLinks;
        } else {
            return [];
        }
    }

    public function getStudentGoalLinks(Student $student): array
    {
        $goalLinks [] = [
            'type' => 'URL_WS_Convention',
            'url' => 'https://youtu.be/pQJuVbyD9Bw?list=PLGH43buwGZigIQBfnE2NoxBI8j847aec4',
        ];
        $goalLinks [] = [
            'type' => 'URL_WS_Certif',
            'url' => 'https://www.youtube.com/watch?v=GqZ5iafGTO4',
        ];


        return $goalLinks;
    }

    public function getTeacherGoalLinks(Teacher $teacher): array
    {
        $goalLinks [] = [
            'type' => 'MAILBOX',
            'url' => 'https://youtu.be/BRTDC9Z5UdE',
        ];
        $goalLinks [] = [
            'type' => 'URL_WS_Absence',
            'url' => 'https://youtu.be/MlW7T0SUH0E',
        ];

        return $goalLinks;
    }

    public function toAssignLinks($currentLinks, $goalLinks): array
    {
        $toAssign = [];
        foreach ($goalLinks as $goalLink) {
            $boolToAssign = true;
            foreach ($currentLinks as $currentLink) {
                if ($goalLink['type'] == $currentLink['type']) {
                    $boolToAssign = false;
                }
            }
            if ($boolToAssign) {
                $toAssign[] = [
                    'type' => $goalLink['type'],
                    'url' => $goalLink['url'],
                ];
            }
        }

        return $toAssign;
    }

    public function toUnassignLinks($currentLinks, $goalLinks): array
    {
        $toUnassign = [];
        foreach ($currentLinks as $currentLink) {
            $boolToUnassign = true;
            foreach ($goalLinks as $goalLink) {
                if ($goalLink['type'] == $currentLink['type']) {
                    $boolToUnassign = false;
                }
            }
            if ($boolToUnassign) {
                $toUnassign[] = [
                    'type' => $currentLink['type'],
                    'url' => $currentLink['url'],
                ];
            }
        }

        return $toUnassign;
    }

    public function toModifedLinks($currentLinks, $goalLinks): array
    {
        $toModified = [];
        foreach ($goalLinks as $goalLink) {
            foreach ($currentLinks as $currentLink) {
                if ($goalLink['type'] == $currentLink['type'] && $goalLink['url'] != $currentLink['url']) {
                    $toModified[] = [
                        'type' => $goalLink['type'],
                        'url' => $goalLink['url'],
                    ];
                }
            }
        }

        return $toModified;
    }

    public function addLink($type, $urlLink, $emailPerson)
    {
        $payload = [
            'mail' => $emailPerson,
            'type' => $type,
            'url' => $urlLink,
        ];
        $entity = 'customuserlinks/';
        $url = $this->constructionUrl($entity);

        return $this->PostApi($url, $payload, 'user');
    }

    public function removeLink($type, $emailPerson)
    {
        $entity = 'customuserlinks/?mail=' . $emailPerson . '&type=' . $type;
        $connectionLinks = '&' . substr($this->connection, 1);
        $url = $this->baseUrl . $entity . $connectionLinks;

        return $this->DeleteApi($url);
    }

    public function modifiedLink($type, $urlLink, $emailPerson)
    {
        $payload = [

            'type' => $type,
            'mail' => $emailPerson,
            'update' => [
                'url' => $urlLink,
            ],
        ];
        $entity = 'customuserlinks';
        $url = $this->constructionUrl($entity);

        return $this->putApi($url, $payload);
    }

    public function syncLinks($person): void
    {
        $currentLinks = $this->getCurrentLinks($person->getLearning360Object()->getLearning360Uid());

        if ($person->getLearning360Object()->getStudent() != null) {
            $goalLinks = $this->getStudentGoalLinks($person);
        } elseif ($person->getLearning360Object()->getTeacher() != null) {
            $goalLinks = $this->getTeacherGoalLinks($person);
        }

        $toAssign = $this->toAssignLinks($currentLinks, $goalLinks);
        $toUnassign = $this->toUnassignLinks($currentLinks, $goalLinks);
        $toModified = $this->toModifedLinks($currentLinks, $goalLinks);


        foreach ($toAssign as $link) { //addLink($type, $urlLink, $emailPerson)
            $this->addLink($link['type'], $link['url'], $person->getProfessionalEmail());
        }
        foreach ($toUnassign as $link) {//removeLink($type, $emailPerson)
            $this->removeLink($link['type'], $person->getProfessionalEmail());//TODO
        }
        foreach ($toModified as $link) {
            $this->modifiedLink($link['type'], $link['url'], $person->getProfessionalEmail());//TODO
        }
    }
}
