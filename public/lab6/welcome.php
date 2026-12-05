<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Особистий кабінет</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; display: flex; justify-content: center; padding-top: 60px; }
        .card { background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); width: 420px; text-align: center; }
        .info { background: #f1f5f9; padding: 12px; border-radius: 6px; margin: 16px 0; text-align: left; font-size: 14px; }
        a.logout { display: inline-block; padding: 10px 20px; background: #dc2626; color: #fff; text-decoration: none; border-radius: 4px; }
        a.logout:hover { background: #b91c1c; }
    </style>
</head>
<body>
<div class="card">
    <h2>Ласкаво просимо, <?= htmlspecialchars($_SESSION['username']) ?>!</h2>
    <p>Ви успішно пройшли авторизацію та потрапили на захищену сторінку.</p>

    <div class="info">
        <strong>Дані сесії (<code>$_SESSION</code>):</strong><br>
        ID користувача: <?= (int)$_SESSION['user_id'] ?><br>
        Логін: <?= htmlspecialchars($_SESSION['username']) ?><br>
        Email: <?= htmlspecialchars($_SESSION['email']) ?>
    </div>

    <a class="logout" href="logout.php">Вийти з акаунта</a>
</div>
</body>
</html>