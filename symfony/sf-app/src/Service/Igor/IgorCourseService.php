<?php

namespace App\Service\Igor;

use App\Entity\Igor\Course;
use App\Entity\Igor\LogCourseIgorSync;
use App\Entity\Igor\LogIgsApi;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;
use Symfony\Component\HttpClient\HttpClient;
use Symfony\Contracts\HttpClient\ResponseInterface;
use Symfony\Contracts\Service\Attribute\Required;
use Symfony\Component\HttpFoundation\Response;

class IgorCourseService
{
    #[Required] public LoggerInterface $logger;
    #[Required] public EntityManagerInterface $entityManager;
    private array $headers;
    private int $countCreateOk = 0;
    private int $countCreateKo = 0;
    private int $countCreateCannotSend = 0;
    private int $countUpdateOk = 0;
    private int $countUpdateKo = 0;
    private int $countUpdateCannotSend = 0;
    private int $countDeleteOk = 0;
    private int $countDeleteKo = 0;
    private int $countDeleteCannotSend = 0;
    private int $count500 = 0;

    public function __construct(public string $url, public string $token)
    {
        $this->headers = [
            'Authorization' => 'Bearer ' . $this->token,
            'Accept' => 'application/json',
        ];
    }

    public function getDeletePayload(Course $course): array
    {
        $payload = [
            "idCours" => $course->getIgorUid(),
            "matiere" => '',
            "salles" => [],
            "utilisateurModifiant" => 'API-HP',
        ];

        return $payload;
    }

    public function getPayload(Course $course): array
    {
        return [
            "idCours" => $course->getIgorUid(),
            "codeAction" => $course->getClassGroup()?->getActionProduction()?->getActionProductionCode(),
            "codeGroupe" => $course->getClassGroup()?->getGroupNumber(),
            "matiere" => $course->getCourseModule()?->getIgorName(),
            "dateDebut" =>
                $course->getStartAt()->format("Y-m-d") . 'T' . $course->getStartAt()->format("H:i:s") . 'Z',
            "dateFin" =>
                $course->getStopAt()->format("Y-m-d") . 'T' . $course->getStopAt()->format("H:i:s") . 'Z',
            "dureeFacturee" => $course->getIgorDuration(),
            "campus" => $course->getClassGroup()?->getActionProduction()
                ?->getTrainingPeriod()->getRegion()->getCampus()?->getIgorName(),
            "categorieSalle" => $course->checkCampus() ? $course->getIgorClassroomCategory() : null,
            "nbSalles" => $course->checkCampus() ? count($course->getClassrooms()) : 0,
            "salles" => $course->checkCampus() ? $course->getIgorClassrooms() : [],
            "intervenantNom" => $course->getContractLine()?->getContract() ? $course->getTeacher()?->getName() : null,
            "intervenantPrenom" => $course->getContractLine()?->getContract()
                ? $course->getTeacher()?->getFirstName()
                : null,
            "codeContrat" => $course->getContractLine()?->getContract()?->getYpareoUid(),
            "noAvenant" => $course->getContractLine()?->getContract()?->getAmendmentContractNumber(),
            "typeActivite" => $course->getActivityType(),
            "utilisateurModifiant" => 'API-HP',
        ];
    }

    public function canBeSent(Course $course, $action): bool
    {
        $now = new \DateTimeImmutable('now');
        $prevMonday = $now
            ->sub(new \DateInterval('P' . $now->format('N') - 1 . 'D'))
            ->setTime(0, 0);

        $canBeSent = false;
        if ($action === 'CREATION') {
            $canBeSent
                = $course->getStartAt() > $prevMonday
                && !$course->getCourseModule()?->getIsForbidden();
        } elseif ($action === 'UPDATE' || $action === 'UPDATE2') {
            $canBeSent = $course->getStartAt() > new \DateTimeImmutable('today');
        } elseif ($action === 'DELETE') {
            $canBeSent = $course->getStartAt() > $prevMonday;
        }

        return $canBeSent;
    }

    public function create(Course $course): void
    {
        $now = new \DateTimeImmutable('now');
        $nowLess5mns = $now->sub(new \DateInterval('PT5M'));
        if ($course->getHpUpdatedAt() > $nowLess5mns || $course->getHpFatherUpdatedAt() > $nowLess5mns) {
            return;
        }

        $this->execute($course, 'CREATION');
    }

    public function update(Course $course): void
    {
        $this->execute($course, 'UPDATE');
    }

    public function execute(Course $course, $action): void
    {
        if (
            $course->getClassGroup()?->getActionProduction()
                ?->getTrainingPeriod()->getRegion()?->getCampus()?->getIgorName() === 'UPIL'
        ) {
            $log = new LogCourseIgorSync();
            $log->setIsSuccess(true);
            $log->setAction('CANCEL UPIL');

            $course->getLastLogCourseHpSync()->addLogsCourseIgorSync($log);

            $this->entityManager->persist($log);
            $this->entityManager->persist($course);
            return;
        }

        //cannot create or update if not in hp
        if (!$course->getHpUid() and in_array($action, ['CREATION', 'UPDATE', 'UPDATE2'])) {
            $log = new LogCourseIgorSync();
            $log->setIsSuccess(true);
            $log->setAction('CANCEL ZOMBIE');

            $course->getLastLogCourseHpSync()->addLogsCourseIgorSync($log);

            $this->entityManager->persist($log);
            $this->entityManager->persist($course);
            return;
        }

        $payload = match ($action) {
            'CREATION', 'UPDATE', 'UPDATE2', 'DELETE' => $this->getPayload($course),
//            'DELETE' => $this->getDeletePayload($course),
        };

        if ($action == 'UPDATE') {
            $payload['salles'] = [];
            $payload['nbSalles'] = 0;
            $payload['categorieSalle'] = null;
        }

        $method = match ($action) {
            'CREATION' => 'POST',
            'UPDATE', 'UPDATE2' => 'PUT',
            'DELETE' => 'DELETE',
        };

        $counters = match ($action) {
            'CREATION' => [
                'ok' => &$this->countCreateOk,
                'ko' => &$this->countCreateKo,
                'cannotSend' => &$this->countCreateCannotSend,
            ],
            'UPDATE', 'UPDATE2' => [
                'ok' => &$this->countUpdateOk,
                'ko' => &$this->countUpdateKo,
                'cannotSend' => &$this->countUpdateCannotSend,
            ],
            'DELETE' => [
                'ok' => &$this->countDeleteOk,
                'ko' => &$this->countDeleteKo,
                'cannotSend' => &$this->countDeleteCannotSend,
            ],
        };

        $codeOk = match ($action) {
            'CREATION' => Response::HTTP_CREATED,
            'UPDATE', 'UPDATE2', 'DELETE' => Response::HTTP_OK,
        };

        if ($this->canBeSent($course, $action)) {
            $response = $this->send($payload, $method);
            $statusCode = $response->getStatusCode();

            if ($statusCode === Response::HTTP_INTERNAL_SERVER_ERROR) {
                $this->count500++;
                $this->logger->error(
                    'post course (' . $response->getStatusCode() . ')' . $course->getId() . ' '
                    . $response->getContent(false)
                );

                $log = new LogIgsApi();
                $log
                    ->setPayload(json_encode($payload))
                    ->setResponse($response->getContent(false))
                    ->setCode(500)
                    ->setCourse($course);
                $this->entityManager->persist($log);
            } else {
                $log = new LogCourseIgorSync();
                $log->setPayload(json_encode($payload));
                $log->setAction($action);
                $log->setCode($statusCode);

                if ($statusCode === $codeOk) {
                    $counters['ok']++;
                    $this->logger->info(
                        $method . ' course (' . $response->getStatusCode() . ')' . $course->getId() . ' '
                        . $response->getContent()
                    );

                    if ($action === 'CREATION') {
                        $data = json_decode($response->getContent(), true);
                        $course->setIgorUid($data['idCours']);
                    } elseif ($action === 'DELETE') {
                        $course->setIgorUid(null);
                    }

                    $log->setIsSuccess(true);
                    $log->setResponse($response->getContent());

                    $course->getLastLogCourseHpSync()->addLogsCourseIgorSync($log);

                    $this->entityManager->persist($log);
                    $this->entityManager->persist($course);

                    $action === 'UPDATE'
                    && $this->execute($course, 'UPDATE2');
                } else {
                    $counters['ko']++;
                    $this->logger->error(
                        $method . ' course (' . $response->getStatusCode() . ')' . $course->getId() . ' '
                        . $response->getContent(false)
                    );

                    $log->setIsSuccess(false);
                    $log->setResponse($response->getContent(false));

                    $course->getLastLogCourseHpSync()->addLogsCourseIgorSync($log);

                    $this->entityManager->persist($log);
                    $this->entityManager->persist($course);

                    if (count($course->getLastLogCourseHpSync()->getLogsCourseIgorSync()) >= 3) {
                        $log = new LogCourseIgorSync();
                        $log->setIsSuccess(true);
                        $log->setAction('CANCEL');

                        $course->getLastLogCourseHpSync()->addLogsCourseIgorSync($log);

                        $this->entityManager->persist($log);
                        $this->entityManager->persist($course);
                    }
                }
            }
        } else {
            $counters['cannotSend']++;
            $log = new LogCourseIgorSync();
            $log->setPayload(json_encode($payload));
            $log->setAction($action);

            $log->setAction($action . 'CANNOT BE SEND');
            $log->setIsSuccess(true);

            $course->getLastLogCourseHpSync()->addLogsCourseIgorSync($log);

            $this->entityManager->persist($log);
            $this->entityManager->persist($course);
        }
    }

    public function delete(Course $course): void
    {
        if (!$course->getIgorUid()) {
            $log = new LogCourseIgorSync();
            $log->setIsSuccess(true);
            $log->setAction('CANCEL - NOT INTO IGOR');
            $course->getLastLogCourseHpSync()->addLogsCourseIgorSync($log);

            $this->entityManager->persist($log);
            $this->entityManager->persist($course);

            return;
        }

        $this->execute($course, 'DELETE');
    }

    public function send($payload, $method): ResponseInterface
    {
        $client = HttpClient::create();
        return $client->request($method, $this->url, ['headers' => $this->headers, 'json' => $payload]);
    }

    public function getResult(): string
    {
        return json_encode(
            [
            'countCreateOk' => $this->countCreateOk,
            'countCreateKo' => $this->countCreateKo,
            'countCreateCannotSend' => $this->countCreateCannotSend,
            'countUpdateOk' => $this->countUpdateOk,
            'countUpdateKo' => $this->countUpdateKo,
            'countUpdateCannotSend' => $this->countUpdateCannotSend,
            'countDeleteOk' => $this->countDeleteOk,
            'countDeleteKo' => $this->countDeleteKo,
            'countDeleteCannotSend' => $this->countDeleteCannotSend,
            'count500' => $this->count500,
            ],
            JSON_PRETTY_PRINT
        );
    }
}
