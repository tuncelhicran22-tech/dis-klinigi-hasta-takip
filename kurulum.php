<?php
require 'config.php';
if (q('SELECT COUNT(*) FROM kullanicilar')->fetchColumn() > 0) git('index.php');
$h = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ad = al('ad'); $s = al('sifre');
    if (mb_strlen($ad) < 3 || mb_strlen($ad) > 50 || strlen($s) < 8) $h = 'Ad 3-50, şifre en az 8 karakter olmalı.';
    else {
        q("INSERT INTO kullanicilar (kullanici_adi, sifre, rol) VALUES (?, ?, 'admin')", [$ad, password_hash($s, PASSWORD_DEFAULT)]);
        git('index.php');
    }
}
ust('İlk yönetici hesabı'); hata($h);
echo '<form method="post">' . csrf() . '<input name="ad" placeholder="Kullanıcı adı" required><input type="password" name="sifre" placeholder="Şifre" minlength="8" required><button>Oluştur</button></form>';
