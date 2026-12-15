<section class="card product-detail">
    <a href="/catalog" class="back-link">&larr; Назад в каталог</a>
    <h1><?= htmlspecialchars($product->name) ?></h1>
    <p class="price"><?= htmlspecialchars($product->getFormattedPrice()) ?></p>
    <div class="description-box">
        <h3>Описание товара</h3>
        <p><?= nl2br(htmlspecialchars($product->description)) ?></p>
    </div>
</section>