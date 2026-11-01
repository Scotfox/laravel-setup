<?php
//клієнтське кешування, віддаємо CSS з заголовками кешування
$maxAge = 86400; //1 день у сек.

header("Content-Type: text/css; charset=UTF-8");
header("Cache-Control: public, max-age=" . $maxAge);
//дата до якої браузер може не питати файл знову
header("Expires: " . gmdate("D, d M Y H:i:s", time() + $maxAge) . " GMT");
?>
body {
    font-family: Arial, sans-serif;
    background: #f4f6f8;
    margin: 30px;
}

h2 {
    color: #2c5aa0;
}

/* час генерації CSS, якщо сторінку взято з кешу, час не змінюється */
body::after {
    content: "CSS згенеровано: <?= date("H:i:s") ?>";
    display: block;
    margin-top: 20px;
    color: #888;
}
