<?php
require 'config.php';
if (isset($_SESSION['uid'])) {
    if (q('SELECT id FROM kullanicilar WHERE id = ?', [$_SESSION['uid']])->fetch()) git('hastalar.php');
    unset($_SESSION['uid']);
}
$h = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $k = q('SELECT * FROM kullanicilar WHERE kullanici_adi = ?', [al('ad')])->fetch();
    if ($k && password_verify(al('sifre'), $k['sifre'])) {
        session_regenerate_id(true);
        $_SESSION['uid'] = $k['id'];
        git('hastalar.php');
    }
    $h = 'Kullanıcı adı veya şifre hatalı.';
}
ust('Diş Kliniği Hasta Takip Sistemi'); hata($h);
echo '<form method="post">' . csrf() . '<input name="ad" placeholder="Kullanıcı adı" required><input type="password" name="sifre" placeholder="Şifre" required><button>Giriş yap</button></form>';
echo '<p>Bu proje Dicle Üniversitesi Ergani MYO 2026-2027 Güz Dönemi İnternet Programcılığı 2 dersi kapsamında gerçekleştirilmiştir.</p>';
