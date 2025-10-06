<?php

namespace App\Service\Learning360;

use App\Entity\Learning360Student;
use App\Entity\Learning360Teacher;
use App\Repository\StudentRepository;
use App\Repository\TeacherRepository;
use App\Repository\Learning360\Learning360StudentRepository;
use App\Repository\Learning360\Learning360TeacherRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpClient\HttpClient;
use Symfony\Contracts\HttpClient\Exception\ClientExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\RedirectionExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\ServerExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\TransportExceptionInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;
use Symfony\Contracts\HttpClient\ResponseInterface;
use Throwable;

readonly class RecoveryService
{
    public function __construct(
        private ApiLogger $logger,
        private StudentRepository $studentRepository,
        private TeacherRepository $teacherRepository,
        private EntityManagerInterface $entityManager,
        private Learning360StudentRepository $l360StudentRepository,
        private Learning360TeacherRepository $l360TeacherRepository,
    ) {
    }

    /**
     * @return void
     * @throws ClientExceptionInterface
     * @throws RedirectionExceptionInterface
     * @throws ServerExceptionInterface
     * @throws TransportExceptionInterface
     */
    public function objectSetter(): void
    {
        $iteration = 0;
        try {
            $distantUsers = json_decode(
                json: $this->request(endpoint: '/users')->getContent(),
                associative: true
            );
        } catch (Throwable $exception) {
            $this->logger->log(message: $exception->getMessage());
            return;
        }

        $localUsersId = $this->getLocalUsersId();

        $newDistantUsersId = $this->getDistantUsersId(distantUsers: $distantUsers, localUsersId: $localUsersId);

        $distantUsersDetails = $this->fetchUsers(ids: $newDistantUsersId);

        foreach ($distantUsersDetails as $id => $distantUser) {
            $result = $this->distantUserValidator($distantUser);
            if (!$result) {
                continue;
            }

            $igorId = $result['igorId'];
            $function = $result['function'];

            $this->learning360UserBuilder(igorId: $igorId, function: $function, distantUserId: $id);

            $iteration++;
            if ($iteration >= 200) {
                $this->entityManager->flush();
                $iteration = 0;
            }
        }
    }

    /**
     * @return array
     */
    private function getLocalUsersId(): array
    {
        $localUsers = array_merge($this->l360StudentRepository->findAll(), $this->l360TeacherRepository->findAll());
        return array_map(callback: fn($user) => $user->getLearning360Uid(), array: $localUsers);
    }

    /**
     * @param array $distantUsers
     * @param array $localUsersId
     * @return array
     */
    private function getDistantUsersId(array $distantUsers, array $localUsersId): array
    {
        $distantUsersId = array_map(callback: fn($user) => $user['_id'], array: $distantUsers);
        return array_filter(
            array: $distantUsersId,
            callback: fn($distantUserId) => !in_array(needle: $distantUserId, haystack: $localUsersId, strict: true)
        );
    }

    /**
     * @param array $ids
     * @return array
     * @throws ClientExceptionInterface
     * @throws RedirectionExceptionInterface
     * @throws ServerExceptionInterface
     * @throws TransportExceptionInterface
     */
    private function fetchUsers(array $ids): array
    {
        $results = [];
        $rateLimit = 10;

        foreach (array_chunk(array: $ids, length: $rateLimit) as $batchIndex => $batch) {
            $responses = [];
            foreach ($batch as $userId) {
                $responses[$userId] = $this->request(endpoint: "/users/$userId");
            }

            foreach ($this->client()->stream(responses: $responses) as $response => $chunk) {
                $id = array_search($response, $responses, true);
                if ($id === false) {
                    continue;
                }

                if ($chunk->isLast()) {
                    try {
                        $results[$id] = json_decode(json: $response->getContent(), associative: true);
                    } catch (\Throwable $e) {
                        $this->logger->log("Error fetching $id: " . $e->getMessage());
                    }
                }
            }
        }

        return $results;
    }

    /**
     * @param array $distantUser
     * @return array|null
     */
    private function distantUserValidator(array $distantUser): ?array
    {
        $igorId = $distantUser['custom'] ?? null;
        if (null === $igorId) {
            return null;
        }

        $customFields = $distantUser['customFields'] ?? [];

        $function = null;
        foreach ($customFields as $customField) {
            if (isset($customField['name']) && $customField['name'] == 'Fonction') {
                $function = $customField['value'] ?? null;
                break;
            }
        }
        if (null === $function) {
            return null;
        }

        return [
            'igorId' => $igorId,
            'function' => $function,
        ];
    }

    /**
     * @param mixed $igorId
     * @param string $function
     * @param string $distantUserId 360Learning id
     * @return void
     */
    private function learning360UserBuilder(mixed $igorId, string $function, string $distantUserId): void
    {
        if ($function === 'Apprenant') {
            $student = $this->studentRepository->findOneBy(['igor360Uid' => $igorId]);

            $new360LearningStudent = (new Learning360Student())
                ->setLearning360Uid($distantUserId)
                ->setToSync(false)
                ->setToSyncRight(false)
                ->setStudent($student);

            $this->entityManager->persist($new360LearningStudent);
        } elseif ($function === 'Formateur') {
            $teacher = $this->teacherRepository->findOneBy(['igor360Uid' => $igorId]);

            $new360LearningTeacher = (new Learning360Teacher())
                ->setLearning360Uid($distantUserId)
                ->setToSync(false)
                ->setToSyncRight(false)
                ->setTeacher($teacher);

            $this->entityManager->persist($new360LearningTeacher);
        }
    }

    /**
     * @return HttpClientInterface
     */
    private function client(): HttpClientInterface
    {
        return HttpClient::create([
            'headers' => [
                'X-apiKey' => $_ENV['THREE_SIXTY_LEARNING_API_KEY'],
                'X-company-id' => $_ENV['THREE_SIXTY_LEARNING_COMPANY_ID'],
            ],
            'verify_peer' => false,
            'verify_host' => false
        ]);
    }

    /**
     * @param string $endpoint
     * @return ResponseInterface
     * @throws TransportExceptionInterface
     */
    private function request(string $endpoint): ResponseInterface
    {
        $url = sprintf('%s%s', $_ENV['THREE_SIXTY_LEARNING_URL'], $endpoint);
        return $this->client()->request(method: 'GET', url: $url);
    }
}
