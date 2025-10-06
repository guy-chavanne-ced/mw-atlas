<?php

namespace App\Service\Learning360\UtilityLink;

use App\Entity\Student;
use App\Entity\Teacher;

readonly class LinkProvider
{
    public function getLinksFor(object $person): array
    {
        return match (true) {
            $person instanceof Student => $this->getStudentLinks($person),
            $person instanceof Teacher => $this->getTeacherLinks($person),
            default => []
        };
    }

    private function getStudentLinks(Student $student): array
    {
        return [
            ['type' => 'URL_WS_Absence', 'url' => $student->getAbsenceUrl() ?? 'Error'],
            ['type' => 'URL_WS_Certif', 'url' => $student->getCertificateUrl() ?? 'Error'],
            ['type' => 'URL_WS_Convention', 'url' => $student->getAgreementUrl() ?? 'Error'],
            ['type' => 'URL_WS_EdT', 'url' => $student->getPlanningUrl() ?? 'Error'],
            ['type' => 'MAILBOX', 'url' => 'TODO'],
        ];
    }

    private function getTeacherLinks(Teacher $teacher): array
    {
        return [
            ['type' => 'URL_WS_EdT', 'url' => $teacher->getPlanningUrl() ?? 'Error'],
            ['type' => 'MAILBOX', 'url' => 'TODO'],
        ];
    }
}
