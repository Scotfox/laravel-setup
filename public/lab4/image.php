<?php
//клієнтське кешування, віддаємо картинку (SVG) з заголовками кешування
$maxAge = 86400; //1 день у секундах

header("Content-Type: image/svg+xml");
header("Cache-Control: public, max-age=" . $maxAge);
header("Expires: " . gmdate("D, d M Y H:i:s", time() + $maxAge) . " GMT");

//час генерації пишемо на картинці він не змінюється з кешу
$time = date("H:i:s");
echo '<?xml version="1.0" encoding="UTF-8"?>';
?>
<svg xmlns="http://www.w3.org/2000/svg" width="320" height="140">
    <rect width="320" height="140" rx="12" fill="#2c5aa0"/>
    <text x="160" y="60" font-family="Arial" font-size="22" fill="white" text-anchor="middle">Кешована картинка</text>
    <text x="160" y="95" font-family="Arial" font-size="16" fill="#cfe0ff" text-anchor="middle">Згенеровано: <?= $time ?></text>
</svg>
