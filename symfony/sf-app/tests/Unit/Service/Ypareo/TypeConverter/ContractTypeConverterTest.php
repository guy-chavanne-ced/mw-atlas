<?php

namespace App\tests\Unit\Service\Ypareo\TypeConverter;

use App\Entity\AccountingEstablishment;
use App\Entity\ContractStatus;
use App\Entity\Igor\LogIgorImport;
use App\Entity\StandardContract;
use App\Entity\Teacher;
use App\Service\Converter\ContractStatusConverter;
use App\Service\Converter\ConverterException;
use App\Service\Converter\DateTimeImmutableConverter;
use App\Service\Converter\StandardContractConverter;
use App\Service\Ypareo\Converter\AccountingEstablishmentConverter;
use App\Service\Ypareo\Converter\TeacherConverter;
use App\Service\Ypareo\TypeConverter\ContractTypeConverter;
use Monolog\Test\TestCase;

class ContractTypeConverterTest extends TestCase
{
    private readonly DateTimeImmutableConverter $dateTimeConverter;
    private readonly TeacherConverter $teacherConverter;
    private readonly AccountingEstablishmentConverter $accountingEstablishmentConverter;
    private readonly ContractStatusConverter $contractStatusConverter;
    private readonly StandardContractConverter $standardContractConverter;

    public function setUp(): void
    {
        $this->dateTimeConverter = $this->createMock(DateTimeImmutableConverter::class);
        $this->teacherConverter = $this->createMock(TeacherConverter::class);
        $this->accountingEstablishmentConverter = $this->createMock(AccountingEstablishmentConverter::class);
        $this->contractStatusConverter = $this->createMock(ContractStatusConverter::class);
        $this->standardContractConverter = $this->createMock(StandardContractConverter::class);
    }

    public function testConvertWithEmptyLogs(): void
    {
        $data = [
            'startAt' => '2019-01-01 00:00:00',
            'stopAt' => '2019-12-31 23:59:59',
            'teacher' => '1',
            'accountingEstablishment' => '1',
            'contractStatus' => 'to sign',
            'standardContract' => 'CDD',
        ];
        $startAt = new \DateTimeImmutable('2019-01-01 00:00:00');
        $stopAt = new \DateTimeImmutable('2019-01-01 23:59:59');
        $teacher = new Teacher();
        $reflexion = new \ReflectionClass($teacher);
        $property = $reflexion->getProperty('id');
        $property->setValue($teacher, 1);
        $accountingEstablishment = new AccountingEstablishment();
        $reflexion = new \ReflectionClass($accountingEstablishment);
        $property = $reflexion->getProperty('id');
        $property->setValue($accountingEstablishment, 1);
        $contractStatus = new ContractStatus();
        $reflexion = new \ReflectionClass($contractStatus);
        $property = $reflexion->getProperty('id');
        $property->setValue($contractStatus, 1);
        $standardContract = new StandardContract();
        $reflexion = new \ReflectionClass($standardContract);
        $property = $reflexion->getProperty('id');
        $property->setValue($standardContract, 1);
        $this->dateTimeConverter->method('convert')->willReturnOnConsecutiveCalls($startAt, $stopAt);
        $this->teacherConverter->method('convert')->willReturn($teacher);
        $this->accountingEstablishmentConverter->method('convert')->willReturn($accountingEstablishment);
        $this->contractStatusConverter->method('convert')->willReturn($contractStatus);
        $this->standardContractConverter->method('convert')->willReturn($standardContract);
        $expectedData = [
            'startAt' => $startAt,
            'stopAt' => $stopAt,
            'teacher' => $teacher,
            'accountingEstablishment' => $accountingEstablishment,
            'contractStatus' => $contractStatus,
            'standardContract' => $standardContract,
        ];
        $contractTypeConverter = new ContractTypeConverter(
            $this->dateTimeConverter,
            $this->teacherConverter,
            $this->accountingEstablishmentConverter,
            $this->contractStatusConverter,
            $this->standardContractConverter,
        );
        $logs = $contractTypeConverter->convert($data);

        $this->assertEquals($expectedData, $data);
        $this->assertEmpty($logs);
    }

    public function testConvertWithLogs(): void
    {
        $data = [
            'startAt' => '2019-01-01',
            'stopAt' => '2019-12-31',
            'teacher' => '1',
            'accountingEstablishment' => '1',
            'contractStatus' => 'unknown status',
            'standardContract' => 'invalid standard contract',
        ];
        $this->dateTimeConverter->method('convert')->willThrowException(
            new ConverterException('CANNOT CONVERT DATETIME')
        );
        $this->dateTimeConverter->method('convert')->willThrowException(
            new ConverterException('CANNOT CONVERT DATETIME')
        );
        $this->teacherConverter->method('convert')->willThrowException(
            new ConverterException('CANNOT CONVERT TEACHER')
        );
        $this->accountingEstablishmentConverter->method('convert')->willThrowException(
            new ConverterException('CANNOT CONVERT ACCOUNTING ESTABLISHMENT')
        );
        $this->contractStatusConverter->method('convert')->willThrowException(
            new ConverterException('CANNOT CONVERT CONTRACT STATUS')
        );
        $this->standardContractConverter->method('convert')->willThrowException(
            new ConverterException('CANNOT CONVERT STANDARD CONTRACT')
        );
        $expectedData = [
            'startAt' => '2019-01-01',
            'stopAt' => '2019-12-31',
            'teacher' => '1',
            'accountingEstablishment' => '1',
            'contractStatus' => 'unknown status',
            'standardContract' => 'invalid standard contract',
        ];
        $contractTypeConverter = new ContractTypeConverter(
            $this->dateTimeConverter,
            $this->teacherConverter,
            $this->accountingEstablishmentConverter,
            $this->contractStatusConverter,
            $this->standardContractConverter,
        );
        $logs = $contractTypeConverter->convert($data);
        $expectedLogs = [
            (new LogIgorImport())
                ->setMessage('CANNOT CONVERT DATETIME')
                ->setAttribName('startAt')
                ->setValue('2019-01-01'),
            (new LogIgorImport())
                ->setMessage('CANNOT CONVERT DATETIME')
                ->setAttribName('stopAt')
                ->setValue('2019-12-31'),
            (new LogIgorImport())
                ->setMessage('CANNOT CONVERT TEACHER')
                ->setAttribName('teacher')
                ->setValue('1'),
            (new LogIgorImport())
                ->setMessage('CANNOT CONVERT ACCOUNTING ESTABLISHMENT')
                ->setAttribName('accountingEstablishment')
                ->setValue('1'),
            (new LogIgorImport())
                ->setMessage('CANNOT CONVERT CONTRACT STATUS')
                ->setAttribName('contractStatus')
                ->setValue('unknown status'),
            (new LogIgorImport())
                ->setMessage('CANNOT CONVERT STANDARD CONTRACT')
                ->setAttribName('standardContract')
                ->setValue('invalid standard contract'),
        ];

        $this->assertEquals($expectedData, $data);
        $this->assertEquals($expectedLogs, $logs);
    }
}
