<?php
require 'config.php';
$k = giris_gerekli();
$h = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)al('id');
    if (al('islem') === 'sil') {
        giris_gerekli('admin');
        q('DELETE FROM hastalar WHERE id = ?', [$id]);
        git('hastalar.php');
    }
    $v = [al('ad_soyad'), al('telefon'), al('dogum_tarihi'), al('uyari')];
    if (mb_strlen($v[0]) < 3 || mb_strlen($v[0]) > 100) $h = 'Ad soyad 3-100 karakter olmalı.';
    elseif (!preg_match('/^[0-9 +]{10,20}$/', $v[1])) $h = 'Telefon numarası geçersiz.';
    elseif (!tarih_gecerli($v[2]) || $v[2] > date('Y-m-d')) $h = 'Doğum tarihi geçersiz.';
    elseif (mb_strlen($v[3]) > 255) $h = 'Uyarı en fazla 255 karakter olabilir.';
    else {
        if ($id) q('UPDATE hastalar SET ad_soyad=?, telefon=?, dogum_tarihi=?, uyari=? WHERE id=?', [...$v, $id]);
        else q('INSERT INTO hastalar (ad_soyad, telefon, dogum_tarihi, uyari) VALUES (?,?,?,?)', $v);
        git('hastalar.php');
    }
}
$d = q('SELECT * FROM hastalar WHERE id = ?', [(int)al('duzenle', 'get')])->fetch() ?: [];
$ara = al('ara', 'get');
$liste = q('SELECT * FROM hastalar WHERE ad_soyad LIKE ? OR telefon LIKE ? ORDER BY ad_soyad', ["%$ara%", "%$ara%"]);
ust('Hastalar', $k); hata($h);
?>
<form method="post"><?= csrf() ?><input type="hidden" name="id" value="<?= e($d['id'] ?? '') ?>">
<input name="ad_soyad" placeholder="Ad soyad" value="<?= e($d['ad_soyad'] ?? '') ?>" required>
<input name="telefon" placeholder="Telefon" value="<?= e($d['telefon'] ?? '') ?>" required>
<label>Doğum <input type="date" name="dogum_tarihi" value="<?= e($d['dogum_tarihi'] ?? '') ?>" required></label>
<input name="uyari" placeholder="Alerji / hastalık" value="<?= e($d['uyari'] ?? '') ?>">
<button><?= $d ? 'Güncelle' : 'Hasta ekle' ?></button></form>
<form><input name="ara" placeholder="Ad veya telefon" value="<?= e($ara) ?>"><button>Ara</button></form>
<table><tr><th>Ad soyad</th><th>Telefon</th><th>Uyarı</th><th>İşlemler</th></tr>
<?php foreach ($liste as $s): ?>
<tr><td><a href="hasta.php?id=<?= (int)$s['id'] ?>"><?= e($s['ad_soyad']) ?></a></td><td><?= e($s['telefon']) ?></td><td><?= e($s['uyari']) ?></td>
<td><a href="?duzenle=<?= (int)$s['id'] ?>">Düzenle</a> <?= $k['rol'] === 'admin' ? sil_butonu('sil', $s['id']) : '' ?></td></tr>
<?php endforeach ?>
</table>
