<?php

namespace App\Controller\Api;

use App\Entity\AccountingEstablishment;
use App\Entity\PaymentPeriod;
use App\Entity\Teacher;
use App\Repository\PaymentExportRepository;
use App\Teacher\Payment\Updater\PaymentItemUpdater;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/api/payment_items/teachers')]
class PaymentItemController extends AbstractController
{
    #[Route(
        path: '/{teacher}/accounting_establishments/{accountingEstablishment}/payment_periods/{paymentPeriod}/reset',
        name: 'api_payment_items_reset_by_teacher_and_accounting_establishment_and_payment_period',
        methods: [Request::METHOD_PATCH]
    )]
    public function __invoke(
        Teacher $teacher,
        AccountingEstablishment $accountingEstablishment,
        PaymentPeriod $paymentPeriod,
        PaymentExportRepository $paymentExportRepository,
        PaymentItemUpdater $paymentItemUpdater,
        EntityManagerInterface $entityManager,
    ): JsonResponse {
        $paymentExport = $paymentExportRepository->findOneBy([
            'accountingEstablishment' => $accountingEstablishment,
            'paymentPeriod' => $paymentPeriod,
        ]);

        try {
            $paymentItemUpdater->reset($this->getUser(), $paymentExport, $teacher);
            $entityManager->flush();

            return new JsonResponse();
        } catch (\Throwable $exception) {
            throw new HttpException(Response::HTTP_INTERNAL_SERVER_ERROR, $exception->getMessage());
        }
    }
}
