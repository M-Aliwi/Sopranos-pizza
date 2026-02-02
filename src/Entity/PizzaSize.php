<?php

namespace App\Entity;

use App\Repository\PizzaSizeRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PizzaSizeRepository::class)]
class PizzaSize
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $name = null;

    #[ORM\Column]
    private ?float $priceMultiplier = 1.0;

    #[ORM\Column]
    private ?int $diameter = null;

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

    public function getPriceMultiplier(): ?float
    {
        return $this->priceMultiplier;
    }

    public function setPriceMultiplier(float $priceMultiplier): static
    {
        $this->priceMultiplier = $priceMultiplier;
        return $this;
    }

    public function getDiameter(): ?int
    {
        return $this->diameter;
    }

    public function setDiameter(int $diameter): static
    {
        $this->diameter = $diameter;
        return $this;
    }

    public function __toString(): string
    {
        return $this->name . ' (' . $this->diameter . 'cm)';
    }
} 