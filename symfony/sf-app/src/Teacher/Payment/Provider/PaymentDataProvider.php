<?php

namespace App\Teacher\Payment\Provider;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use App\Repository\AccountingEstablishmentRepository;
use App\Repository\PaymentPeriodRepository;
use App\Repository\TeacherRepository;
use App\Teacher\Payment\Builder\PaymentDataBuilder;
use App\Teacher\Payment\Model\PaymentDataModel;
use App\Teacher\Payment\PaymentItemProviderInterface;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;

readonly class PaymentDataProvider implements ProviderInterface
{
    public function __construct(
        private Security $security,
        private AccountingEstablishmentRepository $accountingEstablishmentRepository,
        private PaymentPeriodRepository $paymentPeriodRepository,
        private TeacherRepository $teacherRepository,
        /** @var PaymentItemProviderInterface[] $providers */
        private iterable $providers,
        private PaymentDataBuilder $paymentDataBuilder,
        private RequestStack $requestStack,
    ) {
    }

    public function provide(Operation $operation, array $uriVariables = [], array $context = []): PaymentDataModel
    {
        $accountingEstablishmentId = $uriVariables['accountingEstablishmentId'] ?? null;

        if (null === $accountingEstablishmentId) {
            throw new BadRequestHttpException('Accounting establishment is required.');
        }

        $paymentPeriodId = $uriVariables['paymentPeriodId'] ?? null;

        if (null === $paymentPeriodId) {
            throw new BadRequestHttpException('Payment period is required.');
        }

        $accountingEstablishment = $this->accountingEstablishmentRepository->find((int) $accountingEstablishmentId);

        if (null === $accountingEstablishment) {
            throw new \InvalidArgumentException('Accounting establishment is not found.');
        }

        $paymentPeriod = $this->paymentPeriodRepository->find((int) $paymentPeriodId);

        if (null === $paymentPeriod) {
            throw new \InvalidArgumentException('Payment period is not found.');
        }

        $teacherId = $this->requestStack->getCurrentRequest()?->query->get('teacherId');
        $teacher = null;

        if (null !== $teacherId) {
            $teacher = $this->teacherRepository->find((int) $teacherId);
        }

        $user = $this->security->getUser();
        $paymentData = $this->paymentDataBuilder->build();

        foreach ($this->providers as $provider) {
            $provider->addPaymentItems($user, $paymentData, $accountingEstablishment, $paymentPeriod, $teacher);
        }

        return $paymentData;
    }
}
