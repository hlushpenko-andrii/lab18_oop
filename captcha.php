<?php
// Генератор картинки-каптчі для перевірки користувача, що реєструється (Рисунок 12 методички)
session_start();
$rand = mt_rand(1000, 9999);
$_SESSION["rand"] = $rand;
$im = imageCreateTrueColor(120, 60);
$c = imageColorAllocate($im, 130, 130, 210);
if (file_exists("fonts/arial.ttf")) {
    imageTTFText($im, 24, -30, 30, 30, $c, "fonts/arial.ttf", $rand);
} else {
    imageString($im, 5, 18, 25, $rand, $c);
}
header("Content-type: image/png");
imagePng($im);
imageDestroy($im);
?>
