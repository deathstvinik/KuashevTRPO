<?php
declare(strict_types=1);

spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';$baseDir = __DIR__ . '/../src/';

    $len = strlen($prefix);
    if (strncmp($prefix, $class,$len) !== 0) {
        return;
    }

    $relativeClass = substr($class, $len);$file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';

    if (file_exists($file)) {
        require_once $file;
    }
});

use App\Core\Router;
use App\Controller\HomeController;
use App\Controller\CatalogController;
use App\Repository\ProductRepository;

$productRepository = new ProductRepository(
    __DIR__ . '/../data/products.json',
    __DIR__ . '/../data/categories.json'
);

$homeController = new HomeController();
$catalogController = new CatalogController($productRepository);

$router = new Router();
$router->add('/',$homeController, 'index');
$router->add('/catalog',$catalogController, 'index');
$router->add('/catalog/show',$catalogController, 'show');

$router->dispatch($_SERVER['REQUEST_URI'] ?? '/');