<?php

namespace App\Service\Igor\TypeConverter;

use App\Entity\Company;
use App\Entity\Student;
use App\Entity\Tutor;
use Doctrine\ORM\EntityManagerInterface;

class ApprenticeshipTypeConverter extends TypeConverter
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
    ) {
    }

    public function convert(&$data): array
    {
        $savData = $data;
        $logs = [];

        //get company
        ($data['company'] = $this->entityManager->getRepository(Company::class)->findOneBy(
            ['igorUid' => $data['company']]
        ))
        || $logs[] = $this->log('CANNOT FIND', 'company', $savData);

        //get tutor
        ($data['tutor'] = $this->entityManager->getRepository(Tutor::class)->findOneBy(['igorUid' => $data['tutor']]))
        || $logs[] = $this->log('CANNOT FIND', 'tutor', $savData);

        //get student
        ($data['student']
            = $this->entityManager->getRepository(Student::class)->findOneBy(['igorUid' => $data['student']]))
        || $logs[] = $this->log('CANNOT FIND', 'student', $savData);

        return $logs;
    }
}
