<?php
//серверне кешування у змінній сесії
session_start();
$start = microtime(true);

//імітація повільного обчислення курсів валют
function generateData()
{
    sleep(2);
    return ["usd" => rand(35, 40), "eur" => rand(38, 43)];
}

if (isset($_SESSION["cached_data"]) && isset($_SESSION["cached_time"])) {
    $age = time() - $_SESSION["cached_time"];
    if ($age < 600) {
        //кеш свіжий, беремо з сесії
        $data = $_SESSION["cached_data"];
        $source = "з кешу сесії (йому " . $age . " сек)";
    } else {
        //кеш старший за 10 хвилин оновлюємо
        $data = generateData();
        $_SESSION["cached_data"] = $data;
        $_SESSION["cached_time"] = time();
        $source = "оновлено кеш";
    }
} else {
    //кешу ще немає, створюємо
    $data = generateData();
    $_SESSION["cached_data"] = $data;
    $_SESSION["cached_time"] = time();
    $source = "створено новий кеш";
}

$time = round(microtime(true) - $start, 3);
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Кеш у сесії</title>
</head>
<body>
    <h2>Серверне кешування в сесії</h2>
    <p>Дані: <?= json_encode($data) ?></p>
    <p>Джерело: <b><?= $source ?></b></p>
    <p>Час виконання: <b><?= $time ?> сек</b></p>
    <p>
        <a href="index.html">Назад</a> |
        <a href="session-cache.php">Оновити сторінку</a> |
        <a href="clear-cache.php">Очистити кеш</a>
    </p>
</body>
</html>
