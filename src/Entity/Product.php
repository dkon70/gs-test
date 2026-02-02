<?php

namespace App\Entity;

use App\Enum\StatusType;
use App\Repository\ProductRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;
use OpenApi\Attributes as OA;
use DateTimeImmutable;


#[OA\Schema(
    schema: 'Product',
    required: ['name', 'price', 'status'],
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 1),
        new OA\Property(property: 'name', type: 'string', example: 'iPhone'),
        new OA\Property(property: 'price', type: 'integer', example: 999),
        new OA\Property(property: 'status', type: 'string', enum: ['active', 'inactive']),
        new OA\Property(property: 'createdAt', type: 'string', format: 'date-time')
    ]
)]
#[ORM\Entity(repositoryClass: ProductRepository::class)]
class Product
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    #[Assert\NotBlank(message: 'Название не должно быть пустым')]
    #[ORM\Column(type: 'string', length: 255)]
    private string $name;

    #[Assert\Positive(message: 'Цена должна быть положительной')]
    #[Assert\NotBlank(message: 'Цена не должна быть пустой')]
    #[ORM\Column(type: 'integer')]
    private int $price;

    #[Assert\NotNull(message: 'Статус обязателен (active/inactive)')]
    #[ORM\Column(enumType: StatusType::class)]
    private StatusType $status;

    #[ORM\Column(type: 'datetime_immutable')]
    private DateTimeImmutable $createdAt;

    public function __construct()
    {
        $this->createdAt = new DateTimeImmutable('now');
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function getPrice(): int
    {
        return $this->price;
    }

    public function setPrice(int $price): static
    {
        $this->price = $price;

        return $this;
    }

    public function getStatus(): StatusType
    {
        return $this->status;
    }

    public function setStatus(StatusType $status): static
    {
        $this->status = $status;

        return $this;
    }

    public function getCreatedAt(): DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function setCreatedAt(DateTimeImmutable $createdAt): static
    {
        $this->createdAt = $createdAt;

        return $this;
    }
}
