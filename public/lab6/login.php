<?php
session_start();
require_once 'db.php';

if (isset($_SESSION['user_id'])) {
    header('Location: welcome.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Введіть ім\'я користувача та пароль!';
    } else {
        $stmt = $pdo->prepare("SELECT id, username, email, password FROM users WHERE username = :username LIMIT 1");
        $stmt->execute([':username' => $username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['email'] = $user['email'];

            header('Location: welcome.php');
            exit;
        } else {
            $error = 'Невірне ім\'я користувача або пароль!';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Авторизація</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; display: flex; justify-content: center; padding-top: 60px; }
        .card { background: #fff; padding: 25px 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); width: 340px; }
        h2 { margin-top: 0; text-align: center; }
        input { width: 100%; padding: 10px; margin: 8px 0 14px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button { width: 100%; padding: 10px; background: #16a34a; color: #fff; border: none; border-radius: 4px; cursor: pointer; font-size: 15px; }
        button:hover { background: #15803d; }
        .msg-err { color: #dc2626; margin-bottom: 12px; font-size: 14px; }
        .link { text-align: center; margin-top: 14px; font-size: 14px; }
    </style>
</head>
<body>
<div class="card">
    <h2>Вхід у систему</h2>

    <?php if ($error): ?>
        <div class="msg-err"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="login.php">
        <label>Ім'я користувача:</label>
        <input type="text" name="username" required value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">

        <label>Пароль:</label>
        <input type="password" name="password" required>

        <button type="submit">Увійти</button>
    </form>

    <div class="link">Немає акаунта? <a href="register.php">Зареєструватися</a></div>
</div>
</body>
</html>