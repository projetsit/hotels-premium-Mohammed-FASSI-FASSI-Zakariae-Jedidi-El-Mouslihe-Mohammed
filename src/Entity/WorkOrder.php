<?php

namespace App\Entity;

use App\Repository\WorkOrderRepository;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\DBAL\Types\Types;

#[ORM\Entity(repositoryClass: WorkOrderRepository::class)]
#[ORM\HasLifecycleCallbacks]
class WorkOrder
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Room::class)]
    #[ORM\JoinColumn(nullable: false)]
    private ?Room $room = null;

    #[ORM\ManyToOne(targetEntity: WorkType::class)]
    #[ORM\JoinColumn(nullable: false)]
    private ?WorkType $workType = null;

    #[ORM\ManyToOne(targetEntity: User::class)]
    private ?User $createdBy = null;

    #[ORM\ManyToOne(targetEntity: User::class)]
    private ?User $assignedTo = null;

    #[ORM\Column(length: 255)]
    private ?string $title = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $description = null;

    #[ORM\Column(length: 20)]
    private string $priority = "medium";

    #[ORM\Column(length: 20)]
    private string $status = "pending";

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $plannedStartDate = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $plannedEndDate = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $actualStartDate = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $actualEndDate = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2, nullable: true)]
    private ?string $estimatedCost = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2, nullable: true)]
    private ?string $actualCost = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $createdAt = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $updatedAt = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $completionNotes = null;

    #[ORM\PrePersist]
    public function prePersist(): void
    {
        $this->createdAt = new \DateTime();
        $this->updatedAt = new \DateTime();
    }

    #[ORM\PreUpdate]
    public function preUpdate(): void
    {
        $this->updatedAt = new \DateTime();
    }
   public function getId(): ?int
{
    return $this->id;
}

public function getRoom(): ?Room
{
    return $this->room;
}

public function setRoom(Room $room): static
{
    $this->room = $room;
    return $this;
}

public function getWorkType(): ?WorkType
{
    return $this->workType;
}

public function setWorkType(WorkType $workType): static
{
    $this->workType = $workType;
    return $this;
}

public function getCreatedBy(): ?User
{
    return $this->createdBy;
}

public function setCreatedBy(?User $createdBy): static
{
    $this->createdBy = $createdBy;
    return $this;
}

public function getAssignedTo(): ?User
{
    return $this->assignedTo;
}

public function setAssignedTo(?User $assignedTo): static
{
    $this->assignedTo = $assignedTo;
    return $this;
}

public function getTitle(): ?string
{
    return $this->title;
}

public function setTitle(string $title): static
{
    $this->title = $title;
    return $this;
}

public function getDescription(): ?string
{
    return $this->description;
}

public function setDescription(?string $description): static
{
    $this->description = $description;
    return $this;
}

public function getPriority(): string
{
    return $this->priority;
}

public function setPriority(string $priority): static
{
    $this->priority = $priority;
    return $this;
}

public function getStatus(): string
{
    return $this->status;
}

public function setStatus(string $status): static
{
    $this->status = $status;
    return $this;
}

public function getPlannedStartDate(): ?\DateTimeInterface
{
    return $this->plannedStartDate;
}

public function setPlannedStartDate(?\DateTimeInterface $plannedStartDate): static
{
    $this->plannedStartDate = $plannedStartDate;
    return $this;
}

public function getPlannedEndDate(): ?\DateTimeInterface
{
    return $this->plannedEndDate;
}

public function setPlannedEndDate(?\DateTimeInterface $plannedEndDate): static
{
    $this->plannedEndDate = $plannedEndDate;
    return $this;
}

public function getActualStartDate(): ?\DateTimeInterface
{
    return $this->actualStartDate;
}

public function setActualStartDate(?\DateTimeInterface $actualStartDate): static
{
    $this->actualStartDate = $actualStartDate;
    return $this;
}

public function getActualEndDate(): ?\DateTimeInterface
{
    return $this->actualEndDate;
}

public function setActualEndDate(?\DateTimeInterface $actualEndDate): static
{
    $this->actualEndDate = $actualEndDate;
    return $this;
}

public function getEstimatedCost(): ?string
{
    return $this->estimatedCost;
}

public function setEstimatedCost(?string $estimatedCost): static
{
    $this->estimatedCost = $estimatedCost;
    return $this;
}

public function getActualCost(): ?string
{
    return $this->actualCost;
}

public function setActualCost(?string $actualCost): static
{
    $this->actualCost = $actualCost;
    return $this;
}

public function getCompletionNotes(): ?string
{
    return $this->completionNotes;
}

public function setCompletionNotes(?string $completionNotes): static
{
    $this->completionNotes = $completionNotes;
    return $this;
}

public function getCreatedAt(): ?\DateTimeInterface
{
    return $this->createdAt;
}

public function setCreatedAt(\DateTimeInterface $createdAt): static
{
    $this->createdAt = $createdAt;
    return $this;
}

public function getUpdatedAt(): ?\DateTimeInterface
{
    return $this->updatedAt;
}

public function setUpdatedAt(\DateTimeInterface $updatedAt): static
{
    $this->updatedAt = $updatedAt;
    return $this;
}

public function isDelayed(): bool
{
    return $this->status !== 'completed'
        && $this->plannedEndDate !== null
        && $this->plannedEndDate < new \DateTime();
}

}
