<?php

namespace App\Controller\Api;

use App\Entity\PaymentDataImport;
use App\Repository\PaymentDataImportRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

class GetLastPaymentDataImportController extends AbstractController
{
    /**
     * @param PaymentDataImportRepository $repository
     * @return PaymentDataImport|null
     */
    public function __invoke(PaymentDataImportRepository $repository): ?PaymentDataImport
    {
        return $repository->findOneBy(criteria: [], orderBy: ['synchronizationDate' => 'DESC']);
    }
}
