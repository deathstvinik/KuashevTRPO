<?php
namespace App\Repositories;
use App\Models\Product;
class ProductRepository {
    public function all(): array {
        return [new Product(1, 'Клавиатура', 3500), new Product(2, 'Мышь', 1800), new Product(3, 'Наушники', 4200)];
    }
    public function find(int $id): ?Product {
        foreach ($this->all() as $product) if ($product->id === $id) return $product;
        return null;
    }
}
