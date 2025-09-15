<?php
require_once 'functions.php';
$id = $_GET['id'] ?? 0;
$product = getProduct($id);
include 'header.php';
?>
<div class="product-detail">
    <img src="images/<?= $product['image'] ?>" alt="<?= $product['name'] ?>" class="product-img">
    <h2><?= $product['name'] ?></h2>
    <p><?= $product['description'] ?></p>
    <p class="price"><?= $product['price'] ?>₴</p>
    <form action="cart.php" method="post">
        <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
        <input type="number" name="quantity" value="1" min="1" max="<?= $product['stock'] ?>">
        <button type="submit" name="add_to_cart" class="btn">Додати в кошик</button>
    </form>
</div>
<?php include 'footer.php'; ?>
