<?php

namespace App\Service\Hyperplanning\Model;

class CourseForTeamsLinkModel implements \JsonSerializable
{
    public function __construct(
        private string $hpUid,
        private int $hpWeekNumber,
        private string $teamsLink,
        private string $yearName,
    ) {
    }

    public function getHpUid(): string
    {
        return $this->hpUid;
    }

    public function getHpWeekNumber(): int
    {
        return $this->hpWeekNumber;
    }

    public function getTeamsLink(): string
    {
        return $this->teamsLink;
    }

    public function getYearName(): string
    {
        return $this->yearName;
    }

    public function jsonSerialize(): array
    {
        return [
            'titre' => '',
            'description' => '',
            'sites_internet' => [],
            'delai_publication' => 'Dès le début de la séance',
            'lien_visio' => [
                'libelle' => 'lien visio',
                'url' => $this->teamsLink,
                'commentaire' => ''
            ]
        ];
    }
}
