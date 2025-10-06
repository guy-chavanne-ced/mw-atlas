<?php

namespace App\Teacher\Payment\Provider;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use App\Repository\AccountingEstablishmentRepository;
use App\Repository\RoleSchoolUserRepository;
use App\Teacher\Payment\Model\ActionProductionContainerModel;
use App\Teacher\Payment\Model\ActionProductionModel;
use App\Teacher\Payment\Model\BrandContainerModel;
use App\Teacher\Payment\Model\BrandModel;
use App\Teacher\Payment\Model\PaymentFilterModel;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;

class PaymentFilterProvider implements ProviderInterface
{
    public function __construct(
        private readonly Security $security,
        private readonly AccountingEstablishmentRepository $accountingEstablishmentRepository,
        private readonly RoleSchoolUserRepository $roleSchoolUserRepository,
    ) {
    }

    public function provide(Operation $operation, array $uriVariables = [], array $context = []): PaymentFilterModel
    {
        $accountingEstablishmentId = $uriVariables['accountingEstablishmentId'] ?? null;

        if (null === $accountingEstablishmentId) {
            throw new BadRequestHttpException('Accounting establishment is required.');
        }

        $paymentFilter = new PaymentFilterModel(new BrandContainerModel());
        $brandContainer = $paymentFilter->getBrandContainer();
        $user = $this->security->getUser();
        $accountingEstablishment = $this->accountingEstablishmentRepository->find((int) $accountingEstablishmentId);
        $roleSchoolUsers = $this->roleSchoolUserRepository->findDataByUserId($user, $accountingEstablishment);

        foreach ($roleSchoolUsers as $roleSchoolUser) {
            $brand = new BrandModel(
                (int) $roleSchoolUser['brand_id'],
                $roleSchoolUser['brand_name'],
                new ActionProductionContainerModel()
            );
            $actionProduction = new ActionProductionModel(
                (int) $roleSchoolUser['action_production_id'],
                $roleSchoolUser['action_production_code'],
            );

            if (null === $brandContainer->getBrand($brand)) {
                $brandContainer->addBrand($brand);
            }

            $actionProductionContainer = $brandContainer->getBrand($brand)->getActionProductionContainer();

            if (null === $actionProductionContainer->getActionProduction($actionProduction)) {
                $actionProductionContainer->addActionProduction($actionProduction);
            }
        }

        return $paymentFilter;
    }
}
