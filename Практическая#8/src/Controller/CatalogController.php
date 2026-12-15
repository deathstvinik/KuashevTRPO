<?php
declare(strict_types=1);

namespace App\Controller;

use App\Core\View;
use App\Repository\ProductRepository;

final class CatalogController
{
    public function __construct(
        private ProductRepository $repository
    ) {}

    public function index(): void
    {
        $categoryId = isset($_GET['category']) ? (int)$_GET['category'] : null;
        $sort = isset($_GET['sort']) ? (string)$_GET['sort'] : null;

        $products =$this->repository->all($categoryId,$sort);
        $categories =$this->repository->getCategories();

        View::render('catalog/index', [
            'title' => 'Каталог товаров',
            'products' => $products,
            'categories' => $categories,
            'selectedCategory' => $categoryId,
            'selectedSort' => $sort,
        ]);
    }

    public function show(): void
    {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $product = $this->repository->findById($id);

        if ($product === null) {
            http_response_code(404);
            View::render('404', ['title' => 'Товар не найден']);
            return;
        }

        View::render('catalog/show', [
            'title' => $product->name,
            'product' => $product,
        ]);
    }
}