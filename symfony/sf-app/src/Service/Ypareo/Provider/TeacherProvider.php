<?php

namespace App\Service\Ypareo\Provider;

use App\Service\Ypareo\Model\CollectionTeacherModel;
use App\Service\Ypareo\Model\TeacherModel;
use App\Service\Ypareo\Repository\TeacherRepository;
use App\Service\Ypareo\YpareoRequester;

class TeacherProvider extends AbstractProvider
{
    public function __construct(
        protected YpareoRequester $ypareoRequester,
        protected readonly TeacherRepository $teacherRepository,
    ) {
        parent::__construct($ypareoRequester);
    }

    public function getYpareoTeachersForUpdateYpareoUid(): CollectionTeacherModel
    {
        $data = new CollectionTeacherModel();
        $sql = $this->teacherRepository->getIgorAndYpareoTeacherIds();

        foreach ($this->ypareoRequester->execute($sql) as $teacher) {
            $data->addElement(new TeacherModel(
                igorUid: $teacher['IGOR_UID'],
                ypareoUid: $teacher['YPAREO_UID'],
                socialSecurityNumber: $teacher['SOCIAL_SECURITY_NUMBER'],
            ));
        }

        return $data;
    }

    public function findAll(): CollectionTeacherModel
    {
        $data = new CollectionTeacherModel();
        $sql = $this->teacherRepository->findAll();

        foreach ($this->ypareoRequester->execute($sql) as $teacher) {
            $data->addElement(
                new TeacherModel(
                    igorUid: $teacher['IGOR_UID'],
                    ypareoUid: $teacher['YPAREO_UID'],
                    socialSecurityNumber: $teacher['SOCIAL_SECURITY_NUMBER'],
                    name: $teacher['NOM_PERSONNEL'],
                    birthName: $teacher['NOM_JF'],
                    firstName: $teacher['PRENOM_PERSONNEL'],
                    civility: $teacher['ABREGE_CIVILITE'],
                    birthDate: $teacher['DATE_NAISSANCE'],
                )
            );
        }

        return $data;
    }
}
