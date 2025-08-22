<?php
session_start();

// Generate kode captcha random 5 karakter
$code = substr(str_shuffle('ABCDEFGHJKLMNPQRSTUVWXYZ23456789'), 0, 5);
$_SESSION['captcha'] = $code;

// Buat gambar
$im = imagecreatetruecolor(120, 40);
$bg = imagecolorallocate($im, 230, 230, 230);
$fg = imagecolorallocate($im, 0, 0, 0);
imagefilledrectangle($im, 0, 0, 120, 40, $bg);
imagestring($im, 5, 15, 10, $code, $fg);

// Noise garis
for ($i=0; $i<5; $i++) {
    $line_color = imagecolorallocate($im, rand(100,200), rand(100,200), rand(100,200));
    imageline($im, 0, rand()%40, 120, rand()%40, $line_color);
}

// Output
header("Content-type: image/png");
imagepng($im);
imagedestroy($im);
