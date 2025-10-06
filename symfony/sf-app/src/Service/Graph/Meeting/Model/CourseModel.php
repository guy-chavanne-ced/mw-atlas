<?php

namespace App\Service\Graph\Meeting\Model;

class CourseModel implements \JsonSerializable
{
    public function __construct(
        private int $id,
        private \DateTimeInterface $startAt,
        private \DateTimeInterface $stopAt,
        private string $subject,
        private ?string $emailParticipant
    ) {
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getStartAt(): \DateTimeInterface
    {
        return $this->startAt;
    }

    public function getStopAt(): \DateTimeInterface
    {
        return $this->stopAt;
    }

    public function getSubject(): string
    {
        return $this->subject;
    }

    public function getEmailParticipant(): string
    {
        return $this->emailParticipant;
    }

    public function jsonSerialize(): array
    {
        $attendees = [];

        if (null !== $this->emailParticipant) {
            $attendees = [
                [
                    'upn' => $this->emailParticipant,
                    'role' => 'presenter',
                ],
            ];
        }

        return [
            'startDateTime' => $this->startAt->format('Y-m-d\TH:i:sP'),
            'endDateTime' => $this->stopAt->format('Y-m-d\TH:i:sP'),
            'subject' => $this->subject,
            'allowedPresenters' => 'roleIsPresenter',
            'participants' => [
                'attendees' => $attendees,
            ],
        ];
    }
}
