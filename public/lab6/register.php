<?php
session_start();
require_once 'db.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $email === '' || $password === '') {
        $error = 'Заповніть усі поля!';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Некоректний формат електронної пошти!';
    } elseif (strlen($password) < 6) {
        $error = 'Пароль має містити щонайменше 6 символів!';
    } else {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = :username OR email = :email LIMIT 1");
        $stmt->execute([
            ':username' => $username,
            ':email' => $email,
        ]);

        if ($stmt->fetch()) {
            $error = 'Користувач із таким логіном або email вже існує!';
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $insert = $pdo->prepare("INSERT INTO users (username, email, password) VALUES (:username, :email, :password)");
            $insert->execute([
                ':username' => $username,
                ':email' => $email,
                ':password' => $hashedPassword,
            ]);

            $success = 'Реєстрація успішна! Тепер ви можете увійти.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Реєстрація</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; display: flex; justify-content: center; padding-top: 60px; }
        .card { background: #fff; padding: 25px 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); width: 340px; }
        h2 { margin-top: 0; text-align: center; }
        input { width: 100%; padding: 10px; margin: 8px 0 14px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button { width: 100%; padding: 10px; background: #2563eb; color: #fff; border: none; border-radius: 4px; cursor: pointer; font-size: 15px; }
        button:hover { background: #1d4ed8; }
        .msg-err { color: #dc2626; margin-bottom: 12px; font-size: 14px; }
        .msg-ok { color: #16a34a; margin-bottom: 12px; font-size: 14px; }
        .link { text-align: center; margin-top: 14px; font-size: 14px; }
    </style>
</head>
<body>
<div class="card">
    <h2>Реєстрація</h2>

    <?php if ($error): ?>
        <div class="msg-err"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="msg-ok"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <form method="POST" action="register.php">
        <label>Ім'я користувача:</label>
        <input type="text" name="username" required maxlength="50" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">

        <label>Електронна пошта:</label>
        <input type="email" name="email" required maxlength="100" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">

        <label>Пароль:</label>
        <input type="password" name="password" required minlength="6">

        <button type="submit">Зареєструватися</button>
    </form>

    <div class="link">Вже є акаунт? <a href="login.php">Увійти</a></div>
</div>
</body>
</html>