<?php
require_once 'functions.php';
if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

if (isset($_POST['add_to_cart'])) {
    $product_id = (int)$_POST['product_id'];
    $quantity = (int)$_POST['quantity'];
    $stmt = $pdo->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?) 
        ON DUPLICATE KEY UPDATE quantity = quantity + ?");
    $stmt->execute([$_SESSION['user_id'], $product_id, $quantity, $quantity]);
    header('Location: cart.php');
    exit;
}

if (isset($_GET['remove'])) {
    $stmt = $pdo->prepare("DELETE FROM cart WHERE id=? AND user_id=?");
    $stmt->execute([(int)$_GET['remove'], $_SESSION['user_id']]);
    header('Location: cart.php');
    exit;
}

$stmt = $pdo->prepare("SELECT c.id as cart_id, p.*, c.quantity FROM cart c JOIN products p ON c.product_id = p.id WHERE c.user_id=?");
$stmt->execute([$_SESSION['user_id']]);
$cart_items = $stmt->fetchAll();

include 'header.php';
?>
<h2>Ваш кошик</h2>
<?php if ($cart_items): ?>
<table class="cart-table">
    <tr><th>Товар</th><th>Ціна</th><th>Кількість</th><th>Сума</th><th>Дія</th></tr>
    <?php 
    $total = 0;
    foreach ($cart_items as $item): 
        $subtotal = $item['price'] * $item['quantity'];
        $total += $subtotal;
    ?>
        <tr>
            <td><?= $item['name'] ?></td>
            <td><?= $item['price'] ?>₴</td>
            <td><?= $item['quantity'] ?></td>
            <td><?= $subtotal ?>₴</td>
            <td><a href="?remove=<?= $item['cart_id'] ?>">Видалити</a></td>
        </tr>
    <?php endforeach; ?>
    <tr><td colspan="3"><strong>Разом</strong></td><td colspan="2"><?= $total ?>₴</td></tr>
</table>
<a href="checkout.php" class="btn">Оформити замовлення</a>
<?php else: ?>
<p>Ваш кошик порожній.</p>
<?php endif; ?>
<?php include 'footer.php'; ?>
