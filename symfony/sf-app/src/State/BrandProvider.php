<?php

namespace App\State;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use App\Entity\Igor\Brand;
use App\Entity\Igor\Campus;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
use Symfony\Contracts\Service\Attribute\Required;

class BrandProvider implements ProviderInterface
{
    #[Required] public EntityManagerInterface $entityManager;
    #[Required] public NormalizerInterface $normalizer;
    #[Required] public RequestStack $requestStack;

    public function provide(Operation $operation, array $uriVariables = [], array $context = []): object|array|null
    {
        $parameters = $this->getParameters();
        return $this->entityManager->getRepository(Brand::class)->findByCampuses($parameters['campuses']);
    }

    private function getParameters()
    {
        $request = $this->requestStack->getCurrentRequest();
        if ($campuses = $request->get('campus')) {
            try {
                $campuses = $this->entityManager->getRepository(Campus::class)
                    ->findBy(['id' => $campuses]);
            } catch (\Exception) {
            }
        }

        return [
            'campuses' => $campuses,
        ];
    }
}
