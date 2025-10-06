<?php

namespace App\Command\Teams;

use App\Command\MwCommand;
use App\Enum\TeamsStatusEnum;
use App\Repository\Igor\CourseRepository;
use App\Service\Graph\Meeting\Api\CreateMeetingApi;
use App\Service\Graph\Meeting\Mapper\CourseMapper;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Helper\ProgressBar;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Lock\LockFactory;

#[AsCommand(
    name: 'teams:meeting:create',
    description: 'Save teams link & teams meeting id by course',
)]
class CreateMeetingCommand extends MwCommand
{
    private const PERSIST_EVERY = 50;

    public function __construct(
        EntityManagerInterface $entityManager,
        private readonly CreateMeetingApi $createMeetingApi,
        private readonly CourseRepository $courseRepository,
        private readonly CourseMapper $courseMapper,
        LoggerInterface $logger,
        LockFactory $lockFactory,
        private int $teamsMeetingDays,
    ) {
        parent::__construct($entityManager, $logger, $lockFactory);
    }

    protected function configure(): void
    {
        $this->addOption('date', 'd', InputOption::VALUE_OPTIONAL, "Date must be in 'Y-m-d' format");
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $offset = 0;
        $limit = self::PERSIST_EVERY;
        $date = $input->getOption('date');

        if (null === $date) {
            $startDate = new \DateTimeImmutable();
        } else {
            $startDate = \DateTimeImmutable::createFromFormat('Y-m-d', $date);
        }

        if (!$startDate) {
            throw new \InvalidArgumentException("Date must be in 'Y-m-d' format");
        }

        $startDate = $startDate->setTime(0, 0);
        $stopDate = $startDate
            ->modify(\sprintf('+ %d days', $this->teamsMeetingDays + 1))
            ->setTime(0, 0)
        ;
        $courseNumber = $this->courseRepository->getCountListCourseForCreateMeeting($startDate, $stopDate);

        if (0 === $courseNumber) {
            return Command::SUCCESS;
        }

        $output->writeln(\sprintf('%d courses to register', $courseNumber));
        $progressBar = new ProgressBar($output, $courseNumber);
        $progressBar->start();
        $output->writeln('');
        $successRegisterNumber = 0;

        do {
            $listCourse = $this->courseRepository->getListCourseForCreateMeeting(
                $startDate,
                $stopDate,
                $offset,
                $limit
            );

            foreach ($listCourse as $course) {
                $progressBar->advance();
                $courseModel = $this->courseMapper->convert($course);
                $response = $this->createMeetingApi->create($courseModel);

                if (Response::HTTP_CREATED !== $response->getStatusCode()) {
                    $output->writeln(\sprintf('Bad request with course id = %d', $courseModel->getId()));
                    $course->setTeamsStatus(TeamsStatusEnum::LINK_CREATION_FAILED->value);

                    continue;
                }

                $content = \json_decode($response->getContent(), true);
                $course
                    ->setTeamsStatus(TeamsStatusEnum::LINK_CREATION_SUCCESS->value)
                    ->setTeamsMeetingId($content['id'])
                    ->setTeamsLink($content['joinUrl'])
                    ->setTeamsSentDate(null)
                ;
                $successRegisterNumber++;
            }

            $this->entityManager->flush();
            $this->entityManager->clear();
            $output->writeln('');
        } while (\count($listCourse) > 0);

        $progressBar->finish();
        $output->writeln('');
        $output->writeln(\sprintf(
            'Total teams meetings link register = %d/%d',
            $successRegisterNumber,
            $courseNumber
        ));

        return Command::SUCCESS;
    }
}
