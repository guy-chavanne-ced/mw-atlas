<?php

namespace App\Command\dev;

use App\Command\MwCommand;
use App\Enum\ErrorLogDomainEnum;
use App\Logger\Model\ContractLineModel;
use App\Repository\Igor\CourseRepository;
use App\Service\Course\Exception\MultipleContractLineException;
use App\Service\Course\Exception\NoContractLineException;
use App\Service\Course\Handler\UpdateCourseHandler;
use Psr\Log\LoggerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Contracts\Service\Attribute\Required;
use Symfony\Contracts\Translation\TranslatorInterface;

#[AsCommand(
    name: 'app:dev:test:update-course-handler',
    description: 'Test service for update contract lines of course.',
    hidden: false
)]
class TestCourseUpdateHandlerCommand extends MwCommand
{
    private LoggerInterface $dbLogger;

    #[Required] public CourseRepository $courseRepository;
    #[Required] public UpdateCourseHandler $updateCourseHandler;
    #[Required] public TranslatorInterface $translator;

    #[Required]
    public function setDbLogger(
        #[Autowire(service: 'monolog.logger.db_monolog')]
        LoggerInterface $dbLogger
    ): void {
        $this->dbLogger = $dbLogger;
    }

    protected function configure(): void
    {
        $this
            ->addArgument('courseIds', InputArgument::IS_ARRAY, 'course ids');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $courseIds = $input->getArgument('courseIds');

        if (empty($courseIds)) {
            $this->io->error('courseIds argument is empty');
        }

        $this->io->writeln('Update contract line of courses :');

        foreach ($courseIds as $courseId) {
            try {
                $courseId = (int)$courseId;
                $this->updateCourseHandler->updateContractLine($this->courseRepository->find($courseId));
                $this->io->writeln($this->translator->trans(
                    'course_update_handler.updated_course',
                    ['{courseId}' => $courseId]
                ));
            } catch (NoContractLineException $e) {
                $message = $e->getMessage();
                $this->io->writeln($message);
                $this->dbLogger->info($message, [
                    'type' => ErrorLogDomainEnum::CONTRACT_LINE,
                    'extra' => new ContractLineModel($courseId),
                ]);
            } catch (MultipleContractLineException $e) {
                $message = $e->getMessage();
                $this->io->writeln($message);
                $this->dbLogger->info($message, [
                    'type' => ErrorLogDomainEnum::CONTRACT_LINE,
                    'extra' => new ContractLineModel($courseId),
                ]);
            } catch (\Throwable $e) {
                $message = $e->getMessage();
                $this->io->writeln($message);
                $this->dbLogger->info($message, [
                    'type' => ErrorLogDomainEnum::CONTRACT_LINE,
                    'extra' => new ContractLineModel($courseId),
                ]);
            }
        }

        $this->entityManager->flush();

        return Command::SUCCESS;
    }
}
