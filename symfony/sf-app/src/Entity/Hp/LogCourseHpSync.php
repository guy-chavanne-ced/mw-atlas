<?php

namespace App\Entity\Hp;

use App\Entity\Igor\Course;
use App\Entity\Igor\LogCourseIgorSync;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\HasLifecycleCallbacks]
class LogCourseHpSync
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $payload = null;

    #[ORM\Column(length: 255)]
    private ?string $action = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\ManyToOne(cascade: ['persist'], inversedBy: 'logsCourseHpSync')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Course $course = null;

    #[ORM\OneToMany(mappedBy: 'logCourseHpSync', targetEntity: LogCourseIgorSync::class)]
    private Collection $logsCourseIgorSync;

    #[ORM\OneToOne(cascade: ['persist', 'remove'])]
    private ?LogCourseIgorSync $lastLogCourseIgorSync = null;

    public function __construct()
    {
        $this->logsCourseIgorSync = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getPayload(): ?string
    {
        return $this->payload;
    }

    public function setPayload(string $payload): static
    {
        $this->payload = $payload;

        return $this;
    }

    public function getAction(): ?string
    {
        return $this->action;
    }

    public function setAction(string $action): static
    {
        $this->action = $action;

        return $this;
    }

    public function getCreatedAt(): ?\DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function setCreatedAt(\DateTimeImmutable $createdAt): static
    {
        $this->createdAt = $createdAt;

        return $this;
    }

    #[ORM\PrePersist]
    public function onPrePersist(): void
    {
        $this->createdAt = new \DateTimeImmutable("now");
    }

    public function getCourse(): ?Course
    {
        return $this->course;
    }

    public function setCourse(?Course $course): static
    {
        $this->course = $course;

        return $this;
    }

    /**
     * @return Collection<int, LogCourseIgorSync>
     */
    public function getLogsCourseIgorSync(): Collection
    {
        return $this->logsCourseIgorSync;
    }

    public function addLogsCourseIgorSync(LogCourseIgorSync $logsCourseIgorSync): static
    {
        $this->setLastLogCourseIgorSync($logsCourseIgorSync);

        if (!$this->logsCourseIgorSync->contains($logsCourseIgorSync)) {
            $this->logsCourseIgorSync->add($logsCourseIgorSync);
            $logsCourseIgorSync->setLogCourseHpSync($this);
        }

        return $this;
    }

    public function removeLogsCourseIgorSync(LogCourseIgorSync $logsCourseIgorSync): static
    {
        if ($this->logsCourseIgorSync->removeElement($logsCourseIgorSync)) {
            // set the owning side to null (unless already changed)
            if ($logsCourseIgorSync->getLogCourseHpSync() === $this) {
                $logsCourseIgorSync->setLogCourseHpSync(null);
            }
        }

        return $this;
    }

    public function getLastLogCourseIgorSync(): ?LogCourseIgorSync
    {
        return $this->lastLogCourseIgorSync;
    }

    public function setLastLogCourseIgorSync(?LogCourseIgorSync $lastLogCourseIgorSync): static
    {
        $this->lastLogCourseIgorSync = $lastLogCourseIgorSync;

        return $this;
    }
}
