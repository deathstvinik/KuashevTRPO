<section>
    <h1><?= htmlspecialchars($title) ?></h1>

    <div class="filter-panel card">
        <form method="GET" action="/catalog" class="filter-form">
            <div class="form-item">
                <label for="category">Категория:</label>
                <select name="category" id="category" onchange="this.form.submit()">
                    <option value="0">Все категории</option>
                    <?php foreach ($categories as$cat): ?>
                        <option value="<?= $cat->id ?>" <?= $selectedCategory ===$cat->id ? 'selected' : '' ?>>
                            <?= htmlspecialchars($cat->name) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-item">
                <label for="sort">Сортировка:</label>
                <select name="sort" id="sort" onchange="this.form.submit()">
                    <option value="">По умолчанию</option>
                    <option value="price_asc" <?= $selectedSort === 'price_asc' ? 'selected' : '' ?>>Сначала недорогие</option>
                    <option value="price_desc" <?= $selectedSort === 'price_desc' ? 'selected' : '' ?>>Сначала дорогие</option>
                    <option value="name" <?= $selectedSort === 'name' ? 'selected' : '' ?>>По названию (А-Я)</option>
                </select>
            </div>
            <noscript><button type="submit" class="btn">Применить</button></noscript>
        </form>
    </div>

    <div class="cards-grid">
        <?php if (empty($products)): ?>
            <p class="empty-state">По выбранным критериям товары не найдены.</p>
        <?php else: ?>
            <?php foreach ($products as$item): ?>
                <article class="card product-card">
                    <h3><?= htmlspecialchars($item->name) ?></h3>
                    <p class="price"><?= htmlspecialchars($item->getFormattedPrice()) ?></p>
                    <a href="/catalog/show?id=<?= $item->id ?>" class="btn">Подробнее</a>
                </article>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</section>