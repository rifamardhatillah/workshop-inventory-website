<?php
session_start();

function acakCaptcha() {
    $alphabet = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789";
    $pass = array();
    $panjangAlpha = strlen($alphabet) - 1; // Perbaikan: indeks array harus -1.
    for ($i = 0; $i < 5; $i++) {
        $n = rand(0, $panjangAlpha);
        $pass[] = $alphabet[$n];
    }
    return implode($pass);
}

$code = acakCaptcha();
$_SESSION["code"] = $code;

$wh = imagecreatetruecolor(173, 50);
$bgc = imagecolorallocate($wh, 22, 86, 165);
$fc = imagecolorallocate($wh, 223, 230, 233);

imagefill($wh, 0, 0, $bgc);
imagestring($wh, 5, 50, 15, $code, $fc); // Ganti ukuran font ke 5 karena '10' besar dan tidak kompatibel.

header('Content-Type: image/jpeg'); // Perbaikan: Penulisan tipe konten untuk JPEG.
imagejpeg($wh);
imagedestroy($wh);
?>
