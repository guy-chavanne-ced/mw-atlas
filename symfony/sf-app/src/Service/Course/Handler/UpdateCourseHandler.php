<?php

namespace App\Service\Course\Handler;

use App\Entity\Igor\Course;
use App\Repository\ContractLineRepository;
use App\Service\Course\Exception\MultipleContractLineException;
use App\Service\Course\Exception\NoContractLineException;
use Symfony\Contracts\Translation\TranslatorInterface;

class UpdateCourseHandler
{
    public function __construct(
        private readonly ContractLineRepository $contractLineRepository,
        private readonly TranslatorInterface $translator,
    ) {
    }

    public function updateContractLine(Course $course): void
    {
        $contractLines = $this->contractLineRepository->getContractLines($course);

        if (0 === \count($contractLines)) {
            throw new NoContractLineException($this->translator->trans(
                'course_update_handler.no_contract_line_found',
                ['{courseId}' => $course->getId()]
            ));
        }

        if (1 !== \count($contractLines)) {
            $contracLineIds = [];

            foreach ($contractLines as $contractLine) {
                $contracLineIds[] = $contractLine->getId();
            }

            throw new MultipleContractLineException($this->translator->trans(
                'course_update_handler.multiple_contract_line_found',
                [
                    '{courseId}' => $course->getId(),
                    '{contractLineIds}' => \implode(',', $contracLineIds),
                ]
            ));
        }

        $course->setContractLine(\reset($contractLines));
    }
}
