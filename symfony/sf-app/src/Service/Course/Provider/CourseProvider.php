<?php

namespace App\Service\Course\Provider;

use App\Enum\ErrorLogDomainEnum;
use App\Logger\Model\ContractLineModel;
use App\Repository\ContractLineRepository;
use App\Service\Course\Model\CourseInfoForUpdateContractLineModel;
use Psr\Log\LoggerInterface;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Contracts\Translation\TranslatorInterface;

class CourseProvider
{
    public function __construct(
        private readonly ContractLineRepository $contractLineRepository,
        #[Autowire(service: 'monolog.logger.db_monolog')]
        private readonly LoggerInterface $dbLogger,
        private readonly TranslatorInterface $translator,
    ) {
    }

    /**
     * @return \Generator<int, CourseInfoForUpdateContractLineModel>
     */
    public function getCourseIdsWithContractLineIds(): \Generator
    {
        $previousCourseId = null;
        $contractLineIds = [];

        foreach ($this->contractLineRepository->getCourseIdsWithContractLineIds() as $courseIdContractLineId) {
            $currentCourseId = (int) $courseIdContractLineId['course_id'];
            $contractLineId = (int) $courseIdContractLineId['contract_line_id'];

            if (null !== $previousCourseId && $currentCourseId !== $previousCourseId) {
                yield from $this->addCourseWithContractLine($previousCourseId, $contractLineIds);

                $contractLineIds = [];
            }

            $previousCourseId = $currentCourseId;
            $contractLineIds[] = $contractLineId;
        }

        if ($currentCourseId !== null) {
            yield from $this->addCourseWithContractLine($previousCourseId, $contractLineIds);
        }
    }

    /**
     * @return \Generator<int, CourseInfoForUpdateContractLineModel>
     */
    private function addCourseWithContractLine(int $courseId, array $contractLineIds): \Generator
    {
        $contractLineCounter = \count($contractLineIds);

        if ($contractLineCounter > 1) {
            yield $courseId => new CourseInfoForUpdateContractLineModel($courseId, null, $contractLineCounter);
            $message = $this->translator->trans(
                'course_update_handler.multiple_contract_line_found',
                [
                    '{courseId}' => $courseId,
                    '{contractLineIds}' => \implode(',', $contractLineIds),
                ]
            );
            $this->dbLogger->info($message, [
                'type' => ErrorLogDomainEnum::CONTRACT_LINE,
                'extra' => new ContractLineModel($courseId),
            ]);
        } else {
            yield $courseId => new CourseInfoForUpdateContractLineModel($courseId, \reset($contractLineIds), null);
        }
    }
}
