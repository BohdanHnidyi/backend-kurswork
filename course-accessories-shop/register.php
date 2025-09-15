<?php
require_once 'functions.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($name) || empty($email) || empty($password)) {
        $error = 'Всі поля обов\'язкові для заповнення.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Некоректний формат email.';
    } elseif (strlen($password) < 4) {
        $error = 'Пароль повинен містити принаймні 4 символи.';
    } else {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email=?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $error = 'Користувач з таким email вже існує.';
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
            if ($stmt->execute([$name, $email, $hashed_password])) {
                $_SESSION['success'] = 'Реєстрація успішна! Тепер ви можете увійти.';
                header('Location: login.php');
                exit;
            } else {
                $error = 'Сталася помилка при реєстрації. Спробуйте ще раз.';
            }
        }
    }
}
include 'header.php';
?>
<h2>Реєстрація</h2>

<?php if (!empty($error)): ?>
    <div class="error"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form method="post">
    <input type="text" name="name" placeholder="Ім'я" value="<?= isset($_POST['name']) ? htmlspecialchars($_POST['name']) : '' ?>" required><br><br>
    <input type="email" name="email" placeholder="Email" value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>" required><br><br>
    <input type="password" name="password" placeholder="Пароль" required><br><br>
    <button type="submit" class="btn">Зареєструватися</button>
</form>

<?php include 'footer.php'; ?>