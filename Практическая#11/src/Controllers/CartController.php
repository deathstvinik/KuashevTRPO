<?php
namespace App\Controllers;
use App\Core\View;
use App\Repositories\ProductRepository;
class CartController {
    public function __construct(private ProductRepository $products) {}
    public function index(): void {
        $items=[]; $cart=$_SESSION['cart'] ?? [];
        foreach ($cart as $id=>$qty) {
            $product=$this->products->find((int)$id);
            if ($product) $items[]=['product'=>$product,'qty'=>(int)$qty,'sum'=>$product->price*(int)$qty];
        }
        echo View::render('cart', ['items'=>$items]);
    }
    public function add(): void {
        $id=filter_input(INPUT_POST,'product_id',FILTER_VALIDATE_INT);
        $qty=filter_input(INPUT_POST,'qty',FILTER_VALIDATE_INT);
        if ($id===false || $id===null || $qty===false || $qty===null || $qty<1) {
            $_SESSION['error']='Количество должно быть положительным числом.'; $this->redirect('/catalog');
        }
        if ($this->products->find($id)===null) {
            $_SESSION['error']='Товар не найден.'; $this->redirect('/catalog');
        }
        $_SESSION['cart'][$id]=($_SESSION['cart'][$id] ?? 0)+$qty;
        $_SESSION['message']='Товар добавлен в корзину.'; $this->redirect('/cart');
    }
    private function redirect(string $path): never { header('Location: '.$path, true, 302); exit; }
}
