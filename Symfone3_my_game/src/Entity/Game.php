<?php

namespace App\Entity;

use App\Repository\GameRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: GameRepository::class)]
class Game
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    // Название игры
    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: 'Введите название')]
    #[Assert\Length(min: 2, max: 255, minMessage: 'Название слишком короткое (минимум 2 символа)')]
    private ?string $title = null;

    // Разработчик
    #[ORM\Column(length: 150)]
    #[Assert\NotBlank(message: 'Укажите разработчика')]
    private ?string $developer = null;

    // Описание (необязательное поле)
    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $description = null;

    // Год выпуска
    #[ORM\Column]
    #[Assert\NotBlank(message: 'Укажите год выпуска')]
    #[Assert\Range(min: 1970, max: 2100, notInRangeMessage: 'Год должен быть от {{ min }} до {{ max }}')]
    private ?int $releaseYear = null;

    // Цена
    #[ORM\Column]
    #[Assert\NotBlank(message: 'Укажите цену')]
    #[Assert\PositiveOrZero(message: 'Цена не может быть отрицательной')]
    private ?float $price = null;

    // Имя файла обложки
    #[ORM\Column(length: 255, nullable: true)]
    private ?string $cover = null;

    // Связь: много игр -> один жанр
    #[ORM\ManyToOne(inversedBy: 'games')]
    #[ORM\JoinColumn(nullable: false)]
    #[Assert\NotNull(message: 'Выберите жанр')]
    private ?Genre $genre = null;

    // Связь: много игр <-> много платформ
    #[ORM\ManyToMany(targetEntity: Platform::class, inversedBy: 'games')]
    private Collection $platforms;

    public function __construct()
    {
        $this->platforms = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setTitle(string $title): static
    {
        $this->title = $title;

        return $this;
    }

    public function getDeveloper(): ?string
    {
        return $this->developer;
    }

    public function setDeveloper(string $developer): static
    {
        $this->developer = $developer;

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

    public function getReleaseYear(): ?int
    {
        return $this->releaseYear;
    }

    public function setReleaseYear(int $releaseYear): static
    {
        $this->releaseYear = $releaseYear;

        return $this;
    }

    public function getPrice(): ?float
    {
        return $this->price;
    }

    public function setPrice(float $price): static
    {
        $this->price = $price;

        return $this;
    }

    public function getCover(): ?string
    {
        return $this->cover;
    }

    public function setCover(?string $cover): static
    {
        $this->cover = $cover;

        return $this;
    }

    public function getGenre(): ?Genre
    {
        return $this->genre;
    }

    public function setGenre(?Genre $genre): static
    {
        $this->genre = $genre;

        return $this;
    }

    /**
     * @return Collection<int, Platform>
     */
    public function getPlatforms(): Collection
    {
        return $this->platforms;
    }

    public function addPlatform(Platform $platform): static
    {
        if (!$this->platforms->contains($platform)) {
            $this->platforms->add($platform);
        }

        return $this;
    }

    public function removePlatform(Platform $platform): static
    {
        $this->platforms->removeElement($platform);

        return $this;
    }
}