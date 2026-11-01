<?php
//серверне кешування звіту у файл

$start = microtime(true);
$cacheDir = __DIR__ . "/cache";
$cacheFile = $cacheDir . "/report.html";
$logFile = $cacheDir . "/cache.log";
$cacheTime = 600; 

//створюємо папку cache якщо її ще немає
if (!is_dir($cacheDir)) {
    mkdir($cacheDir, 0777, true);
}

//імітація генерації великого звіту
function generateReport()
{
    sleep(3); 

    $names = ["Іван Петренко", "Олена Коваль", "Андрій Шевченко", "Марія Бондар", "Сергій Мельник", "Наталія Ткачук"];

    $html = "<table border='1' cellpadding='5' cellspacing='0'>";
    $html .= "<tr><th>№</th><th>Ім'я</th><th>Сума</th><th>Дата</th></tr>";
    for ($i = 1; $i <= 1000; $i++) {
        $name = $names[array_rand($names)];
        $sum = rand(100, 50000) / 100;
        //рандом дата за останній рік
        $date = date("Y-m-d", time() - rand(0, 365) * 86400);
        $html .= "<tr><td>$i</td><td>$name</td><td>" . number_format($sum, 2) . "</td><td>$date</td></tr>";
    }
    $html .= "</table>";

    return $html;
}

//якщо файл є і йому менше 10 хвилин то беремо звіт з кешу
if (file_exists($cacheFile) && time() - filemtime($cacheFile) < $cacheTime) {
    $report = file_get_contents($cacheFile);
    $source = "з кешу (cache/report.html), кешу " . (time() - filemtime($cacheFile)) . " сек";
    $short = "CACHE";
} else {
    //інакше генеруємо новий звіт і перезаписуємо кеш
    $report = generateReport();
    file_put_contents($cacheFile, $report);
    $source = "згенеровано заново, кеш оновлено";
    $short = "NEW";
}

$time = round(microtime(true) - $start, 3);

//записуємо в лог, щоб було видно що кеш працює
file_put_contents($logFile, date("Y-m-d H:i:s") . " | " . $short . " | " . $time . " s\n", FILE_APPEND);
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Звіт</title>
</head>
<body>
    <h2>Звіт (серверне кешування у файл)</h2>
    <p>Джерело: <b><?= $source ?></b></p>
    <p>Час виконання: <b><?= $time ?> сек</b></p>
    <p>
        <a href="index.html">Назад</a> |
        <a href="generate-report.php">Оновити сторінку</a> |
        <a href="clear-cache.php">Очистити кеш</a> |
        <a href="cache/cache.log">Лог кешу</a>
    </p>

    <?= $report ?>
</body>
</html>
