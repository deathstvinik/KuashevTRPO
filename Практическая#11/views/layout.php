<?php
$title=$title ?? 'MVC Shop';
$flashMessage=$_SESSION['message'] ?? null; $flashError=$_SESSION['error'] ?? null;
unset($_SESSION['message'],$_SESSION['error']);
?><!doctype html><html lang="ru"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?=e($title)?></title><link rel="stylesheet" href="/style.css"></head><body>
<header><div class="container nav"><a class="logo" href="/">MVC Shop</a><nav><a href="/catalog">Каталог</a><a href="/cart">Корзина</a><a href="/security">Проверки</a></nav></div></header>
<main class="container"><?php if($flashMessage): ?><div class="alert ok"><?=e($flashMessage)?></div><?php endif; ?><?php if($flashError): ?><div class="alert bad"><?=e($flashError)?></div><?php endif; ?><?php require $contentFile; ?></main>
</body></html>
