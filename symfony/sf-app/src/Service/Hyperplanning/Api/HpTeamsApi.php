<?php

namespace App\Service\Hyperplanning\Api;

use App\Service\Hyperplanning\HpParameters;
use App\Service\Hyperplanning\Model\CourseForTeamsLinkModel;
use App\Service\Hyperplanning\Model\HpYearParametersModel;
use Symfony\Component\HttpClient\HttpClient;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Contracts\HttpClient\ResponseInterface;

class HpTeamsApi
{
    public function __construct(
        private readonly HpParameters $hpParameters
    ) {
    }

    public function updateTeamsLink(CourseForTeamsLinkModel $course): ResponseInterface
    {
        $client = HttpClient::create();
        $hpYearParameters = $this->hpParameters->getParametersByYearName($course->getYearName());

        return $client->request(
            Request::METHOD_POST,
            $this->getUrl($hpYearParameters, $course),
            [
                'auth_basic' => [$hpYearParameters->getLogin(), $hpYearParameters->getPassword()],
                'headers' => ['Content-Type' => 'application/json'],
                'body' => \json_encode($course->jsonSerialize()),
            ],
        );
    }

    private function getUrl(HpYearParametersModel $hpYearParameters, CourseForTeamsLinkModel $course): string
    {
        return \sprintf(
            '%s/%s/%s/contenus?semaine=%s',
            $hpYearParameters->getHost(),
            $hpYearParameters->getHpCourse(),
            $course->getHpUid(),
            $course->getHpWeekNumber()
        );
    }
}
