<?php
namespace App\Entity;
use App\Repository\RoomRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: RoomRepository::class)]
#[ORM\HasLifecycleCallbacks]
class Room
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;
    #[ORM\ManyToOne(inversedBy: 'rooms')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Hotel $hotel = null;
    #[ORM\ManyToOne(inversedBy: 'rooms')]
    private ?Service $service = null;
    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?RoomClassification $classification = null;
    #[ORM\Column(length: 20)]
    private ?string $roomNumber = null;
    #[ORM\Column(nullable: true)]
    private ?int $floor = null;
    #[ORM\Column(length: 20)]
    private string $status = 'available';
    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    private ?string $pricePerNight = null;
    #[ORM\Column]
    private bool $isActive = true;
    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $createdAt = null;
    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $updatedAt = null;
    #[ORM\OneToMany(mappedBy: 'room', targetEntity: Reservation::class)]
    private Collection $reservations;
    #[ORM\OneToMany(mappedBy: 'room', targetEntity: WorkOrder::class)]
    private Collection $workOrders;

    public function __construct() { $this->reservations = new ArrayCollection(); $this->workOrders = new ArrayCollection(); }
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

public function getService(): ?Service
{
    return $this->service;
}

public function setService(?Service $s): static
{
    $this->service = $s;
    return $this;
}

public function getClassification(): ?RoomClassification
{
    return $this->classification;
}

public function setClassification(?RoomClassification $c): static
{
    $this->classification = $c;
    return $this;
}

public function getRoomNumber(): ?string
{
    return $this->roomNumber;
}

public function setRoomNumber(string $r): static
{
    $this->roomNumber = $r;
    return $this;
}

public function getFloor(): ?int
{
    return $this->floor;
}

public function setFloor(?int $f): static
{
    $this->floor = $f;
    return $this;
}

public function getStatus(): string
{
    return $this->status;
}

public function setStatus(string $s): static
{
    $this->status = $s;
    return $this;
}

public function getPricePerNight(): ?string
{
    return $this->pricePerNight;
}

public function setPricePerNight(string $p): static
{
    $this->pricePerNight = $p;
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

public function getReservations(): Collection
{
    return $this->reservations;
}

public function getWorkOrders(): Collection
{
    return $this->workOrders;
}

}
