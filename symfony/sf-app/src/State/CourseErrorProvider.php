<?php

namespace App\State;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use App\Entity\ActionProduction;
use App\Entity\Igor\Brand;
use App\Entity\Igor\Campus;
use App\Entity\Igor\Course;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
use Symfony\Contracts\Service\Attribute\Required;

class CourseErrorProvider implements ProviderInterface
{
    #[Required] public EntityManagerInterface $entityManager;
    #[Required] public NormalizerInterface $normalizer;
    #[Required] public RequestStack $requestStack;

    public function provide(Operation $operation, array $uriVariables = [], array $context = []): object|array|null
    {
        $groups = key_exists('groups', ($context['operation']->getNormalizationContext()))
            ? $context['operation']->getNormalizationContext()['groups']
            : null;

        $parameters = $this->getParameters();

        $coursesError = [];
        /** @var Course $course */
        foreach ($this->entityManager->getRepository(Course::class)->getCourseWithError($parameters) ?: [] as $course) {
            $context = [];
            $groups && $context['groups'] = $groups;

            $course->setApCode(
                $course->getPromotion()
                    ? $course->getPromotion()->getActionProduction()?->getActionProductionCode()
                    : $course->getTd()?->getActionProduction()?->getActionProductionCode()
            );

            $course->setGroupNumber(
                $course->getPromotion()
                    ? $course->getPromotion()->getGroupNumber()
                    : $course->getTd()?->getGroupNumber()
            );

            try {
                $course = $this->normalizer->normalize(
                    $course,
                    'json',
                    $groups ? ['groups' => $groups] : []
                );
            } catch (\Exception $e) {
            }

            $coursesError[] = $course;
        }

        return $coursesError;
    }

    private function getParameters()
    {
        $request = $this->requestStack->getCurrentRequest();
        if ($ap = $request->get('ap')) {
            try {
                $ap = $this->entityManager->getRepository(ActionProduction::class)
                    ->findBy(['actionProductionCode' => $ap]);
            } catch (\Exception) {
            }
        }
        if ($start = $request->get('start')) {
            try {
                $start = new \DateTimeImmutable($start);
            } catch (\Exception) {
            }
        }
        if ($stop = $request->get('stop')) {
            try {
                $stop = new \DateTimeImmutable($stop);
                $stop = $stop->add(new \DateInterval('P1D'));
            } catch (\Exception) {
            }
        }
        if (($start !== null ^ $stop !== null) || ($start > $stop)) {
            $start = $stop = null;
        }
        if ($campuses = $request->get('campuses')) {
            try {
                $campuses = $this->entityManager->getRepository(Campus::class)
                    ->findBy(['id' => $campuses]);
            } catch (\Exception) {
            }
        }
        if ($brands = $request->get('brands')) {
            try {
                $brands = $this->entityManager->getRepository(Brand::class)
                    ->findBy(['id' => $brands]);
            } catch (\Exception) {
            }
        }

        return [
            'start' => $start,
            'stop' => $stop,
            'campuses' => $campuses,
            'brand' => $brands,
            'aps' => $ap,
        ];
    }
}
