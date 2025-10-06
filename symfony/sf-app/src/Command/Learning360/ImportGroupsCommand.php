<?php

namespace App\Command\Learning360;

use App\Command\MwCommand;
use App\Service\Learning360\Api360LearningService;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Contracts\Service\Attribute\Required;

#[AsCommand(name: 'app:l360:import:groups', description: 'Import groups from 360Learning')]
class ImportGroupsCommand extends MwCommand
{
    #[Required] public Api360LearningService $api360LearningService;

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $this->io->title('-[ 360Learning -> ATLAS: IMPORT GROUPS ]-');

        $groups = $this->api360LearningService->getGroups();

        $this->io->writeln("start level2 brand import");
        $this->api360LearningService->level2BrandImport($groups);
        $this->io->writeln("done");

        $this->io->writeln("start level3 school import");
        $this->api360LearningService->level3SchoolImport($groups);
        $this->io->writeln("done");

        $this->io->writeln("start level3 personalTeacherGroup import");
        $this->api360LearningService->level3TeacherGroupImport($groups);
        $this->io->writeln("done");

        $this->io->writeln("start level4 schoolTeacherGroup import");
        $this->api360LearningService->level4TeacherGroupImport($groups);
        $this->io->writeln("done");

        $this->io->writeln("start level4 trainingPeriod import");
        $this->api360LearningService->level4STrainingPeriodImport($groups);
        $this->io->writeln("done");

        $this->io->writeln("start level5 classGroup import");
        $this->api360LearningService->level5ClassGroupImport($groups);
        $this->io->writeln("done");

        return Command::SUCCESS;
    }
}
