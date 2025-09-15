<?php
require_once 'functions.php';
if (isLoggedIn()) {
    header('Location: index.php');
    exit;
}
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $error = 'Будь ласка, заповніть усі поля.';
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email=?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['success'] = 'Вітаємо, ви успішно увійшли!';
            header('Location: index.php');
            exit;
        } else {
            $error = 'Неправильний email або пароль.';
        }
    }
}
include 'header.php';
?>
<h2>Вхід</h2>

<?php if (!empty($error)): ?>
    <div class="error"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form method="post">
    <input type="email" name="email" placeholder="Email" value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>" required><br><br>
    <input type="password" name="password" placeholder="Пароль" required><br><br>
    <button type="submit" class="btn">Увійти</button>
</form>

<?php include 'footer.php'; ?>