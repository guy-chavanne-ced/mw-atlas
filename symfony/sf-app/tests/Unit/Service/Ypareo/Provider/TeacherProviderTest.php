<?php

namespace App\tests\Unit\Service\Ypareo\Provider;

use App\Service\Ypareo\Model\CollectionTeacherModel;
use App\Service\Ypareo\Model\TeacherModel;
use App\Service\Ypareo\Provider\TeacherProvider;
use App\Service\Ypareo\Repository\TeacherRepository;
use App\Service\Ypareo\YpareoRequester;
use Monolog\Test\TestCase;

class TeacherProviderTest extends TestCase
{
    private YpareoRequester $ypareoRequester;
    private TeacherRepository $teacherRepository;

    public function setUp(): void
    {
        $this->ypareoRequester = $this->createMock(YpareoRequester::class);
        $this->teacherRepository = $this->createMock(TeacherRepository::class);
    }

    public function testGetYpareoTeachersForUpdateYpareoUid(): void
    {
        $this->teacherRepository->method('getIgorAndYpareoTeacherIds')->willReturn('sql query');
        $this->ypareoRequester->method('execute')->willReturn([
            [
                'IGOR_UID' => '1',
                'YPAREO_UID' => '10',
                'SOCIAL_SECURITY_NUMBER' => '123456789012345',
            ],
            [
                'IGOR_UID' => '2',
                'YPAREO_UID' => '20',
                'SOCIAL_SECURITY_NUMBER' => '123456789012345',
            ],
        ]);
        $teacherProvider = new TeacherProvider($this->ypareoRequester, $this->teacherRepository);
        $expectedData = (new CollectionTeacherModel())
            ->addElement(new TeacherModel('1', '10', '123456789012345'))
            ->addElement(new TeacherModel('2', '20', '123456789012345'));

        $this->assertEquals($expectedData, $teacherProvider->getYpareoTeachersForUpdateYpareoUid());
    }

    public function testFindAll(): void
    {
        $this->teacherRepository->method('findAll')->willReturn('sql query');
        $this->ypareoRequester->method('execute')->willReturn([
            [
                'IGOR_UID' => '1',
                'YPAREO_UID' => '10',
                'SOCIAL_SECURITY_NUMBER' => '123456789012345',
                'NOM_PERSONNEL' => 'NOM PERSONNEL 1',
                'NOM_JF' => 'NOM JF 1',
                'PRENOM_PERSONNEL' => 'PRENOM PERSONNE 1',
                'ABREGE_CIVILITE' => 'ABREGE CIVILITE 1',
                'DATE_NAISSANCE' => 'DATE NAISSANCE 1',
            ],
            [
                'IGOR_UID' => '2',
                'YPAREO_UID' => '20',
                'SOCIAL_SECURITY_NUMBER' => '123456789012345',
                'NOM_PERSONNEL' => 'NOM PERSONNEL 2',
                'NOM_JF' => 'NOM JF 2',
                'PRENOM_PERSONNEL' => 'PRENOM PERSONNE 2',
                'ABREGE_CIVILITE' => 'ABREGE CIVILITE 2',
                'DATE_NAISSANCE' => 'DATE NAISSANCE 2',
            ],
        ]);
        $teacherProvider = new TeacherProvider($this->ypareoRequester, $this->teacherRepository);
        $expectedData = (new CollectionTeacherModel())
            ->addElement(
                new TeacherModel(
                    '1',
                    '10',
                    '123456789012345',
                    'NOM PERSONNEL 1',
                    'NOM JF 1',
                    'PRENOM PERSONNE 1',
                    'ABREGE CIVILITE 1',
                    'DATE NAISSANCE 1',
                )
            )
            ->addElement(
                new TeacherModel(
                    '2',
                    '20',
                    '123456789012345',
                    'NOM PERSONNEL 2',
                    'NOM JF 2',
                    'PRENOM PERSONNE 2',
                    'ABREGE CIVILITE 2',
                    'DATE NAISSANCE 2',
                )
            );

        $this->assertEquals($expectedData, $teacherProvider->findAll());
    }
}
