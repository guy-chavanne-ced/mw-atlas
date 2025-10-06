<?php

namespace App\tests\Unit\Service\Course\Provider;

use App\Repository\ContractLineRepository;
use App\Service\Course\Model\CourseInfoForUpdateContractLineModel;
use App\Service\Course\Provider\CourseProvider;
use Monolog\Test\TestCase;
use Psr\Log\LoggerInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

class CourseProviderTest extends TestCase
{
    /**
     * @dataProvider getDataProviderForCourseWithContractLineIds
     */
    public function testGetCourseIdsWithContractLineIds(
        ContractLineRepository $contractLineRepository,
        LoggerInterface $dbLogger,
        TranslatorInterface $translator,
        array $expectedData
    ): void {
        $courseProvider = new CourseProvider($contractLineRepository, $dbLogger, $translator);

        $this->assertEquals($expectedData, \iterator_to_array($courseProvider->getCourseIdsWithContractLineIds()));
    }

    public function getDataProviderForCourseWithContractLineIds(): array
    {
        $contractLineRepository1 = $this->createMock(ContractLineRepository::class);
        $dbLogger1 = $this->createMock(LoggerInterface::class);
        $translator1 = $this->createMock(TranslatorInterface::class);
        $contractLineRepository1->method('getCourseIdsWithContractLineIds')->willReturn([
            [
                'course_id' => '1',
                'contract_line_id' => '10',
            ],
            [
                'course_id' => '2',
                'contract_line_id' => '20',
            ],
        ]);
        $expectedData1 = [
            1 => new CourseInfoForUpdateContractLineModel(1, 10, null),
            2 => new CourseInfoForUpdateContractLineModel(2, 20, null),
        ];

        $contractLineRepository2 = $this->createMock(ContractLineRepository::class);
        $dbLogger2 = $this->createMock(LoggerInterface::class);
        $translator2 = $this->createMock(TranslatorInterface::class);
        $contractLineRepository2->method('getCourseIdsWithContractLineIds')->willReturn([
            [
                'course_id' => '1',
                'contract_line_id' => '10',
            ],
            [
                'course_id' => '1',
                'contract_line_id' => '20',
            ],
            [
                'course_id' => '2',
                'contract_line_id' => '20',
            ],
            [
                'course_id' => '3',
                'contract_line_id' => '30',
            ],
            [
                'course_id' => '3',
                'contract_line_id' => '40',
            ],
        ]);
        $expectedData2 = [
            1 => new CourseInfoForUpdateContractLineModel(1, null, 2),
            2 => new CourseInfoForUpdateContractLineModel(2, 20, null),
            3 => new CourseInfoForUpdateContractLineModel(3, null, 2),
        ];

        return [
            [$contractLineRepository1, $dbLogger1, $translator1, $expectedData1],
            [$contractLineRepository2, $dbLogger2, $translator2, $expectedData2],
        ];
    }
}
