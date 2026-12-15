<?php
declare(strict_types=1);

namespace App\Model;

final class Product
{
    public function __construct(
        public readonly int $id,
        public readonly string $name,
        public readonly float $price,
        public readonly int $categoryId,
        public readonly string $description
    ) {
        if ($this->id <= 0) {
            throw new \InvalidArgumentException('ID товара должен быть положительным');
        }
        if (trim($this->name) === '') {
            throw new \InvalidArgumentException('Название товара не может быть пустым');
        }
        if ($this->price < 0) {
            throw new \InvalidArgumentException('Цена товара не может быть отрицательной');
        }
    }

    public function getFormattedPrice(): string
    {
        return number_format($this->price, 2, '.', ' ') . ' ₽';
    }
}