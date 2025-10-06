<?php

namespace App\tests\Unit\Service\Course\Handler;

use App\Entity\ContractLine;
use App\Entity\Igor\Course;
use App\Repository\ContractLineRepository;
use App\Service\Course\Exception\MultipleContractLineException;
use App\Service\Course\Exception\NoContractLineException;
use App\Service\Course\Handler\UpdateCourseHandler;
use Monolog\Test\TestCase;
use Symfony\Contracts\Translation\TranslatorInterface;

class UpdateCourseHandlerTest extends TestCase
{
    private ContractLineRepository $contractLineRepository;
    private TranslatorInterface $translator;

    public function setUp(): void
    {
        $this->contractLineRepository = $this->createMock(ContractLineRepository::class);
        $this->translator = $this->createMock(TranslatorInterface::class);
    }

    public function testNoContractLineException(): void
    {
        $this->expectException(NoContractLineException::class);

        $this->contractLineRepository->method('getContractLines')->willReturn([]);
        $handler = new UpdateCourseHandler($this->contractLineRepository, $this->translator);
        $handler->updateContractLine(new Course());
    }

    public function testMultipleContractLineException(): void
    {
        $this->expectException(MultipleContractLineException::class);

        $this->contractLineRepository->method('getContractLines')->willReturn([
            new ContractLine(),
            new ContractLine(),
        ]);
        $handler = new UpdateCourseHandler($this->contractLineRepository, $this->translator);
        $handler->updateContractLine(new Course());
    }

    public function testUpdateContractLine(): void
    {
        $this->contractLineRepository->method('getContractLines')->willReturn([
            new ContractLine(),
        ]);
        $handler = new UpdateCourseHandler($this->contractLineRepository, $this->translator);
        $course = new Course();
        $handler->updateContractLine($course);

        $this->assertInstanceOf(ContractLine::class, $course->getContractLine());
    }
}
