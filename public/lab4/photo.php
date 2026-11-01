<?php
//клієнтське кешування, віддаємо готовий файл-картинку picture.png
$file = __DIR__ . "/picture.png";
$maxAge = 86400; //1 день у сек.

header("Content-Type: image/png");
header("Cache-Control: public, max-age=" . $maxAge);
header("Expires: " . gmdate("D, d M Y H:i:s", time() + $maxAge) . " GMT");
header("Content-Length: " . filesize($file));

readfile($file);
