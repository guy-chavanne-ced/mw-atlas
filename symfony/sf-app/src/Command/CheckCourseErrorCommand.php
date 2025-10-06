<?php

namespace App\Command;

use App\Entity\CourseError;
use App\Entity\Error;
use App\Entity\Igor\Course;
use App\Service\Igor\TypeConverter\CourseErrorTypeConverter;
use App\Service\ImportService;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Contracts\Service\Attribute\Required;

#[AsCommand(
    name: 'checkCourseError',
    description: 'Add a short description for your command',
)]
class CheckCourseErrorCommand extends MwCommand
{
    #[Required] public ImportService $importService;
    #[Required] public CourseErrorTypeConverter $courseErrorTypeConverter;

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        foreach ($this->entityManager->getRepository(Error::class)->findAll() as $error) {
            $this->io->success('manage error ' . $error->getId());
            $this->io->writeln($error->getLabel());
            $idsBeforeImport = $this->entityManager->getRepository(CourseError::class)->getCourseErrorIds(
                $error->getId()
            );
            $datas = $this->entityManager->getRepository(Course::class)->getCourseByError($error->getId());
            $this->importService->import(
                datas: $datas,
                fullClassname: CourseError::class,
                converter: $this->courseErrorTypeConverter,
            );
            $toDelete = array_diff(
                $idsBeforeImport,
                $this->importService->upToDateIds,
                $this->importService->updatedIds,
            );
            !empty($toDelete) && $this->entityManager->getRepository(CourseError::class)->delete($toDelete);
            $this->importService->countDelete = count($toDelete);
            $this->importService->printResult();
        }

        return Command::SUCCESS;
    }
}
