<?php

namespace App\Command\ManageMw\Rec;

use App\Command\SyncMwAndHp\HpSyncCommand;
use App\Entity\Hp\HpObject;
use App\Entity\Hp\HpPromotion;
use App\Entity\Hp\Promotion;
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
    name: 'app:manageMw:rec:correctPromotionHpUid',
)]
class CorrectPromotionUid extends HpSyncCommand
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

        ['res' => $hpUids] = $this->hpService->call('ToutesLesPromotions')();

        $count = 0;
        $ids = [];
        foreach ($this->entityManager->getRepository(HpObject::class)->getPromotionsHpUids($year) as $res) {
            $ids[$res['hp_uid']] = $res['id'];
        }

        foreach ($hpUids as $hpUid) {
            if (!key_exists($hpUid, $ids)) {
                $count++;

                ['res' => $name] = $this->hpService->call('NomPromotion')($hpUid);
                ['res' => $code] = $this->hpService->call('CodePromotion')($hpUid);
                ['res' => $igorUid] = $this->hpService->call('IdentifiantPromotion')($hpUid);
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

                $promotion = new Promotion();
                $promotion->setIgorUid("FAKE_$igorUid");
                $promotion->setGroupNumber($grpNumber);
                $promotion->setIgorName($name);
                $promotion->setCodeModule('GEN000');
                $promotion->setProgramme('FAKE');
                $promotion->setInIgor(false);
                $promotion->setToSync(false);
                $promotion->setError(false);
                $promotion->setActionProduction($ap);

                $this->entityManager->persist($promotion);
                $this->entityManager->flush();

                $promotion = $this->entityManager->getRepository(Promotion::class)
                    ->findOneBy(['igorUid' => "FAKE_$igorUid"]);

                $hpObject = new HpPromotion();
                $hpObject->setHpUid($hpUid);
                $hpObject->setYear($year);
                $hpObject->setPromotion($promotion);

                $this->entityManager->persist($hpObject);
                $this->entityManager->flush();
            }
        }
        $this->io->writeln("errors: $count");
        return Command::SUCCESS;
    }
}
