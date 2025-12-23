<?php
namespace App\Entity;
use App\Repository\UserRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;

#[ORM\Entity(repositoryClass: UserRepository::class)]
#[ORM\Table(name: '`user`')]
#[ORM\HasLifecycleCallbacks]
class User implements UserInterface, PasswordAuthenticatedUserInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;
    #[ORM\Column(length: 180, unique: true)]
    private ?string $email = null;
    #[ORM\Column]
    private array $roles = [];
    #[ORM\Column]
    private ?string $password = null;
    #[ORM\Column(length: 100)]
    private ?string $firstName = null;
    #[ORM\Column(length: 100)]
    private ?string $lastName = null;
    #[ORM\Column(length: 20, nullable: true)]
    private ?string $phone = null;
    #[ORM\Column]
    private bool $isActive = true;
    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $createdAt = null;
    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $updatedAt = null;
    #[ORM\OneToMany(mappedBy: 'user', targetEntity: Reservation::class)]
    private Collection $reservations;

    public function __construct() { $this->reservations = new ArrayCollection(); }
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

public function getEmail(): ?string
{
    return $this->email;
}

public function setEmail(string $email): static
{
    $this->email = $email;
    return $this;
}

public function getUserIdentifier(): string
{
    return (string) $this->email;
}

public function getRoles(): array
{
    $r = $this->roles;
    $r[] = 'ROLE_USER';

    return array_unique($r);
}

public function setRoles(array $roles): static
{
    $this->roles = $roles;
    return $this;
}

public function getPassword(): string
{
    return $this->password;
}

public function setPassword(string $password): static
{
    $this->password = $password;
    return $this;
}

public function eraseCredentials(): void
{
}

public function getFirstName(): ?string
{
    return $this->firstName;
}

public function setFirstName(string $f): static
{
    $this->firstName = $f;
    return $this;
}

public function getLastName(): ?string
{
    return $this->lastName;
}

public function setLastName(string $l): static
{
    $this->lastName = $l;
    return $this;
}

public function getFullName(): string
{
    return $this->firstName . ' ' . $this->lastName;
}

public function getPhone(): ?string
{
    return $this->phone;
}

public function setPhone(?string $p): static
{
    $this->phone = $p;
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

}
