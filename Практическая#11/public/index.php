<?php
session_start();
spl_autoload_register(function (string $class): void {
    $prefix='App\\';
    if (!str_starts_with($class,$prefix)) return;
    $relative=substr($class,strlen($prefix));
    $file=__DIR__.'/../src/'.str_replace('\\','/',$relative).'.php';
    if (is_file($file)) require $file;
});
require __DIR__.'/../src/helpers.php';
use App\Controllers\CatalogController;
use App\Controllers\CartController;
use App\Controllers\HomeController;
use App\Controllers\SecurityController;
use App\Core\Router;
use App\Repositories\DatasetRepository;
use App\Repositories\ProductRepository;
$dataset=new DatasetRepository(__DIR__.'/../dataset');
$products=new ProductRepository();
$router=new Router();
$router->get('/', [new HomeController($dataset),'index']);
$router->get('/catalog', [new CatalogController($products),'index']);
$router->get('/cart', [new CartController($products),'index']);
$router->post('/cart/add', [new CartController($products),'add']);
$router->get('/security', [new SecurityController($dataset),'index']);
try {
    $path=parse_url($_SERVER['REQUEST_URI'],PHP_URL_PATH) ?: '/';
    $router->dispatch($_SERVER['REQUEST_METHOD'],$path);
} catch (Throwable $e) {
    error_log('APP ERROR: ' . $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine());
    http_response_code(500); echo 'Внутренняя ошибка приложения.';
}
