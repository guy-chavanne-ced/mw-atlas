<?php

namespace App\Command\DataRecovery;

use App\Command\MwCommand;
use App\Entity\ActionProduction;
use App\Entity\Igor\ClassGroup;
use App\Entity\Igor\Classroom;
use App\Entity\Igor\ClassroomCategory;
use App\Entity\Igor\CourseModule;
use App\Entity\Student;
use App\Entity\Teacher;
use App\Service\Hyperplanning\HpSoapService;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Helper\ProgressBar;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\ConsoleOutput;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Contracts\Service\Attribute\Required;

#[AsCommand(
    name: 'ReadHpUids',
    description: 'Add a short description for your command',
)]
class ReadHpUidsCommand extends MwCommand
{
    #[Required] public HpSoapService $hpSoapService;

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);


        $io->title('reco hpUids for teachers');
        ['res' => $uids] = $this->hpSoapService->call('TousLesEnseignants')();
        ['res' => $codes] = $this->hpSoapService->call('CodesTableauDEnseignants')($uids);

        $progressBar = new ProgressBar(new ConsoleOutput(), count($uids));
        $progressBar->start();

        foreach ($codes as $k => $code) {
            $progressBar->advance();
            $obj = $this->entityManager->getRepository(Teacher::class)->findOneBy(['igorUid' => $code]);
            $obj
            && $obj->setHpUid($uids[$k])
            && $obj->setInHp(true)
            && $obj->setToSync(false)
            && $this->entityManager->persist($obj);
        }
        $progressBar->finish();
        $io->writeln('flush');
        $this->entityManager->flush();


        $io->title('reco hpUids for students');
        ['res' => $uids] = $this->hpSoapService->call('TousLesEtudiants')();
        ['res' => $codes] = $this->hpSoapService->call('IdentifiantsTableauDEtudiants')($uids);

        $progressBar = new ProgressBar(new ConsoleOutput(), count($uids));
        $progressBar->start();

        foreach ($codes as $k => $code) {
            $progressBar->advance();
            $obj = $this->entityManager->getRepository(Student::class)->findOneBy(['igorUid' => $code]);
            $obj
            && $obj->setHpUid($uids[$k])
            && $obj->setInHp(true)
            && $obj->setToSync(false)
            && $this->entityManager->persist($obj);
        }
        $progressBar->finish();
        $io->writeln('flush');
        $this->entityManager->flush();


        $io->title('reco hpUids for classrooms');
        ['res' => $uids] = $this->hpSoapService->call('ToutesLesSalles')();
        ['res' => $codes] = $this->hpSoapService->call('CodesTableauDeSalles')($uids);

        $progressBar = new ProgressBar(new ConsoleOutput(), count($uids));
        $progressBar->start();

        foreach ($codes as $k => $code) {
            $progressBar->advance();
            $obj = $this->entityManager->getRepository(Classroom::class)->findOneBy(['igorUid' => $code]);
            $obj = $obj ?: $this
                ->entityManager
                ->getRepository(ClassroomCategory::class)
                ->findOneBy(['igorUid' => $code]);
            $obj
            && $obj->setHpUid($uids[$k])
            && $obj->setInHp(true)
            && $obj->setToSync(false)
            && $this->entityManager->persist($obj);
        }
        $progressBar->finish();
        $io->writeln('flush');
        $this->entityManager->flush();


        $io->title('reco hpUids for courseModule');
        ['res' => $uids] = $this->hpSoapService->call('ToutesLesMatieres')();
        ['res' => $codes] = $this->hpSoapService->call('CodesTableauDeMatieres')($uids);

        $progressBar = new ProgressBar(new ConsoleOutput(), count($uids));
        $progressBar->start();

        foreach ($codes as $k => $code) {
            $progressBar->advance();
            $obj = $this->entityManager->getRepository(CourseModule::class)->findOneBy(['igorCode' => $code]);
            $obj
            && $obj->setHpUid($uids[$k])
            && $obj->setInHp(true)
            && $obj->setToSync(false)
            && $this->entityManager->persist($obj);
        }
        $progressBar->finish();
        $io->writeln('flush');
        $this->entityManager->flush();


        $io->title('reco hpUids for classgroup');
        ['res' => $uids] = $this->hpSoapService->call('ToutesLesPromotions')();
        ['res' => $codes] = $this->hpSoapService->call('CodesTableauDePromotions')($uids);

        $progressBar = new ProgressBar(new ConsoleOutput(), count($uids));
        $progressBar->start();

        foreach ($codes as $k => $code) {
            [$apCode, $groupNumber] = explode('/', $code);
            $progressBar->advance();
            $ap = $this->entityManager->getRepository(ActionProduction::class)
                ->findOneBy(['actionProductionCode' => $apCode]);
            $ap &&
            $obj = $this->entityManager->getRepository(ClassGroup::class)->findOneBy(
                ['actionProduction' => $ap, 'groupNumber' => $groupNumber]
            );
            $obj
            && $obj->setHpUid($uids[$k])
            && $obj->setInHp(true)
            && $obj->setToSync(false)
            && $this->entityManager->persist($obj);
        }
        $progressBar->finish();
        $io->writeln('flush');
        $this->entityManager->flush();

        ['res' => $uids] = $this->hpSoapService->call('TousLesTDOptions')();
        ['res' => $codes] = $this->hpSoapService->call('CodesTableauDeTDOptions')($uids);

        $progressBar = new ProgressBar(new ConsoleOutput(), count($uids));
        $progressBar->start();

        foreach ($codes as $k => $code) {
            [$apCode, $groupNumber] = explode('/', $code);
            $progressBar->advance();
            $ap = $this->entityManager->getRepository(ActionProduction::class)
                ->findOneBy(['actionProductionCode' => $apCode]);
            $ap &&
            $obj = $this->entityManager->getRepository(ClassGroup::class)->findOneBy(
                ['actionProduction' => $ap, 'groupNumber' => $groupNumber]
            );
            $obj
            && $obj->setHpUid($uids[$k])
            && $obj->setInHp(true)
            && $obj->setToSync(false)
            && $this->entityManager->persist($obj);
        }
        $progressBar->finish();
        $io->writeln('flush');
        $this->entityManager->flush();


        return Command::SUCCESS;
    }
}
