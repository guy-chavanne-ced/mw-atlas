<?php

namespace App\tests\Unit\Voter;

use App\Entity\AccountingEstablishment;
use App\Entity\ActionProduction;
use App\Entity\ComplementaryActivity;
use App\Entity\Hp\Promotion;
use App\Entity\Igor\Course;
use App\Entity\PaymentItemComplementaryActivity;
use App\Entity\PaymentItemCourse;
use App\Entity\RoleSchoolUser;
use App\Entity\School;
use App\Entity\TrainingPeriod;
use App\Entity\User;
use App\Enum\RoleEnum;
use App\Repository\RoleRepository;
use App\Repository\RoleSchoolUserRepository;
use App\Repository\SchoolRepository;
use App\Voter\UserCanManageSchoolVoter;
use Monolog\Test\TestCase;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;

class UserCanManageSchoolVoterTest extends TestCase
{
    /**
     * @dataProvider getSupportsDataProvider
     */
    public function testSupports(
        string $attribute,
        $subject,
        bool $expected
    ): void {
        $userCanManageSchoolVoter = new UserCanManageSchoolVoter(
            $this->createMock(RoleSchoolUserRepository::class),
            $this->createMock(SchoolRepository::class),
            $this->createMock(RoleRepository::class)
        );
        $reflection = new \ReflectionClass($userCanManageSchoolVoter);
        $method = $reflection->getMethod('supports');

        $this->assertSame(
            $expected,
            $method->invoke($userCanManageSchoolVoter, $attribute, $subject)
        );
    }

    public function getSupportsDataProvider(): array
    {
        return [
            [RoleEnum::ADMINISTRATIVE_MANAGER->value, new School(), true],
            [RoleEnum::ADMINISTRATIVE_MANAGER->value, new AccountingEstablishment(), false],
            ['unknown attribute', new School(), false],
        ];
    }

    /**
     * @dataProvider getVoteOnAttributeDataProvider
     */
    public function testVoteOnAttribute(
        string $attribute,
        $subject,
        TokenInterface $token,
        RoleSchoolUserRepository $roleSchoolUserRepository,
        SchoolRepository $schoolRepository,
        RoleRepository $roleRepository,
        $expected
    ): void {
        $userCanManageSchoolVoter = new UserCanManageSchoolVoter(
            $roleSchoolUserRepository,
            $schoolRepository,
            $roleRepository
        );
        $reflection = new \ReflectionClass($userCanManageSchoolVoter);
        $method = $reflection->getMethod('voteOnAttribute');

        $this->assertSame(
            $expected,
            $method->invoke($userCanManageSchoolVoter, $attribute, $subject, $token)
        );
    }

    public function getVoteOnAttributeDataProvider(): array
    {
        $roleSchoolUserRepository1 = $this->createMock(RoleSchoolUserRepository::class);
        $schoolRepository1 = $this->createMock(SchoolRepository::class);
        $roleRepository1 = $this->createMock(RoleRepository::class);
        $token1 = $this->createMock(TokenInterface::class);
        $token1->method('getUser')->willReturn(null);

        $roleSchoolUserRepository2 = $this->createMock(RoleSchoolUserRepository::class);
        $roleSchoolUserRepository2->method('findOneBy')->willReturn(null);
        $schoolRepository2 = $this->createMock(SchoolRepository::class);
        $roleRepository2 = $this->createMock(RoleRepository::class);
        $token2 = $this->createMock(TokenInterface::class);
        $token2->method('getUser')->willReturn(new User());

        $roleSchoolUserRepository3 = $this->createMock(RoleSchoolUserRepository::class);
        $roleSchoolUserRepository3->method('findOneBy')->willReturn(new RoleSchoolUser());
        $schoolRepository3 = $this->createMock(SchoolRepository::class);
        $roleRepository3 = $this->createMock(RoleRepository::class);
        $token3 = $this->createMock(TokenInterface::class);
        $token3->method('getUser')->willReturn(new User());

        $roleSchoolUserRepository4 = $this->createMock(RoleSchoolUserRepository::class);
        $schoolRepository4 = $this->createMock(SchoolRepository::class);
        $schoolRepository4->method('findOneBy')->willReturn(null);
        $roleRepository4 = $this->createMock(RoleRepository::class);
        $token4 = $this->createMock(TokenInterface::class);
        $token4->method('getUser')->willReturn(new User());
        $paymentItemCourse4  = (new PaymentItemCourse())
            ->setCourse((new Course())
                ->setPromotion((new Promotion())
                    ->setActionProduction((new ActionProduction())
                        ->setTrainingPeriod(new TrainingPeriod()))));

        $roleSchoolUserRepository5 = $this->createMock(RoleSchoolUserRepository::class);
        $schoolRepository5 = $this->createMock(SchoolRepository::class);
        $roleRepository5 = $this->createMock(RoleRepository::class);
        $token5 = $this->createMock(TokenInterface::class);
        $token5->method('getUser')->willReturn(new User());
        $paymentItemCourse5  = (new PaymentItemCourse())
            ->setCourse((new Course())
                ->setPromotion((new Promotion())
                    ->setActionProduction(new ActionProduction())));

        $roleSchoolUserRepository6 = $this->createMock(RoleSchoolUserRepository::class);
        $roleSchoolUserRepository6->method('findOneBy')->willReturn(new RoleSchoolUser());
        $schoolRepository6 = $this->createMock(SchoolRepository::class);
        $schoolRepository6->method('findOneBy')->willReturn(new School());
        $roleRepository6 = $this->createMock(RoleRepository::class);
        $token6 = $this->createMock(TokenInterface::class);
        $token6->method('getUser')->willReturn(new User());
        $paymentItemCourse6  = (new PaymentItemCourse())
            ->setCourse((new Course())
                ->setPromotion((new Promotion())
                    ->setActionProduction((new ActionProduction())
                        ->setTrainingPeriod(new TrainingPeriod()))));

        $roleSchoolUserRepository7 = $this->createMock(RoleSchoolUserRepository::class);
        $schoolRepository7 = $this->createMock(SchoolRepository::class);
        $schoolRepository7->method('findOneBy')->willReturn(null);
        $roleRepository7 = $this->createMock(RoleRepository::class);
        $token7 = $this->createMock(TokenInterface::class);
        $token7->method('getUser')->willReturn(new User());
        $paymentItemComplementaryActivity7  = (new PaymentItemComplementaryActivity())
            ->setComplementaryActivity((new ComplementaryActivity())
                ->setActionProduction((new ActionProduction())
                    ->setTrainingPeriod(new TrainingPeriod())));

        $roleSchoolUserRepository8 = $this->createMock(RoleSchoolUserRepository::class);
        $schoolRepository8 = $this->createMock(SchoolRepository::class);
        $roleRepository8 = $this->createMock(RoleRepository::class);
        $token8 = $this->createMock(TokenInterface::class);
        $token8->method('getUser')->willReturn(new User());
        $paymentItemComplementaryActivity8  = (new PaymentItemComplementaryActivity())
            ->setComplementaryActivity((new ComplementaryActivity())
                ->setActionProduction(new ActionProduction()));

        $roleSchoolUserRepository9 = $this->createMock(RoleSchoolUserRepository::class);
        $roleSchoolUserRepository9->method('findOneBy')->willReturn(new RoleSchoolUser());
        $schoolRepository9 = $this->createMock(SchoolRepository::class);
        $schoolRepository9->method('findOneBy')->willReturn(new School());
        $roleRepository9 = $this->createMock(RoleRepository::class);
        $token9 = $this->createMock(TokenInterface::class);
        $token9->method('getUser')->willReturn(new User());
        $paymentItemComplementaryActivity9  = (new PaymentItemComplementaryActivity())
            ->setComplementaryActivity((new ComplementaryActivity())
                ->setActionProduction((new ActionProduction())
                    ->setTrainingPeriod(new TrainingPeriod())));

        return [
            [
                RoleEnum::ADMINISTRATIVE_MANAGER->value,
                new School(),
                $token1,
                $roleSchoolUserRepository1,
                $schoolRepository1,
                $roleRepository1,
                false,
            ],
            [
                RoleEnum::ADMINISTRATIVE_MANAGER->value,
                new School(),
                $token2,
                $roleSchoolUserRepository2,
                $schoolRepository2,
                $roleRepository2,
                false,
            ],
            [
                RoleEnum::ADMINISTRATIVE_MANAGER->value,
                new School(),
                $token3,
                $roleSchoolUserRepository3,
                $schoolRepository3,
                $roleRepository3,
                true,
            ],
            [
                RoleEnum::ADMINISTRATIVE_MANAGER->value,
                $paymentItemCourse4,
                $token4,
                $roleSchoolUserRepository4,
                $schoolRepository4,
                $roleRepository4,
                false,
            ],
            [
                RoleEnum::ADMINISTRATIVE_MANAGER->value,
                $paymentItemCourse5,
                $token5,
                $roleSchoolUserRepository5,
                $schoolRepository5,
                $roleRepository5,
                false,
            ],
            [
                RoleEnum::ADMINISTRATIVE_MANAGER->value,
                $paymentItemCourse6,
                $token6,
                $roleSchoolUserRepository6,
                $schoolRepository6,
                $roleRepository6,
                true,
            ],
            [
                RoleEnum::ADMINISTRATIVE_MANAGER->value,
                $paymentItemComplementaryActivity7,
                $token7,
                $roleSchoolUserRepository7,
                $schoolRepository7,
                $roleRepository7,
                false,
            ],
            [
                RoleEnum::ADMINISTRATIVE_MANAGER->value,
                $paymentItemComplementaryActivity8,
                $token8,
                $roleSchoolUserRepository8,
                $schoolRepository8,
                $roleRepository8,
                false,
            ],
            [
                RoleEnum::ADMINISTRATIVE_MANAGER->value,
                $paymentItemComplementaryActivity9,
                $token9,
                $roleSchoolUserRepository9,
                $schoolRepository9,
                $roleRepository9,
                true,
            ],
        ];
    }
}
