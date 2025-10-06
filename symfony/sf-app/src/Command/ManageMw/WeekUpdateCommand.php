<?php

namespace App\Command\ManageMw;

use App\Command\MwCommand;
use App\Entity\Week;
use App\Entity\Year;
use App\Service\ImportService;
use App\Service\YearService;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Contracts\Service\Attribute\Required;

#[AsCommand(
    name: 'app:manageMw:weekUpdate',
)]
class WeekUpdateCommand extends MwCommand
{
    #[Required] public ImportService $importService;
    #[Required] public YearService $yearService;

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $datas = [];

        $firstHpDay = $this->yearService->getFirstDay();
        if (!$firstHpDay) {
            return Command::FAILURE;
        }

        $startAt = $firstHpDay->sub(new \DateInterval('P3W'));
        $startAt = $startAt
            ->sub(new \DateInterval('P' . $firstHpDay->format('N') - 1 . 'D'))
            ->setTime(0, 0);

        for ($i = 0; $i < 3; $i++) {
            $stopAt = $startAt->add(new \DateInterval('P7D'));

            $number = $startAt->format('W');

            if ($startAt >= $firstHpDay) {
                $hpNumber++;
            }

            $datas[] = [
                'number' => $number,
                'hpNumber' => 0,
                'year' => null,
                'startAt' => $startAt,
                'stopAt' => $stopAt,
            ];

            $startAt = $stopAt;
        }

        $years = $this->entityManager->getRepository(Year::class)->findBy(['isActive' => 1]);
        /** @var Year $year */
        foreach ($years as $year) {
            $hpNumber = 1;
            for ($i = 0; $i < 52; $i++) {
                $stopAt = $startAt->add(new \DateInterval('P7D'));

                $number = $startAt->format('W');

                $datas[] = [
                    'number' => $number,
                    'hpNumber' => $hpNumber,
                    'year' => $year,
                    'startAt' => $startAt,
                    'stopAt' => $stopAt,
                ];

                $startAt = $stopAt;
                $hpNumber++;
            }
        }

        for ($i = 0; $i < 3; $i++) {
            $stopAt = $startAt->add(new \DateInterval('P7D'));

            $number = $startAt->format('W');

            if ($startAt >= $firstHpDay) {
                $hpNumber++;
            }

            $datas[] = [
                'number' => $number,
                'hpNumber' => 0,
                'year' => null,
                'startAt' => $startAt,
                'stopAt' => $stopAt,
            ];

            $startAt = $stopAt;
        }

        $this->importService->import(
            datas: $datas,
            fullClassname: Week::class,
            actions: ImportService::CREATE + ImportService::UPDATE
        );

        $this->importService->printResult();

        return Command::SUCCESS;
    }
}
