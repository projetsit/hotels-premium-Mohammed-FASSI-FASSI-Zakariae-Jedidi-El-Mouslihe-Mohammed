<?php
namespace App\Entity;
use App\Repository\HotelRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: HotelRepository::class)]
#[ORM\HasLifecycleCallbacks]
class Hotel
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;
    #[ORM\Column(length: 255)]
    private ?string $name = null;
    #[ORM\Column(type: Types::TEXT)]
    private ?string $address = null;
    #[ORM\Column(length: 100)]
    private ?string $city = null;
    #[ORM\Column(length: 100)]
    private ?string $country = null;
    #[ORM\Column(length: 20)]
    private ?string $postalCode = null;
    #[ORM\Column(length: 20)]
    private ?string $phone = null;
    #[ORM\Column(length: 255)]
    private ?string $email = null;
    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $description = null;
    #[ORM\Column(type: Types::SMALLINT)]
    private int $stars = 3;
    #[ORM\Column]
    private bool $isActive = true;
    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $createdAt = null;
    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $updatedAt = null;
    #[ORM\OneToMany(mappedBy: 'hotel', targetEntity: Service::class, orphanRemoval: true)]
    private Collection $services;
    #[ORM\OneToMany(mappedBy: 'hotel', targetEntity: Room::class, orphanRemoval: true)]
    private Collection $rooms;

    public function __construct() { $this->services = new ArrayCollection(); $this->rooms = new ArrayCollection(); }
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

public function getName(): ?string
{
    return $this->name;
}

public function setName(string $name): static
{
    $this->name = $name;
    return $this;
}

public function getAddress(): ?string
{
    return $this->address;
}

public function setAddress(string $address): static
{
    $this->address = $address;
    return $this;
}

public function getCity(): ?string
{
    return $this->city;
}

public function setCity(string $city): static
{
    $this->city = $city;
    return $this;
}

public function getCountry(): ?string
{
    return $this->country;
}

public function setCountry(string $country): static
{
    $this->country = $country;
    return $this;
}

public function getPostalCode(): ?string
{
    return $this->postalCode;
}

public function setPostalCode(string $postalCode): static
{
    $this->postalCode = $postalCode;
    return $this;
}

public function getPhone(): ?string
{
    return $this->phone;
}

public function setPhone(string $phone): static
{
    $this->phone = $phone;
    return $this;
}

public function getEmail(): ?string
{
    return $this->email;
}

public function setEmail(string $email): static
{
    $this->email = $email;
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

public function getStars(): int
{
    return $this->stars;
}

public function setStars(int $stars): static
{
    $this->stars = $stars;
    return $this;
}

public function isActive(): bool
{
    return $this->isActive;
}

public function setIsActive(bool $isActive): static
{
    $this->isActive = $isActive;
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

public function getServices(): Collection
{
    return $this->services;
}

public function getRooms(): Collection
{
    return $this->rooms;
}

public function getRoomCount(): int
{
    return $this->rooms->count();
}

public function getAvailableRooms(): int
{
    return $this->rooms
        ->filter(fn ($room) => $room->getStatus() === 'available')
        ->count();
}

public function getOccupiedRooms(): int
{
    return $this->rooms
        ->filter(fn ($room) => $room->getStatus() === 'occupied')
        ->count();
}

}
