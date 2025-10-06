<?php

namespace App\tests\Unit\Service\Ypareo\TypeConverter;

use App\Entity\ActionProduction;
use App\Entity\Contract;
use App\Entity\CourseType;
use App\Entity\Igor\LogIgorImport;
use App\Service\Converter\ConverterException;
use App\Service\Igor\Converter\ActionProductionConverter;
use App\Service\Ypareo\Converter\ContractConverter;
use App\Service\Ypareo\Converter\CourseTypeConverter;
use App\Service\Ypareo\TypeConverter\ContractLineTypeConverter;
use Monolog\Test\TestCase;

class ContractLineTypeConverterTest extends TestCase
{
    private readonly ContractConverter $contractConverter;
    private readonly ActionProductionConverter $actionProductionConverter;
    private readonly CourseTypeConverter $courseTypeConverter;

    public function setUp(): void
    {
        $this->contractConverter = $this->createMock(ContractConverter::class);
        $this->actionProductionConverter = $this->createMock(ActionProductionConverter::class);
        $this->courseTypeConverter = $this->createMock(CourseTypeConverter::class);
    }

    public function testConvertWithEmptyLogs(): void
    {
        $data = [
            'contract' => '1',
            'actionProduction' => '1',
            'courseType' => '1',
            'cost' => '10',
            'ypareoUid' => '1',
        ];
        $contract = new Contract();
        $reflexion = new \ReflectionClass($contract);
        $property = $reflexion->getProperty('id');
        $property->setValue($contract, 1);
        $actionProduction = new ActionProduction();
        $reflexion = new \ReflectionClass($actionProduction);
        $property = $reflexion->getProperty('id');
        $property->setValue($actionProduction, 1);
        $courseType = new CourseType();
        $reflexion = new \ReflectionClass($courseType);
        $property = $reflexion->getProperty('id');
        $property->setValue($courseType, 1);
        $cost = (float)'10';
        $ypareoUid = (int)'1';
        $this->contractConverter->method('convert')->willReturn($contract);
        $this->actionProductionConverter->method('convert')->willReturn($actionProduction);
        $this->courseTypeConverter->method('convert')->willReturn($courseType);
        $expectedData = [
            'contract' => $contract,
            'actionProduction' => $actionProduction,
            'courseType' => $courseType,
            'cost' => $cost,
            'ypareoUid' => $ypareoUid,
        ];
        $contractLineTypeConverter = new ContractLineTypeConverter(
            $this->contractConverter,
            $this->actionProductionConverter,
            $this->courseTypeConverter,
        );
        $logs = $contractLineTypeConverter->convert($data);

        $this->assertEquals($expectedData, $data);
        $this->assertEmpty($logs);
    }

    public function testConvertWithLogs(): void
    {
        $data = [
            'contract' => '1',
            'actionProduction' => '1',
            'courseType' => '1',
            'cost' => '10',
            'ypareoUid' => '1',
        ];
        $this->contractConverter->method('convert')->willThrowException(
            new ConverterException('CANNOT CONVERT CONTRACT')
        );
        $this->actionProductionConverter->method('convert')->willThrowException(
            new ConverterException('CANNOT CONVERT ACTION PRODUCTION')
        );
        $this->courseTypeConverter->method('convert')->willThrowException(
            new ConverterException('CANNOT CONVERT COURSE TYPE')
        );
        $expectedData = [
            'contract' => '1',
            'actionProduction' => '1',
            'courseType' => '1',
            'cost' => 10,
            'ypareoUid' => 1,
        ];
        $contractLineTypeConverter = new ContractLineTypeConverter(
            $this->contractConverter,
            $this->actionProductionConverter,
            $this->courseTypeConverter,
        );
        $logs = $contractLineTypeConverter->convert($data);
        $expectedLogs = [
            (new LogIgorImport())
                ->setMessage('CANNOT CONVERT CONTRACT')
                ->setAttribName('contract')
                ->setValue('1'),
            (new LogIgorImport())
                ->setMessage('CANNOT CONVERT ACTION PRODUCTION')
                ->setAttribName('actionProduction')
                ->setValue('1'),
            (new LogIgorImport())
                ->setMessage('CANNOT CONVERT COURSE TYPE')
                ->setAttribName('courseType')
                ->setValue('1'),
        ];

        $this->assertEquals($expectedData, $data);
        $this->assertEquals($expectedLogs, $logs);
    }
}
