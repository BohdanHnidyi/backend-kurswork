<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Інтернет-магазин аксесуарів</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="header">
    <div class="container header-container">

        <div class="logo">
            <a href="index.php">Gleam</a>
        </div>

        <nav class="nav">
            <a href="index.php">Головна</a>
            <a href="cart.php">Кошик</a>
            <?php if(isLoggedIn()): ?>
                <a href="profile.php">Профіль</a>
                <a href="logout.php">Вихід</a>
                <?php if(isAdmin()): ?>
                    <a href="admin.php">Панель управління</a>
                <?php endif; ?>
            <?php else: ?>
                <a href="login.php">Вхід</a>
                <a href="register.php">Реєстрація</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main class="main container">