<?php

namespace App\tests\Unit\Service\Ypareo\Provider;

use App\Service\Ypareo\Model\CollectionCourseTypeModel;
use App\Service\Ypareo\Model\CourseTypeModel;
use App\Service\Ypareo\Provider\CourseTypeProvider;
use App\Service\Ypareo\Repository\CourseTypeRepository;
use App\Service\Ypareo\YpareoRequester;
use Monolog\Test\TestCase;

class CourseTypeProviderTest extends TestCase
{
    private YpareoRequester $ypareoRequester;
    private CourseTypeRepository $courseTypeRepository;

    public function setUp(): void
    {
        $this->ypareoRequester = $this->createMock(YpareoRequester::class);
        $this->courseTypeRepository = $this->createMock(CourseTypeRepository::class);
    }

    public function testFindAll(): void
    {
        $this->courseTypeRepository->method('findAll')->willReturn('sql query');
        $this->ypareoRequester->method('execute')->willReturn([
            [
                'YPAREO_UID' => '1',
                'NOM_TYPE_COURS' => 'COURS 1',
            ],
            [
                'YPAREO_UID' => '2',
                'NOM_TYPE_COURS' => 'COURS 2',
            ],
        ]);
        $courseTypeProvider = new CourseTypeProvider(
            $this->ypareoRequester,
            $this->courseTypeRepository
        );
        $expectedData = (new CollectionCourseTypeModel())
            ->addElement(
                new CourseTypeModel(
                    '1',
                    'COURS 1',
                )
            )
            ->addElement(
                new CourseTypeModel(
                    '2',
                    'COURS 2',
                )
            );

        $this->assertEquals($expectedData, $courseTypeProvider->findAll());
    }
}
