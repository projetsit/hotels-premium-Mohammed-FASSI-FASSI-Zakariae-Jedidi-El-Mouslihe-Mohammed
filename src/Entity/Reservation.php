<?php
namespace App\Entity;
use App\Repository\ReservationRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ReservationRepository::class)]
#[ORM\HasLifecycleCallbacks]
class Reservation
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;
    #[ORM\ManyToOne(inversedBy: 'reservations')]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $user = null;
    #[ORM\ManyToOne(inversedBy: 'reservations')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Room $room = null;
    #[ORM\Column(length: 50, unique: true)]
    private ?string $reservationNumber = null;
    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTimeInterface $checkInDate = null;
    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTimeInterface $checkOutDate = null;
    #[ORM\Column]
    private int $numberOfGuests = 1;
    #[ORM\Column(length: 20)]
    private string $status = 'pending';
    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    private ?string $totalPrice = null;
    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $cancellationReason = null;
    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $createdAt = null;
    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $updatedAt = null;

    #[ORM\PrePersist]
    public function prePersist(): void { 
        $this->createdAt = new \DateTime(); 
        $this->updatedAt = new \DateTime(); 
        if (!$this->reservationNumber) { $this->reservationNumber = 'RES'.date('Ymd').strtoupper(substr(md5(uniqid()), 0, 6)); }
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

public function getUser(): ?User
{
    return $this->user;
}

public function setUser(?User $user): static
{
    $this->user = $user;
    return $this;
}

public function getRoom(): ?Room
{
    return $this->room;
}

public function setRoom(?Room $room): static
{
    $this->room = $room;
    return $this;
}

public function getReservationNumber(): ?string
{
    return $this->reservationNumber;
}

public function setReservationNumber(string $reservationNumber): static
{
    $this->reservationNumber = $reservationNumber;
    return $this;
}

public function getCheckInDate(): ?\DateTimeInterface
{
    return $this->checkInDate;
}

public function setCheckInDate(\DateTimeInterface $checkInDate): static
{
    $this->checkInDate = $checkInDate;
    return $this;
}

public function getCheckOutDate(): ?\DateTimeInterface
{
    return $this->checkOutDate;
}

public function setCheckOutDate(\DateTimeInterface $checkOutDate): static
{
    $this->checkOutDate = $checkOutDate;
    return $this;
}

public function getNumberOfGuests(): int
{
    return $this->numberOfGuests;
}

public function setNumberOfGuests(int $numberOfGuests): static
{
    $this->numberOfGuests = $numberOfGuests;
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

public function getTotalPrice(): ?string
{
    return $this->totalPrice;
}

public function setTotalPrice(string $totalPrice): static
{
    $this->totalPrice = $totalPrice;
    return $this;
}

public function getCancellationReason(): ?string
{
    return $this->cancellationReason;
}

public function setCancellationReason(?string $cancellationReason): static
{
    $this->cancellationReason = $cancellationReason;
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

public function getNights(): int
{
    return $this->checkInDate && $this->checkOutDate
        ? $this->checkInDate->diff($this->checkOutDate)->days
        : 0;
}

public function isCancellable(): bool
{
    return in_array($this->status, ['pending', 'confirmed'], true)
        && $this->checkInDate > new \DateTime();
}

public function cancel(?string $reason = null): void
{
    $this->status = 'cancelled';
    $this->cancellationReason = $reason;
}

}
