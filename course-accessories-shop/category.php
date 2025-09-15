<?php
require_once 'functions.php';
$category_id = $_GET['id'] ?? 0;
$category_products = getProductsByCategory($category_id);
$category_name = $pdo->query("SELECT name FROM categories WHERE id=$category_id")->fetchColumn();
include 'header.php';

$categories = getCategories();
?>
<div class="categories">
    <?php foreach($categories as $cat): ?>
        <a class="category-link" href="category.php?id=<?= $cat['id'] ?>"><?= $cat['name'] ?></a>
    <?php endforeach; ?>
</div>

<h2>Категорія: <?= htmlspecialchars($category_name) ?></h2>
<div class="product-list">
    <?php foreach($category_products as $p): ?>
        <div class="product-card">
            <a href="product.php?id=<?= $p['id'] ?>">
                <img src="images/<?= $p['image'] ?>" alt="<?= $p['name'] ?>">
                <h4><?= $p['name'] ?></h4>
                <p><?= $p['short_description'] ?></p>
                <span class="price"><?= $p['price'] ?>₴</span>
            </a>
        </div>
    <?php endforeach; ?>
</div>
<?php include 'footer.php'; ?>
