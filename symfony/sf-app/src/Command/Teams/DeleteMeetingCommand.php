<?php

namespace App\Command\Teams;

use App\Command\MwCommand;
use App\Enum\TeamsStatusEnum;
use App\Repository\Igor\CourseRepository;
use App\Service\Graph\Meeting\Api\DeleteMeetingApi;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Helper\ProgressBar;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Lock\LockFactory;

#[AsCommand(
    name: 'teams:meeting:delete',
    description: 'Delete teams link & teams meeting id by course',
)]
class DeleteMeetingCommand extends MwCommand
{
    private const PERSIST_EVERY = 50;

    public function __construct(
        EntityManagerInterface $entityManager,
        private readonly DeleteMeetingApi $deleteMeetingApi,
        private readonly CourseRepository $courseRepository,
        LoggerInterface $logger,
        LockFactory $lockFactory,
    ) {
        parent::__construct($entityManager, $logger, $lockFactory);
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $offset = 0;
        $limit = self::PERSIST_EVERY;
        $courseNumber = $this->courseRepository->getCountListCourseForDeleteMeeting();

        if (0 === $courseNumber) {
            return Command::SUCCESS;
        }

        $output->writeln(\sprintf('%d courses to delete', $courseNumber));
        $progressBar = new ProgressBar($output, $courseNumber);
        $progressBar->start();
        $output->writeln('');
        $successDeletedNumber = 0;

        do {
            $listCourse = $this->courseRepository->getListCourseForDeleteMeeting(
                $offset,
                $limit
            );

            foreach ($listCourse as $course) {
                $progressBar->advance();
                $response = $this->deleteMeetingApi->delete($course->getTeamsMeetingId());

                if (Response::HTTP_NO_CONTENT !== $response->getStatusCode()) {
                    $output->writeln(\sprintf('Bad request with course id = %d', $course->getId()));
                    $course->setTeamsStatus(TeamsStatusEnum::LINK_DELETE_FAILED->value);

                    continue;
                }

                $course
                    ->setTeamsLink(null)
                    ->setTeamsMeetingId(null)
                    ->setTeamsSentDate(null)
                    ->setTeamsStatus(TeamsStatusEnum::LINK_DELETE_SUCCESS->value);
                $successDeletedNumber++;
            }

            $this->entityManager->flush();
            $this->entityManager->clear();
            $output->writeln('');
        } while (\count($listCourse) > 0);

        $progressBar->finish();
        $output->writeln('');
        $output->writeln(\sprintf(
            'Total teams meetings link deleted = %d/%d',
            $successDeletedNumber,
            $courseNumber
        ));

        return Command::SUCCESS;
    }
}
