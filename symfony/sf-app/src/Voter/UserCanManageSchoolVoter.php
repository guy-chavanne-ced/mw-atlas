<?php

namespace App\Voter;

use App\Entity\PaymentItemComplementaryActivity;
use App\Entity\PaymentItemCourse;
use App\Entity\School;
use App\Entity\TrainingPeriod;
use App\Entity\User;
use App\Enum\RoleEnum;
use App\Repository\RoleRepository;
use App\Repository\RoleSchoolUserRepository;
use App\Repository\SchoolRepository;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;

class UserCanManageSchoolVoter extends Voter
{
    public function __construct(
        private readonly RoleSchoolUserRepository $roleSchoolUserRepository,
        private readonly SchoolRepository $schoolRepository,
        private readonly RoleRepository $roleRepository,
    ) {
    }

    protected function supports(string $attribute, mixed $subject): bool
    {
        $role = RoleEnum::tryFrom($attribute);

        return ($subject instanceof School
                || $subject instanceof PaymentItemCourse
                || $subject instanceof PaymentItemComplementaryActivity
            ) && null !== $role;
    }

    /**
     * @param School|PaymentItemCourse|PaymentItemComplementaryActivity $subject
     */
    protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token): bool
    {
        $user = $token->getUser();

        if (!$user instanceof User) {
            return false;
        }

        $school = null;

        if ($subject instanceof School) {
            $school = $subject;
        }

        if ($subject instanceof PaymentItemCourse) {
            $trainingPeriod = $subject->getCourse()?->getClassGroup()?->getActionProduction()?->getTrainingPeriod();
            $school = $this->getSchool($trainingPeriod);
        }

        if ($subject instanceof PaymentItemComplementaryActivity) {
            $trainingPeriod = $subject->getComplementaryActivity()?->getActionProduction()?->getTrainingPeriod();
            $school = $this->getSchool($trainingPeriod);
        }

        if (null === $school) {
            return false;
        }

        $roleSchoolUser = $this->roleSchoolUserRepository->findOneBy([
            'user' => $user,
            'role' => $this->roleRepository->findOneBy([
                'code' => RoleEnum::from($attribute)->value,
            ]),
            'school' => $school,
        ]);

        return null !== $roleSchoolUser;
    }

    private function getSchool(?TrainingPeriod $trainingPeriod): ?School
    {
        if (null === $trainingPeriod) {
            return null;
        }

        // @todo replace query brand & region by school in training period
        return $this->schoolRepository->findOneBy([
            'brand' => $trainingPeriod->getBrand(),
            'region' => $trainingPeriod->getRegion(),
        ]);
    }
}
