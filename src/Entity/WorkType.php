<?php
namespace App\Entity;
use App\Repository\WorkTypeRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: WorkTypeRepository::class)]
class WorkType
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
    private string $category = 'maintenance';
    #[ORM\Column(length: 20)]
    private string $defaultPriority = 'medium';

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

public function getCategory(): string
{
    return $this->category;
}

public function setCategory(string $c): static
{
    $this->category = $c;
    return $this;
}

public function getDefaultPriority(): string
{
    return $this->defaultPriority;
}

public function setDefaultPriority(string $p): static
{
    $this->defaultPriority = $p;
    return $this;
}

}
