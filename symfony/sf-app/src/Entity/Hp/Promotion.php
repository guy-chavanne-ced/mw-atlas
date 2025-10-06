<?php

namespace App\Entity\Hp;

use App\Entity\Igor\ClassGroup;
use App\Entity\Learning360Promotion;
use App\Entity\Year;
use App\Interface\InterfaceHpPartition;
use App\Interface\InterfaceHpPromotion;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use PHPUnit\Util\Exception;

#[ORM\Entity]
class Promotion extends ClassGroup implements InterfaceHpPromotion, InterfaceHpPartition
{
    #[ORM\OneToMany(mappedBy: 'promotion', targetEntity: LogHpSoap::class)]
    private Collection $logsHpSoap;

    #[ORM\OneToMany(
        mappedBy: 'promotion',
        targetEntity: HpPromotion::class,
        cascade: ['persist', 'remove'],
        orphanRemoval: true
    )]
    private Collection $hpObjects;

    #[ORM\OneToMany(
        mappedBy: 'promotion',
        targetEntity: HpPartition::class,
        cascade: ['persist', 'remove'],
        orphanRemoval: true
    )]
    private Collection $hpPartitions;

    #[ORM\OneToOne(mappedBy: 'promotion', cascade: ['persist', 'remove'])]
    private ?Learning360Promotion $learning360Promotion = null;

    public function __construct()
    {
        parent::__construct();
        $this->logsHpSoap = new ArrayCollection();
        $this->hpObjects = new ArrayCollection();
        $this->hpPartitions = new ArrayCollection();
    }

    public function getHpName(): ?string
    {
        if ('SELON ACTION' !== strtoupper($this->getActionProduction()->getIgorLongName()) ?: '') {
            return trim(substr($this->getActionProduction()->getIgorLongName(), 0, 65));
        } elseif ('SELON ACTION' !== strtoupper($this->getActionProduction()->getIgorShortName()) ?: '') {
            return trim(substr($this->getActionProduction()->getIgorShortName(), 0, 65));
        }
        throw new Exception('SELON_ACTION_ERROR');
    }

    public function getHpLongName(): ?string
    {
        $apName = null;
        if ('SELON ACTION' !== strtoupper($this->getActionProduction()->getIgorLongName()) ?: '') {
            $apName = trim($this->getActionProduction()->getIgorLongName());
        } elseif ('SELON ACTION' !== strtoupper($this->getActionProduction()->getIgorShortName()) ?: '') {
            $apName = trim($this->getActionProduction()->getIgorShortName());
        }

        if ($apName) {
            $longName = vsprintf("%s - %s - %s%s", [
                $this->getActionProduction()->getTrainingPeriod()?->getCode() ?: 'pfCodeEmpty',
                $this->getCodeModule(),
                $apName,
                $apName == $this->getIgorName() ? '' : ' - ' . $this->getIgorName(),
            ]);

            return substr($longName, 0, 150);
        } else {
            throw new Exception('SELON_ACTION_ERROR');
        }
    }

    public function getHpCode(): string
    {
        if ($this->getActionProduction()->getActionProductionCode() && $this->getGroupNumber()) {
            return $this->getActionProduction()->getActionProductionCode() . '/' . $this->getGroupNumber();
        }
        return '';
    }

    public function getHpIdentifier(): string
    {
        return $this->getIgorUid();
    }

    public function getHpPartitionName(): string
    {
        return 'GP';
    }

    public function getSchoolYear(): string
    {
        $start = (int)('20' . substr($this->getActionProduction()->getActionProductionCode(), 0, 2));
        $stop = $start + 1;
        return $start . ' - ' . $stop;
    }

    /**
     * @return Collection<int, LogHpSoap>
     */
    public function getLogsHpSoap(): Collection
    {
        return $this->logsHpSoap;
    }

    public function addLogHpSoap(LogHpSoap $logHpSoap): static
    {
        if (!$this->logsHpSoap->contains($logHpSoap)) {
            $this->logsHpSoap->add($logHpSoap);
            $logHpSoap->setPromotion($this);
        }

        return $this;
    }

    public function removeLogHpSoap(LogHpSoap $logHpSoap): static
    {
        if ($this->logsHpSoap->removeElement($logHpSoap)) {
            // set the owning side to null (unless already changed)
            if ($logHpSoap->getPromotion() === $this) {
                $logHpSoap->setPromotion(null);
            }
        }

        return $this;
    }

    public function getActiveHpObjects(): ?Collection
    {
        return $this->hpObjects->filter(
            fn(HpPromotion $hpObject) => $hpObject->getYear()->getIsActive()
        ) ?: null;
    }

    public function getHpObject(Year $year): ?HpPromotion
    {
        return $this->hpObjects->filter(
            fn(HpPromotion $hpObject) => $hpObject->getYear() === $year
        )->first() ?: null;
    }

    public function addHpObject(HpPromotion $hpPromotion): static
    {
        if (!$this->hpObjects->contains($hpPromotion)) {
            $this->hpObjects->add($hpPromotion);
            $hpPromotion->setPromotion($this);
        }

        return $this;
    }

    public function isInHp(Year $year): bool
    {
        return $this->hpObjects->exists(
            fn($key, HpPromotion $hpPromotion) => $hpPromotion->getYear() === $year && $hpPromotion->getHpUid()
        );
    }

    public function getHpUid(Year $year): ?string
    {
        return $this->getHpObject($year)?->getHpUid();
    }

    public function getHpPartition(Year $year): ?HpPartition
    {
        return $this->hpPartitions->filter(
            fn(HpPartition $hpObject) => $hpObject->getYear() === $year
        )->first() ?: null;
    }

    public function addHpPartition(HpPartition $hpPartition): static
    {
        if (!$this->hpPartitions->contains($hpPartition)) {
            $this->hpPartitions->add($hpPartition);
            $hpPartition->setPromotion($this);
        }

        return $this;
    }

    public function getLearning360Object(): ?Learning360Promotion
    {
        return $this->learning360Promotion;
    }

    public function setLearning360Object(?Learning360Promotion $learning360Promotion): static
    {
        // unset the owning side of the relation if necessary
        if ($learning360Promotion === null && $this->learning360Promotion !== null) {
            $this->learning360Promotion->setPromotion(null);
        }

        // set the owning side of the relation if necessary
        if ($learning360Promotion !== null && $learning360Promotion->getPromotion() !== $this) {
            $learning360Promotion->setPromotion($this);
        }

        $this->learning360Promotion = $learning360Promotion;

        return $this;
    }

    public function getIdParent(): string
    {
        return $this->getActionProduction()->getTrainingPeriod()->getLearning360Object()->getLearning360Uid();
    }
}
