<?php

namespace App\Entity\Hp;

use App\Entity\Igor\ClassGroup;
use App\Entity\Learning360Td;
use App\Entity\Year;
use App\Interface\InterfaceHpTd;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use PHPUnit\Util\Exception;

#[ORM\Entity]
class Td extends ClassGroup implements InterfaceHpTd
{
    #[ORM\OneToMany(mappedBy: 'td', targetEntity: LogHpSoap::class)]
    private Collection $logsHpSoap;

    #[ORM\OneToMany(
        mappedBy: 'td',
        targetEntity: HpTd::class,
        cascade: ['persist', 'remove'],
        orphanRemoval: true
    )]
    private Collection $hpObjects;

    #[ORM\OneToOne(mappedBy: 'Td', cascade: ['persist', 'remove'])]
    private ?Learning360Td $learning360Td = null;

    public function __construct()
    {
        parent::__construct();
        $this->logsHpSoap = new ArrayCollection();
        $this->hpObjects = new ArrayCollection();
    }

    public function getPartitionUid(Year $year): ?string
    {
        return $this->getActionProduction()->getPromotion()?->getHpPartition($year)?->getHpUid();
    }

    public function getHpName(): string
    {
        return trim($this->getIgorName());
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
            $longName = vsprintf("%s - %s - %s - %s", [
                $this->getActionProduction()->getTrainingPeriod()?->getCode() ?: 'pfCodeEmpty',
                $this->getCodeModule(),
                $apName,
                $this->getIgorName(),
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
            $logHpSoap->setTd($this);
        }

        return $this;
    }

    public function removeLogHpSoap(LogHpSoap $logHpSoap): static
    {
        if ($this->logsHpSoap->removeElement($logHpSoap)) {
            // set the owning side to null (unless already changed)
            if ($logHpSoap->getTd() === $this) {
                $logHpSoap->setTd(null);
            }
        }

        return $this;
    }

    public function getActiveHpObjects(): ?Collection
    {
        return $this->hpObjects->filter(
            fn(HpTd $hpObject) => $hpObject->getYear()->getIsActive()
        ) ?: null;
    }

    public function getHpObject(Year $year): ?HpTd
    {
        return $this->hpObjects->filter(
            fn(HpTd $hpObject) => $hpObject->getYear() === $year
        )->first() ?: null;
    }

    public function addHpObject(HpTd $hpTd): static
    {
        if (!$this->hpObjects->contains($hpTd)) {
            $this->hpObjects->add($hpTd);
            $hpTd->setTd($this);
        }

        return $this;
    }

    public function isInHp(Year $year): bool
    {
        return $this->hpObjects->exists(
            fn($key, HpTd $hpTd) => $hpTd->getYear() === $year && $hpTd->getHpUid()
        );
    }

    public function getHpUid(Year $year): ?string
    {
        return $this->getHpObject($year)?->getHpUid();
    }

    public function getLearning360Object(): ?Learning360Td
    {
        return $this->learning360Td;
    }

    public function setLearning360Object(?Learning360Td $learning360Td): static
    {
        // unset the owning side of the relation if necessary
        if ($learning360Td === null && $this->learning360Td !== null) {
            $this->learning360Td->setTd(null);
        }

        // set the owning side of the relation if necessary
        if ($learning360Td !== null && $learning360Td->getTd() !== $this) {
            $learning360Td->setTd($this);
        }

        $this->learning360Td = $learning360Td;

        return $this;
    }
}
