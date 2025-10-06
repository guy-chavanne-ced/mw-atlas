<?php

namespace App\Command\SyncMwAndHp;

use App\Command\MwCommand;
use App\Entity\Igor\Course;
use App\Entity\Year;
use App\Service\Hyperplanning\HpCourseService;
use App\Service\ImportService;
use App\Service\MailerService;
use App\Service\YearService;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\Lock\LockFactory;
use Symfony\Contracts\Service\Attribute\Required;

#[AsCommand(
    name: 'app:HpToMw:course',
    description: 'Add a short description for your command',
    aliases: ['app:HpToMw:Course']
)]
class GetCoursesHpCommand extends MwCommand
{
    #[Required] public HpCourseService $hpCourseService;
    #[Required] public YearService $yearService;
    #[Required] public ImportService $importService;
    #[Required] public MailerService $mailerService;


    public function __construct(
        public $hpParameters,
        EntityManagerInterface $entityManager,
        LoggerInterface $logger,
        LockFactory $lockFactory,
    ) {
        parent::__construct($entityManager, $logger, $lockFactory);
    }

    protected function configure(): void
    {
        $this
            ->addOption('days', null, InputOption::VALUE_OPTIONAL)
            ->addOption('offset', null, InputOption::VALUE_OPTIONAL)
            ->addOption('start', null, InputOption::VALUE_OPTIONAL)
            ->addOption('stop', null, InputOption::VALUE_OPTIONAL)
            ->addOption('week', null, InputOption::VALUE_OPTIONAL)
            ->addOption('end', null, InputOption::VALUE_NONE)
            ->addOption('yearName', null, InputOption::VALUE_REQUIRED, 'yearName');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        $yearName = $input->getOption('yearName');
        if (!($year = $this->entityManager->getRepository(Year::class)->findOneBy(['name' => $yearName]))) {
            $this->io->error("Cannot find year $yearName");
            return Command::FAILURE;
        }

        $this->hpCourseService->init($year, $this->hpParameters);

        $week = $input->getOption('week') ?: null;
        $end = $input->getOption('end');
        $days = $input->getOption('days') ? $input->getOption('days') - 1 : 0;
        $offset = $input->getOption('offset') ?: 0;
        $start = $input->getOption('start') ? new \DateTimeImmutable($input->getOption('start')) : null;
        $stop = $input->getOption('stop') ? new \DateTimeImmutable($input->getOption('stop')) : null;

        if ($end) {
            $start = new \DateTimeImmutable('today');
            $stop = $this->yearService->getLastDay();
        }

        if ($week) {
            $today = new \DateTimeImmutable('today');
            $start = $today
                ->sub(new \DateInterval('P' . $today->format('N') - 1 . 'D'))
                ->setTime(0, 0);
            $stop = $start->add(new \DateInterval('P' . ($week * 7 - 1) . 'D'));
        }

        if (!$start || !$stop) {
            $start = new \DateTimeImmutable('today');
            $start->add(new \DateInterval('P' . $offset . 'D'));

            $stop = clone $start;
            $stop->add(new \DateInterval('P' . $days . 'D'));
        }

        $io->title('-[ Demarrage de la commande pour recuperer les cours HP]-');
        $io->info('de ' . $start->format('d/m/Y') . ' 00:00 à ' . $stop->format('d/m/Y') . ' 23:59');

        $io->title('update coordinators');
        $this->hpCourseService->updateCoordinators();

        $presentsSessions = [];

        $io->title('get Courses Uids');
        $this->hpCourseService->getCoursesUids($start, $stop);

        $io->title('update courseModules');
        $this->hpCourseService->updateCourseModule();

        $io->title('init objects references');
        $this->hpCourseService->initObjectsReferences();

        $io->title('compute children sessions');
        $childrenSessions = $this->hpCourseService->computeChildrenSessions($presentsSessions, $start, $stop);

        $io->title('compute simple sessions');
        $simplesSessions = $this->hpCourseService->computeSimplesSessions($presentsSessions, $start, $stop);

        $io->title('detect deleted sessions');
        $toDeletes = $this->entityManager->getRepository(Course::class)->detectDeletion(
            $presentsSessions,
            $start,
            $stop
        );

        [
            'coursesExist' => $toDeletesKo,
            'coursesDontExist' => $toDeletesOk
        ] = $this->hpCourseService->checkIfCoursesExistOnHp($toDeletes);


        $this->hpCourseService->deleteCourses($toDeletesOk);

        if (!empty($toDeletesKo) || count($toDeletes) > 30) {
            $this->hpCourseService->sendDeletionEmail($toDeletesOk, $toDeletesKo);
        }

        $this->result = json_encode([
            'Children Courses computed: ' . count($this->hpCourseService->childrenCourses),
            'Children Sessions computed: ' . count($childrenSessions),
            'Simples Courses computed: ' . count($this->hpCourseService->simplesCourses),
            'Simples Sessions computed: ' . count($simplesSessions),
            'Creation: ' . $this->hpCourseService->countCreation,
            'Updating: ' . $this->hpCourseService->countUpdate,
            'Deletion: ' . count($toDeletesOk),
            'Deletion blocked: ' . count($toDeletesKo),
            'Nb calls: ' . $this->hpCourseService->countCalls,
        ], JSON_PRETTY_PRINT);

        $io->title('results');
        $io->writeln($this->result);

        return Command::SUCCESS;
    }
}
