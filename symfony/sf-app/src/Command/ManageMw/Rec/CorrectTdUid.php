<?php

namespace App\Command\ManageMw\Rec;

use App\Command\SyncMwAndHp\HpSyncCommand;
use App\Entity\Hp\HpObject;
use App\Entity\Hp\HpTd;
use App\Entity\Hp\Td;
use App\Entity\ActionProduction;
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
    name: 'app:manageMw:rec:correctTdHpUid',
)]
class CorrectTdUid extends HpSyncCommand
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

        ['res' => $hpUids] = $this->hpService->call('TousLesTDOptions')();

        $count = 0;
        $ids = [];
        foreach ($this->entityManager->getRepository(HpObject::class)->getTdsHpUids($year) as $res) {
            $ids[$res['hp_uid']] = $res['id'];
        }
        foreach ($hpUids as $hpUid) {
            if (!key_exists($hpUid, $ids)) {
                $count++;

                ['res' => $name] = $this->hpService->call('NomTDOption')($hpUid);
                ['res' => $code] = $this->hpService->call('CodeTDOption')($hpUid);
                ['res' => $igorUid] = $this->hpService->call('IdentifiantTDOption')($hpUid);
                [$codeAp, $grpNumber] = explode('/', $code === '' ? '/' : $code);

                $this->io->writeln($name . ' - ' . $codeAp . ' - ' . $grpNumber . ' - ' . $igorUid);

                if (!$code) {
                    continue;
                }

                $ap = $this->entityManager->getRepository(ActionProduction::class)
                    ->findOneBy(['actionProductionCode' => "FAKE_$codeAp"]);
                if (!$ap) {
                    $ap = new ActionProduction();
                    $ap->setIgorUid("FAKE_$igorUid");
                    $ap->setActionProductionCode("FAKE_$codeAp");
                    $ap->setIgorLongName($name);
                    $ap->setIgorShortName(substr($name, 0, 50));
                    $ap->setStartAt(new \DateTimeImmutable('2025-09-01'));
                    $ap->setStopAt(new \DateTimeImmutable('2026-08-30'));
                    $ap->setInIgor(false);
                    $ap->setIsPublic(false);

                    $this->entityManager->persist($ap);
                    $this->entityManager->flush();

                    $ap = $this->entityManager->getRepository(ActionProduction::class)
                        ->findOneBy(['actionProductionCode' => "FAKE_$codeAp"]);
                }

                $td = new Td();
                $td->setIgorUid("FAKE_$igorUid");
                $td->setGroupNumber($grpNumber);
                $td->setIgorName($name);
                $td->setCodeModule('GEN000');
                $td->setProgramme('FAKE');
                $td->setInIgor(false);
                $td->setToSync(false);
                $td->setError(false);
                $td->setActionProduction($ap);

                $this->entityManager->persist($td);
                $this->entityManager->flush();

                $td = $this->entityManager->getRepository(Td::class)
                    ->findOneBy(['igorUid' => "FAKE_$igorUid"]);

                $hpObject = new HpTd();
                $hpObject->setHpUid($hpUid);
                $hpObject->setYear($year);
                $hpObject->setTd($td);

                $this->entityManager->persist($hpObject);
                $this->entityManager->flush();
            }
        }
        $this->io->writeln("errors: $count");
        return Command::SUCCESS;
    }
}
