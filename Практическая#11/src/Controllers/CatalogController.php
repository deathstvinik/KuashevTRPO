<?php
namespace App\Controllers;
use App\Core\View;
use App\Repositories\ProductRepository;
class CatalogController {
    public function __construct(private ProductRepository $products) {}
    public function index(): void { echo View::render('catalog', ['products'=>$this->products->all()]); }
}
