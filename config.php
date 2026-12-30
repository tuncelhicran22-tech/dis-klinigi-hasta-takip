<?php
session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax']);

// Veritabanı ayarları (XAMPP varsayılanı)
$db = new PDO('mysql:host=localhost;dbname=klinik;charset=utf8mb4', 'root', '', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
]);

function q($sql, $p = []) { global $db; $s = $db->prepare($sql); $s->execute($p); return $s; }
function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function al($k, $d = 'post') {
    $a = $d === 'get' ? $_GET : $_POST;
    return isset($a[$k]) && is_string($a[$k]) ? trim($a[$k]) : '';
}
function tarih_gecerli($t) {
    $d = DateTime::createFromFormat('Y-m-d', $t);
    return $d && $d->format('Y-m-d') === $t;
}
function git($url) { header("Location: $url"); exit; }

// CSRF koruması: her POST isteği doğrulanır
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !hash_equals($_SESSION['csrf'], al('csrf'))) {
    http_response_code(403); exit('Geçersiz istek.');
}
function csrf() { return '<input type="hidden" name="csrf" value="' . e($_SESSION['csrf']) . '">'; }

function giris_gerekli($rol = null) {
    $k = q('SELECT id, kullanici_adi, rol FROM kullanicilar WHERE id = ?', [$_SESSION['uid'] ?? 0])->fetch();
    if (!$k) git('index.php');
    if ($rol && $k['rol'] !== $rol) { http_response_code(403); exit('Bu sayfa için yetkiniz yok.'); }
    return $k;
}
function sil_butonu($islem, $id) {
    return '<form method="post" class="ic" onsubmit="return confirm(\'Silinsin mi?\')">' . csrf()
        . '<input type="hidden" name="islem" value="' . e($islem) . '"><input type="hidden" name="id" value="' . (int)$id . '"><button>Sil</button></form>';
}
function ust($baslik, $k = null) {
    echo '<!doctype html><html lang="tr"><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>'
        . e($baslik) . '</title><link rel="stylesheet" href="stil.css"><body><main>';
    if ($k) {
        echo '<nav><a href="hastalar.php">Hastalar</a><a href="randevular.php">Randevular</a>';
        if ($k['rol'] === 'admin') echo '<a href="kullanicilar.php">Kullanıcılar</a>';
        echo '<form method="post" action="cikis.php" class="ic">' . csrf() . '<button>Çıkış (' . e($k['kullanici_adi']) . ')</button></form></nav>';
    }
    echo '<h1>' . e($baslik) . '</h1>';
}
function hata($h) { if ($h) echo '<p class="hata">' . e($h) . '</p>'; }
