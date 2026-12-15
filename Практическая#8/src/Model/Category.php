<?php
declare(strict_types=1);

namespace App\Model;

final class Category
{
    public function __construct(
        public readonly int $id,
        public readonly string $name
    ) {
        if ($this->id <= 0) {
            throw new \InvalidArgumentException('ID категории должен быть положительным числом');
        }
        if (trim($this->name) === '') {
            throw new \InvalidArgumentException('Название категории не может быть пустым');
        }
    }
}