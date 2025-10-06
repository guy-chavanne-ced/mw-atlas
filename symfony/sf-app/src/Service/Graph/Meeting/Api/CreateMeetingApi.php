<?php

namespace App\Service\Graph\Meeting\Api;

use App\Service\Graph\AbstractGraphApi;
use App\Service\Graph\Meeting\Model\CourseModel;
use Symfony\Component\HttpClient\HttpClient;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Contracts\HttpClient\ResponseInterface;

class CreateMeetingApi extends AbstractGraphApi
{
    public function create(CourseModel $course): ResponseInterface
    {
        $client = HttpClient::create();
        $uri = sprintf('%s/%s/%s', $this->url, $this->userId, 'onlineMeetings');

        return $client->request(Request::METHOD_POST, $uri, [
            'headers' => $this->getHeaders(),
            'json' => $course->jsonSerialize(),
        ]);
    }
}
