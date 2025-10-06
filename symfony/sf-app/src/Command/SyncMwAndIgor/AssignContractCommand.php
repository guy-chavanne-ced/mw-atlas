<?php

namespace App\Command\SyncMwAndIgor;

use App\Command\SyncMwAndHp\HpSyncCommand;
use App\Entity\Igor\Course;
use App\Service\AssignContractService;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Helper\ProgressBar;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\ConsoleOutput;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Contracts\Service\Attribute\Required;

#[AsCommand(
    name: 'app:IgorToMw:assignContract',
    description: 'Add a short description for your command',
)]
class AssignContractCommand extends HpSyncCommand
{
    #[Required] public AssignContractService $assignContractService;

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        ['objects' => $courses, 'error' => $error]
            = $this->getFromCommandLine(Course::class, $input);

        if (isset($error)) {
            $this->io->error($error);
            return Command::FAILURE;
        }

        !isset($courses)
        && $courses = $this->entityManager->getRepository(Course::class)->getForAssignContract();

        $this->io->writeln(count($courses) . " courses for contract assignation");

        $countPersist = 0;
        $progressBar = new ProgressBar(new ConsoleOutput(), count($courses));
        $progressBar->start();
        foreach ($courses as $course) {
            $progressBar->advance();
            if ($this->assignContractService->check($course)) {
                $this->entityManager->persist($course);
                $countPersist++;

                if ($countPersist % 200 === 0) {
                    $this->entityManager->flush();
                }
            }
        }
        $progressBar->finish();
        $this->entityManager->flush();

        $this->result = json_encode(['compute' => count($courses), 'Assigned' => $countPersist], JSON_PRETTY_PRINT);
        $this->io->writeln("\n" . $this->result);

        return Command::SUCCESS;
    }
}
