<?php

namespace App\Command\dev;

use App\Command\MwCommand;
use App\Entity\Igor\ClassGroup;
use App\Entity\Igor\Classroom;
use App\Entity\Igor\ClassroomCategory;
use App\Entity\Igor\CourseModule;
use App\Entity\LogCommand;
use App\Entity\Student;
use App\Entity\Teacher;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

// php bin/console app:dev:information-command
// php bin/console doctrine:schema:update --force --complete
#[AsCommand(
    name: 'app:dev:information-command',
    description: 'Get informations.',
    hidden: false,
)]
class InformationCommand extends MwCommand
{
    public SymfonyStyle $io;

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $this->io = $io;
        $io->title('-[ Demarrage de la commande ]-');

        $io->writeln($_ENV["APP_ENV"]);
        $io->writeln($_ENV["HP_WSDL"]);
        $io->writeln($_ENV["AZURE_MYSQL_HOST"]);
        $io->writeln($_ENV["IGOR_API_COURS_URL"]);
        $io->writeln($_ENV["AZURE_MYSQL_HOST"]);

        $this->showStat(
            "Teachers to create",
            $this->entityManager->getRepository(Teacher::class)->teachersToCreateInEdtNoLimit()
        );
        $this->showStat(
            "Teachers to sync",
            $this->entityManager->getRepository(Teacher::class)->teachersToUpdateInEdtNoLimit()
        );

        $this->showStat(
            "Students to create",
            $this->entityManager->getRepository(Student::class)->studentsToCreateInEdtNoLimit()
        );
        $this->showStat(
            "Students to sync",
            $this->entityManager->getRepository(Student::class)->studentsToUpdateInEdtNoLimit()
        );

        $this->showStat(
            "Classrooms to create",
            $this->entityManager->getRepository(Classroom::class)->findBy(['inIgor' => true, 'inHp' => false])
        );
        $this->showStat(
            "Classrooms to sync",
            $this->entityManager->getRepository(Classroom::class)->findBy(
                ['inIgor' => true, 'inHp' => true, 'toSync' => true]
            )
        );
        $this->showStat(
            "Classrooms Category to create",
            $this->entityManager->getRepository(ClassroomCategory::class)->classroomCategoriesToCreateInEdt()
        );

        $this->showStat(
            "Groups to create",
            $this->entityManager->getRepository(ClassGroup::class)->findBy(['inIgor' => true, 'inHp' => false])
        );
        $this->showStat(
            "Groups to sync",
            $this->entityManager->getRepository(ClassGroup::class)->findBy(
                ['inIgor' => true, 'inHp' => true, 'toSync' => true]
            )
        );

        $this->showStat(
            "Modules to create",
            $this->entityManager->getRepository(CourseModule::class)->findBy(['inIgor' => true, 'inHp' => false])
        );
        $this->showStat(
            "Modules to sync",
            $this->entityManager->getRepository(CourseModule::class)->findBy(
                ['inIgor' => true, 'inHp' => true, 'toSync' => true]
            )
        );

        $dateActuelle = new \DateTime();
        $dateLimite = $dateActuelle->sub(new \DateInterval('PT15M'));

        // Command to check activity
        $commands = [
            'app:HpToMw:course',
            'app:MwToHp:classroom',
            'app:MwToHp:group',
            'app:MwToHp:moduleTopic',
            'app:MwToHp:teacher',
            'app:MwToHp:student',

        ];

        foreach ($commands as $command) {
            $LogCommand = $this->entityManager->getRepository(LogCommand::class)->findOneBy(['command' => $command]);
            if ($LogCommand && $LogCommand->getStartAt() < $dateLimite) {
                dump($command . ' time over : ' . $LogCommand->getStartAt()->format('d/m/Y H:i:s'));
            }
        }

        return Command::SUCCESS;

        // this method must return an integer number with the "exit status code"
        // of the command. You can also use these constants to make code more readable

        // return this if there was no problem running the command
        // (it's equivalent to returning int(0))
        // return Command::SUCCESS;

        // or return this if some error happened during the execution
        // (it's equivalent to returning int(1))
        // return Command::FAILURE;

        // or return this to indicate incorrect command usage; e.g. invalid options
        // or missing arguments (it's equivalent to returning int(2))
        // return Command::INVALID
    }


    private function showStat($title, $stat)
    {
        $count = count($stat);

        if ($count > 0) {
            $this->io->note($title . ': ' . $count);
        } else {
            $this->io->writeln($title . ': ' . $count);
        }
    }
}
