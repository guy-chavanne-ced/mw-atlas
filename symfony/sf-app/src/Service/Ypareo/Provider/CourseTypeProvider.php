<?php

namespace App\Service\Ypareo\Provider;

use App\Service\Ypareo\Model\CollectionCourseTypeModel;
use App\Service\Ypareo\Model\CourseTypeModel;
use App\Service\Ypareo\Repository\CourseTypeRepository;
use App\Service\Ypareo\YpareoRequester;

class CourseTypeProvider extends AbstractProvider
{
    public function __construct(
        protected YpareoRequester $ypareoRequester,
        protected readonly CourseTypeRepository $courseTypeRepository,
    ) {
        parent::__construct($ypareoRequester);
    }

    public function findAll(): CollectionCourseTypeModel
    {
        $data = new CollectionCourseTypeModel();
        $sql = $this->courseTypeRepository->findAll();

        foreach ($this->ypareoRequester->execute($sql) as $courseType) {
            $data->addElement(
                new CourseTypeModel(
                    ypareoUid: $courseType['YPAREO_UID'],
                    name: $courseType['NOM_TYPE_COURS'],
                )
            );
        }

        return $data;
    }
}
