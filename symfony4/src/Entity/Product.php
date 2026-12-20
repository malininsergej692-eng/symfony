<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity]
#[ORM\Table(name: 'products')]
class Product
{
    // Идентификатор товара создаёт база данных.
    #[ORM\Id, ORM\GeneratedValue, ORM\Column]
    private ?int $id = null;

    // Основные данные товара хранятся в отдельных полях.
    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: 'Укажите название товара.')]
    private string $name = '';

    #[ORM\Column(type: 'text')]
    private string $description = '';

    #[ORM\Column(type: 'decimal', precision: 10, scale: 2)]
    #[Assert\PositiveOrZero(message: 'Цена не может быть отрицательной.')]
    private string $price = '0.00';

    #[ORM\Column(type: 'decimal', precision: 10, scale: 3)]
    #[Assert\PositiveOrZero(message: 'Вес не может быть отрицательным.')]
    private string $weight = '0.000';

    // Каждый товар относится к одному складу.
    #[ORM\ManyToOne(targetEntity: Warehouse::class, inversedBy: 'products')]
    #[ORM\JoinColumn(nullable: false)]
    #[Assert\NotNull(message: 'Выберите склад.')]
    private ?Warehouse $warehouse = null;

    // Методы чтения и изменения используются Doctrine и формами.
    public function getId(): ?int { return $this->id; }
    public function getName(): string { return $this->name; }
    public function setName(string $name): static { $this->name = $name; return $this; }
    public function getDescription(): string { return $this->description; }
    public function setDescription(string $description): static { $this->description = $description; return $this; }
    public function getPrice(): string { return $this->price; }
    public function setPrice(string $price): static { $this->price = $price; return $this; }
    public function getWeight(): string { return $this->weight; }
    public function setWeight(string $weight): static { $this->weight = $weight; return $this; }
    public function getWarehouse(): ?Warehouse { return $this->warehouse; }
    public function setWarehouse(?Warehouse $warehouse): static { $this->warehouse = $warehouse; return $this; }
}
