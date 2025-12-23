<?php
namespace App\Entity;
use App\Repository\ServiceRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ServiceRepository::class)]
#[ORM\HasLifecycleCallbacks]
class Service
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;
    #[ORM\ManyToOne(inversedBy: 'services')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Hotel $hotel = null;
    #[ORM\Column(length: 100)]
    private ?string $name = null;
    #[ORM\Column(length: 20)]
    private string $type = 'floor';
    #[ORM\Column(nullable: true)]
    private ?int $floorNumber = null;
    #[ORM\Column]
    private bool $isActive = true;
    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $createdAt = null;
    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $updatedAt = null;
    #[ORM\OneToMany(mappedBy: 'service', targetEntity: Room::class)]
    private Collection $rooms;

    public function __construct() { $this->rooms = new ArrayCollection(); }
    #[ORM\PrePersist]
    public function prePersist(): void { $this->createdAt = new \DateTime(); $this->updatedAt = new \DateTime(); }
    #[ORM\PreUpdate]
    public function preUpdate(): void
{
    $this->updatedAt = new \DateTime();
}

public function getId(): ?int
{
    return $this->id;
}

public function getHotel(): ?Hotel
{
    return $this->hotel;
}

public function setHotel(?Hotel $h): static
{
    $this->hotel = $h;
    return $this;
}

public function getName(): ?string
{
    return $this->name;
}

public function setName(string $n): static
{
    $this->name = $n;
    return $this;
}

public function getType(): string
{
    return $this->type;
}

public function setType(string $t): static
{
    $this->type = $t;
    return $this;
}

public function getFloorNumber(): ?int
{
    return $this->floorNumber;
}

public function setFloorNumber(?int $f): static
{
    $this->floorNumber = $f;
    return $this;
}

public function isActive(): bool
{
    return $this->isActive;
}

public function setIsActive(bool $a): static
{
    $this->isActive = $a;
    return $this;
}

public function getCreatedAt(): ?\DateTimeInterface
{
    return $this->createdAt;
}

public function getUpdatedAt(): ?\DateTimeInterface
{
    return $this->updatedAt;
}

public function getRooms(): Collection
{
    return $this->rooms;
}

}
