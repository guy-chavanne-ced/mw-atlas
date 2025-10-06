<?php

namespace App\Service\Learning360\UtilityLink;

use App\Service\Learning360\ApiClient;
use App\Service\Learning360\ApiLogger;

readonly class LinkSynchronizer
{
    public function __construct(
        private LinkProvider $provider,
        private LinkDifferentialCalculator $calculator,
        private ApiClient $api,
        private readonly ?ApiLogger $logger = null
    ) {
    }

    public function synchronize(object $person): void
    {
        $email = urlencode($person->getProfessionalEmail());
        $goalLinks = $this->provider->getLinksFor($person);

        try {
            $data = $this->api->get(endpoint: "customuserlinks?mail=$email");
            $currentLinks = json_decode($data->getContent(), true);
        } catch (\Throwable $exception) {
            $this->logger?->log(sprintf("[LinkSynchronizer::synchronize] %s", $exception->getMessage()));
            return;
        }

        $diff = $this->calculator->diff($currentLinks, $goalLinks);

        foreach ($diff['toAdd'] as $link) {
            try {
                $this->api->post(endpoint: "customuserlinks", payload: [
                    'mail' => $person->getProfessionalEmail(),
                    'type' => $link['type'],
                    'url' => $link['url'],
                ]);
            } catch (\Throwable $exception) {
                $this->logger?->log(sprintf("[LinkSynchronizer::synchronize] ToAdd: %s", $exception->getMessage()));
                continue;
            }
        }

        foreach ($diff['toRemove'] as $link) {
            try {
                $this->api->put(endpoint: "customuserlinks", payload: [
                    'mail' => $person->getProfessionalEmail(),
                    'type' => $link['type'],
                    'update' => [
                        'url' => $link['url'],
                    ],
                ]);
            } catch (\Throwable $exception) {
                $this->logger?->log(sprintf("[LinkSynchronizer::synchronize] ToRemove: %s", $exception->getMessage()));
                continue;
            }
        }

        foreach ($diff['toEdit'] as $link) {
            try {
                $this->api->delete(endpoint: "customuserlinks?mail=$email&type={$link['type']}");
            } catch (\Throwable $exception) {
                $this->logger?->log(sprintf("[LinkSynchronizer::synchronize] ToEdit: %s", $exception->getMessage()));
                continue;
            }
        }
    }
}
