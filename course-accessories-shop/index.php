<?php
require_once 'functions.php';
include 'header.php';

$categories = getCategories();
?>
<div class="categories">
    <?php foreach($categories as $cat): ?>
        <a class="category-link" href="category.php?id=<?= $cat['id'] ?>"><?= $cat['name'] ?></a>
    <?php endforeach; ?>
</div>

<h2>Нові товари</h2>
<div class="product-list">
    <?php
    $stmt = $pdo->query("SELECT * FROM products ORDER BY created_at DESC LIMIT 8");
    $products = $stmt->fetchAll();
    foreach($products as $p): ?>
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
