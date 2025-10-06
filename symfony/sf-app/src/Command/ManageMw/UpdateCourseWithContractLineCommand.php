<?php

namespace App\Command\ManageMw;

use App\Command\MwCommand;
use App\Entity\ContractLine;
use App\Entity\Igor\Course;
use App\Service\Course\Provider\CourseProvider;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Contracts\Service\Attribute\Required;

#[AsCommand(
    name: 'app:course:update-contract-line',
    description: 'Update course with contract line',
)]
class UpdateCourseWithContractLineCommand extends MwCommand
{
    private const FLUSH_EVERY = 500;

    #[Required] public CourseProvider $courseProvider;

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $this->io->title('Update courses with contract line');
        $courseNumber = 0;

        foreach ($this->courseProvider->getCourseIdsWithContractLineIds() as $courseId => $courseInfo) {
            $courseNumber++;
            $course = $this->entityManager->getReference(Course::class, $courseId);

            if (null !== $courseInfo->getContractlineId()) {
                $course->setContractLine(
                    $this->entityManager->getReference(ContractLine::class, $courseInfo->getContractlineId())
                );
            } else {
                $course->setContractLineCounter($courseInfo->getContractlineCounter());
            }

            if ($courseNumber % self::FLUSH_EVERY === 0) {
                $this->entityManager->flush();
            }
        }

        $this->entityManager->flush();

        return Command::SUCCESS;
    }
}
