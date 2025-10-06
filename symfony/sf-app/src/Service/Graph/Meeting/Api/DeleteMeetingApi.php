<?php

namespace App\Service\Graph\Meeting\Api;

use App\Service\Graph\AbstractGraphApi;
use Symfony\Component\HttpClient\HttpClient;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Contracts\HttpClient\ResponseInterface;

class DeleteMeetingApi extends AbstractGraphApi
{
    public function delete(string $meetingId): ResponseInterface
    {
        $client = HttpClient::create();
        $uri = sprintf('%s/%s/%s/%s', $this->url, $this->userId, 'onlineMeetings', $meetingId);

        return $client->request(Request::METHOD_DELETE, $uri, [
            'headers' => $this->getHeaders(),
        ]);
    }
}
