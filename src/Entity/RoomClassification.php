<?php
namespace App\Entity;
use App\Repository\RoomClassificationRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: RoomClassificationRepository::class)]
class RoomClassification
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;
    #[ORM\Column(length: 100)]
    private ?string $name = null;
    #[ORM\Column(length: 20)]
    private ?string $code = null;
    #[ORM\Column(length: 50)]
    private ?string $bedType = null;
    #[ORM\Column]
    private int $maxOccupancy = 2;
    #[ORM\Column(nullable: true)]
    private ?int $roomSize = null;
    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    private ?string $basePrice = null;

    public function getId(): ?int
{
    return $this->id;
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

public function getCode(): ?string
{
    return $this->code;
}

public function setCode(string $c): static
{
    $this->code = $c;
    return $this;
}

public function getBedType(): ?string
{
    return $this->bedType;
}

public function setBedType(string $b): static
{
    $this->bedType = $b;
    return $this;
}

public function getMaxOccupancy(): int
{
    return $this->maxOccupancy;
}

public function setMaxOccupancy(int $m): static
{
    $this->maxOccupancy = $m;
    return $this;
}

public function getRoomSize(): ?int
{
    return $this->roomSize;
}

public function setRoomSize(?int $r): static
{
    $this->roomSize = $r;
    return $this;
}

public function getBasePrice(): ?string
{
    return $this->basePrice;
}

public function setBasePrice(string $b): static
{
    $this->basePrice = $b;
    return $this;
}

}
