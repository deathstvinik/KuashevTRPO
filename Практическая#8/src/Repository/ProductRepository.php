<?php
declare(strict_types=1);

namespace App\Repository;

use App\Model\Category;
use App\Model\Product;

final class ProductRepository
{
    public function __construct(
        private string $productsFile,
        private string $categoriesFile
    ) {}

    /**
     * @return Category[]
     */
    public function getCategories(): array
    {
        if (!file_exists($this->categoriesFile)) {
            return [];
        }

        $raw = file_get_contents($this->categoriesFile);
        if ($raw === false || trim($raw) === '') {
            return [];
        }

        try {
            $data = json_decode($raw, true, flags: JSON_THROW_ON_ERROR);
            return array_map(fn($row) => new Category(
                (int)$row['id'],
                (string)$row['name']
            ), $data);
        } catch (\JsonException) {
            return [];
        }
    }

    /**
     * @return Product[]
     */
    public function all(?int $categoryId = null, ?string $sort = null): array
    {
        if (!file_exists($this->productsFile)) {
            return [];
        }

        $raw = file_get_contents($this->productsFile);
        if ($raw === false || trim($raw) === '') {
            return [];
        }

        try {
            $data = json_decode($raw, true, flags: JSON_THROW_ON_ERROR);
            $products = array_map(fn($row) => new Product(
                (int)$row['id'],
                (string)$row['name'],
                (float)$row['price'],
                (int)$row['category_id'],
                (string)($row['description'] ?? 'Описание отсутствует')
            ), $data);
        } catch (\JsonException) {
            return [];
        }

        if ($categoryId !== null && $categoryId > 0) {
            $products = array_values(array_filter(
                $products,
                fn(Product $p) => $p->categoryId === $categoryId
            ));
        }

        if ($sort === 'price_asc') {
            usort($products, fn(Product $a, Product $b) => $a->price <=> $b->price);
        } elseif ($sort === 'price_desc') {
            usort($products, fn(Product $a, Product $b) => $b->price <=> $a->price);
        } elseif ($sort === 'name') {
            usort($products, fn(Product $a, Product $b) => strcmp($a->name, $b->name));
        }

        return $products;
    }

    public function findById(int $id): ?Product
    {
        foreach ($this->all() as $prod) {
            if ($prod->id === $id) {
                return $prod;
            }
        }
        return null;
    }
}