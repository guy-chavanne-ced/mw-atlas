<?php

namespace App\Command\Teams\HyperPlanning;

use App\Command\MwCommand;
use App\Enum\TeamsStatusEnum;
use App\Repository\Igor\CourseRepository;
use App\Service\Hyperplanning\Api\HpTeamsApi;
use App\Service\Hyperplanning\Mapper\CourseMapper;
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
use Symfony\Contracts\Translation\TranslatorInterface;

#[AsCommand(
    name: 'teams:meeting:update-in-hp',
    description: 'Send teams link from middleware to hp',
)]
class CreateOrUpdateTeamsLinkCommand extends MwCommand
{
    private const PERSIST_EVERY = 50;

    public function __construct(
        EntityManagerInterface $entityManager,
        private readonly TranslatorInterface $translator,
        private readonly CourseRepository $courseRepository,
        private readonly CourseMapper $courseMapper,
        private readonly HpTeamsApi $hpTeamsApi,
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
        $courseNumber = $this->courseRepository->getCountListCourseWithTeamsLink($startDate, $stopDate);
        $this->io->writeln($this->translator->trans(
            'hp.teams_api.link_to_register',
            [
                '{courseNumber}' => $courseNumber,
                '{startAt}' => $startDate->format('d/m/Y H:i:s'),
                '{stopAt}' => $stopDate->format('d/m/Y H:i:s'),
            ]
        ));

        if (0 === $courseNumber) {
            return Command::SUCCESS;
        }

        $progressBar = new ProgressBar($output, $courseNumber);
        $progressBar->start();
        $output->writeln('');
        $successRegisterNumber = 0;

        do {
            $listCourse = $this->courseRepository->getListCourseWithTeamsLink(
                $startDate,
                $stopDate,
                $offset,
                $limit
            );

            foreach ($listCourse as $course) {
                $progressBar->advance();
                $courseModel = $this->courseMapper->convert($course);
                $response = $this->hpTeamsApi->updateTeamsLink($courseModel);

                if (Response::HTTP_OK !== $response->getStatusCode()) {
                    $output->writeln('');
                    $this->io->writeln($this->translator->trans(
                        'hp.teams_api.bad_request',
                        ['{hpUid}' => $courseModel->getHpUid()]
                    ));
                    $course->setTeamsStatus(TeamsStatusEnum::LINK_SENT_TO_HP_FAILED->value);

                    continue;
                }

                $course
                    ->setTeamsStatus(TeamsStatusEnum::LINK_SENT_TO_HP_SUCCESS->value)
                    ->setTeamsSentDate(new \DateTimeImmutable());
                $successRegisterNumber++;
            }

            $this->entityManager->flush();
            $this->entityManager->clear();
            $output->writeln('');
        } while (\count($listCourse) > 0);

        $progressBar->finish();
        $output->writeln('');
        $this->io->writeln($this->translator->trans(
            'hp.teams_api.total_link_registered',
            [
                '{successRegisterNumber}' => $successRegisterNumber,
                '{courseNumber}' => $courseNumber,
            ]
        ));

        return Command::SUCCESS;
    }
}
