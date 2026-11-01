<?php
//очищення файлового кешу і кешу в сесії
session_start();

$cacheFile = __DIR__ . "/cache/report.html";
$messages = [];

//видаляємо файл кешу, якщо він є
if (file_exists($cacheFile)) {
    unlink($cacheFile);
    $messages[] = "Файловий кеш (cache/report.html) очищено.";
} else {
    $messages[] = "Файлового кешу не було.";
}

//видаляємо дані з сесії
unset($_SESSION["cached_data"], $_SESSION["cached_time"]);
$messages[] = "Кеш сесії очищено.";
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Очищення кешу</title>
</head>
<body>
    <h2>Очищення кешу</h2>
    <?php foreach ($messages as $message): ?>
        <p><?= $message ?></p>
    <?php endforeach; ?>
    <p><a href="index.html">Назад</a></p>
</body>
</html>
