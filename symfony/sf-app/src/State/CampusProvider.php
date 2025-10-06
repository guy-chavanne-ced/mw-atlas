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

class CampusProvider implements ProviderInterface
{
    #[Required] public EntityManagerInterface $entityManager;
    #[Required] public NormalizerInterface $normalizer;
    #[Required] public RequestStack $requestStack;

    public function provide(Operation $operation, array $uriVariables = [], array $context = []): object|array|null
    {
        $parameters = $this->getParameters();
        return $this->entityManager->getRepository(Campus::class)->findByBrands($parameters['brands']);
    }

    private function getParameters()
    {
        $request = $this->requestStack->getCurrentRequest();
        if ($brands = $request->get('brand')) {
            try {
                $brands = $this->entityManager->getRepository(Brand::class)
                    ->findBy(['id' => $brands]);
            } catch (\Exception) {
            }
        }

        return [
            'brands' => $brands,
        ];
    }
}
