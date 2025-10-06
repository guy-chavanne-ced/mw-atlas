<?php

namespace App\Command\ManageMw\Rec;

use App\Command\SyncMwAndHp\HpSyncCommand;
use App\Entity\Hp\HpObject;
use App\Entity\Hp\HpTeacher;
use App\Entity\Teacher;
use App\Service\Hyperplanning\HpTeacherService;
use App\Service\YearService;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Lock\LockFactory;
use Symfony\Contracts\Service\Attribute\Required;

#[AsCommand(
    name: 'app:manageMw:rec:correctTeacherHpUid',
)]
class CorrectTeacherUid extends HpSyncCommand
{
    #[Required] public HpTeacherService $hpService;
    #[Required] public YearService $yearService;

    public function __construct(
        public $hpParameters,
        EntityManagerInterface $entityManager,
        LoggerInterface $logger,
        LockFactory $lockFactory
    ) {
        parent::__construct($entityManager, $logger, $lockFactory);
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $year = $this->getYear($input);
        if (!$year) {
            return Command::FAILURE;
        }

        $this->hpService->init($year, $this->hpParameters);

        ['res' => $hpUids] = $this->hpService->call('TousLesEnseignants')();

        $count = 0;
        $ids = [];
        foreach ($this->entityManager->getRepository(HpObject::class)->getTeachersHpUids($year) as $res) {
            $ids[$res['hp_uid']] = $res['id'];
        }
        foreach ($hpUids as $hpUid) {
            if (!key_exists($hpUid, $ids)) {
                ['res' => $lastName] = $this->hpService->call('NomEnseignant')($hpUid);
                ['res' => $firstName] = $this->hpService->call('PrenomEnseignant')($hpUid);
                ['res' => $igorUid] = $this->hpService->call('CodeEnseignant')($hpUid);
                $this->io->writeln($lastName . ' - ' . $firstName . ' - ' . $igorUid);

                $teacher = new teacher();
                $teacher->setName($lastName);
                $teacher->setFirstName($firstName);
                $teacher->setIgorUid("FAKE_$igorUid");
                $teacher->setInIgor(false);
                $teacher->setToSync(false);
                $teacher->setError(false);
                $teacher->setIgor360Uid('');
                $count++;

                $this->entityManager->persist($teacher);
                $this->entityManager->flush();
                $teacher = $this->entityManager->getRepository(Teacher::class)
                    ->findOneBy(['igorUid' => "FAKE_$igorUid"]);

                $hpObject = new HpTeacher();
                $hpObject->setHpUid($hpUid);
                $hpObject->setYear($year);
                $hpObject->setTeacher($teacher);

                $this->entityManager->persist($hpObject);
                $this->entityManager->flush();
            }
        }
        $this->io->writeln("errors: $count");
        return Command::SUCCESS;
    }
}
