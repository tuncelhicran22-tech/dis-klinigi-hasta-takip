<?php
require 'config.php';
$k = giris_gerekli('admin');
$h = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (al('islem') === 'sil') {
        if ((int)al('id') !== (int)$k['id']) q('DELETE FROM kullanicilar WHERE id = ?', [(int)al('id')]);
        git('kullanicilar.php');
    }
    $ad = al('ad'); $s = al('sifre'); $rol = al('rol');
    if (mb_strlen($ad) < 3 || mb_strlen($ad) > 50 || strlen($s) < 8 || !in_array($rol, ['admin', 'kullanici'], true)) $h = 'Ad 3-50, şifre en az 8 karakter olmalı.';
    elseif (q('SELECT id FROM kullanicilar WHERE kullanici_adi = ?', [$ad])->fetch()) $h = 'Bu kullanıcı adı alınmış.';
    else {
        q('INSERT INTO kullanicilar (kullanici_adi, sifre, rol) VALUES (?,?,?)', [$ad, password_hash($s, PASSWORD_DEFAULT), $rol]);
        git('kullanicilar.php');
    }
}
ust('Kullanıcılar', $k); hata($h);
?>
<form method="post"><?= csrf() ?><input name="ad" placeholder="Kullanıcı adı" required>
<input type="password" name="sifre" placeholder="Şifre" minlength="8" required>
<select name="rol"><option value="kullanici">Kullanıcı</option><option value="admin">Admin</option></select><button>Ekle</button></form>
<table><tr><th>Kullanıcı</th><th>Rol</th><th>İşlem</th></tr>
<?php foreach (q('SELECT id, kullanici_adi, rol FROM kullanicilar') as $s): ?>
<tr><td><?= e($s['kullanici_adi']) ?></td><td><?= e($s['rol']) ?></td><td><?= $s['id'] != $k['id'] ? sil_butonu('sil', $s['id']) : 'Siz' ?></td></tr>
<?php endforeach ?>
</table>
