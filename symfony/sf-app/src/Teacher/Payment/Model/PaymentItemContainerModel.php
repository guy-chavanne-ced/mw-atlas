<?php

namespace App\Teacher\Payment\Model;

class PaymentItemContainerModel
{
    /** @var PaymentItemCourseModel[] */
    private array $listCourse = [];

    /** @var PaymentItemComplementaryActivityModel[] */
    private array $listComplementaryActivity = [];

    public function getListCourse(): array
    {
        return \array_values($this->listCourse);
    }

    public function getListComplementaryActivity(): array
    {
        return \array_values($this->listComplementaryActivity);
    }

    public function addCourse(PaymentItemCourseModel $course): static
    {
        $this->listCourse[$course->getCourseId()] = $course;

        return $this;
    }

    public function addComplementaryActivity(PaymentItemComplementaryActivityModel $complementaryActivity): static
    {
        $this->listComplementaryActivity[$complementaryActivity->getComplementaryActivityId()] = $complementaryActivity;

        return $this;
    }

    public function getCourse(PaymentItemCourseModel $course): ?PaymentItemCourseModel
    {
        $courseId = $course->getCourseId();

        if (!isset($this->listCourse[$courseId])) {
            return null;
        }

        return $this->listCourse[$courseId];
    }

    public function getComplementaryActivity(
        PaymentItemComplementaryActivityModel $complementaryActivity
    ): ?PaymentItemComplementaryActivityModel {
        $complementaryActivityId = $complementaryActivity->getComplementaryActivityId();

        if (!isset($this->listComplementaryActivity[$complementaryActivityId])) {
            return null;
        }

        return $this->listComplementaryActivity[$complementaryActivityId];
    }
}
