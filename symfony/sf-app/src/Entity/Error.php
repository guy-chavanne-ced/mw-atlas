<?php

namespace App\Entity;

use App\Entity\Igor\Course;
use App\Repository\ErrorRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity(repositoryClass: ErrorRepository::class)]
class Error
{
    #[Groups(['courses:errors:read'])]
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

//    #[Groups(['courses:errors:read'])]
    #[ORM\Column(length: 255)]
    private ?string $label = null;

    #[ORM\ManyToMany(targetEntity: Course::class, mappedBy: 'Errors')]
    private Collection $courses;

//    #[Groups(['courses:errors:read'])]
    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $solution = null;

    #[ORM\OneToMany(mappedBy: 'error', targetEntity: CourseError::class, orphanRemoval: true)]
    private Collection $courseErrors;

    public function __construct()
    {
        $this->courses = new ArrayCollection();
        $this->courseErrors = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): void
    {
        $this->id = $id;
    }

    public function getLabel(): ?string
    {
        return $this->label;
    }

    public function setLabel(string $label): static
    {
        $this->label = $label;

        return $this;
    }

    public function getSolution(): ?string
    {
        return $this->solution;
    }

    public function setSolution(?string $solution): static
    {
        $this->solution = $solution;

        return $this;
    }

    /**
     * @return Collection<int, Course>
     */
    public function getCourses(): Collection
    {
        return $this->courses;
    }

    public function addCourse(Course $course): static
    {
        if (!$this->courses->contains($course)) {
            $this->courses->add($course);
            $course->addError($this);
        }

        return $this;
    }

    public function removeCourse(Course $course): static
    {
        if ($this->courses->removeElement($course)) {
            $course->removeError($this);
        }

        return $this;
    }

    /**
     * @return Collection<int, CourseError>
     */
    public function getCourseErrors(): Collection
    {
        return $this->courseErrors;
    }

    public function addCourseError(CourseError $courseError): static
    {
        if (!$this->courseErrors->contains($courseError)) {
            $this->courseErrors->add($courseError);
            $courseError->setError($this);
        }

        return $this;
    }

    public function removeCourseError(CourseError $courseError): static
    {
        if ($this->courseErrors->removeElement($courseError)) {
            // set the owning side to null (unless already changed)
            if ($courseError->getError() === $this) {
                $courseError->setError(null);
            }
        }

        return $this;
    }
}
