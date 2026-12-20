<?php

namespace App\Entity;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity]
#[ORM\Table(name: 'warehouses')]
class Warehouse
{
    // Идентификатор склада создаёт база данных.
    #[ORM\Id, ORM\GeneratedValue, ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank]
    private string $name = '';

    #[ORM\Column(length: 500)]
    #[Assert\NotBlank]
    private string $address = '';

    // Список товаров, которые относятся к этому складу.
    #[ORM\OneToMany(mappedBy: 'warehouse', targetEntity: Product::class)]
    private Collection $products;

    // Doctrine ожидает коллекцию даже у нового склада без товаров.
    public function __construct() { $this->products = new ArrayCollection(); }
    public function getId(): ?int { return $this->id; }
    public function getName(): string { return $this->name; }
    public function setName(string $name): static { $this->name = $name; return $this; }
    public function getAddress(): string { return $this->address; }
    public function setAddress(string $address): static { $this->address = $address; return $this; }
    public function getProducts(): Collection { return $this->products; }
}
