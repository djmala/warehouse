<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\ProductRepository;
use Doctrine\ORM\Mapping as ORM;
use Exception;

#[ORM\Entity(repositoryClass: ProductRepository::class)]
class Product
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 100)]
    private string $name;

    #[ORM\Column(type: 'text')]
    private string $description;

    #[ORM\Column(type: 'decimal', precision: 10, scale: 2)]
    private string $price;

    #[ORM\Column(type: 'decimal', precision: 10, scale: 3)]
    private string $weight;

    #[ORM\ManyToOne(inversedBy: 'products')]
    #[ORM\JoinColumn(nullable: false)]
    private Warehouse $warehouse;

    public function __construct(
        string $name,
        string $description,
        float $price,
        float $weight,
        Warehouse $warehouse
    ) {
        $name = trim($name);
        $description = trim($description);

        if ($name === '' || $description === '') {
            throw new Exception('Заполните название и описание');
        }

        if (mb_strlen($name) > 100) {
            throw new Exception('Название должно быть не длиннее 100 символов');
        }

        if (!is_finite($price) || $price < 0 || $price > 99999999.99) {
            throw new Exception('Цена должна быть от 0 до 99999999.99');
        }

        if (!is_finite($weight) || $weight < 0.001 || $weight > 9999999.999) {
            throw new Exception('Вес должен быть от 0.001 до 9999999.999 кг');
        }

        $this->name = $name;
        $this->description = $description;
        $this->price = number_format($price, 2, '.', '');
        $this->weight = number_format($weight, 3, '.', '');
        $this->warehouse = $warehouse;
        $warehouse->addProduct($this);
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function getPrice(): string
    {
        return $this->price;
    }

    public function getWeight(): string
    {
        return $this->weight;
    }

    public function getWarehouse(): Warehouse
    {
        return $this->warehouse;
    }
}
