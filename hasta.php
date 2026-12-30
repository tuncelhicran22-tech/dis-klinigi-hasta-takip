<?php
require 'config.php';
$k = giris_gerekli();
$hasta = q('SELECT * FROM hastalar WHERE id = ?', [(int)al('id', 'get')])->fetch();
if (!$hasta) git('hastalar.php');
$hid = $hasta['id']; $h = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)al('id');
    if (al('islem') === 'sil') {
        q('DELETE FROM tedaviler WHERE id = ? AND hasta_id = ?', [$id, $hid]);
        git("hasta.php?id=$hid");
    }
    $dis = al('dis_no'); $not = al('aciklama');
    if ($dis !== '' && !preg_match('/^[1-4][1-8]$/', $dis)) $h = 'Diş numarası 11-48 aralığında (FDI) olmalı.';
    elseif ($not === '' || mb_strlen($not) > 2000) $h = 'Açıklama 1-2000 karakter olmalı.';
    else {
        if ($id) q('UPDATE tedaviler SET dis_no=?, aciklama=? WHERE id=? AND hasta_id=?', [$dis, $not, $id, $hid]);
        else q('INSERT INTO tedaviler (hasta_id, tarih, dis_no, aciklama) VALUES (?, CURDATE(), ?, ?)', [$hid, $dis, $not]);
        git("hasta.php?id=$hid");
    }
}
$d = q('SELECT * FROM tedaviler WHERE id = ? AND hasta_id = ?', [(int)al('duzenle', 'get'), $hid])->fetch() ?: [];
ust($hasta['ad_soyad'], $k); hata($h);
echo '<p>' . e($hasta['telefon']) . ', doğum: ' . e($hasta['dogum_tarihi']) . '</p>';
hata($hasta['uyari']);
?>
<h2>Tedavi geçmişi</h2>
<form method="post"><?= csrf() ?><input type="hidden" name="id" value="<?= e($d['id'] ?? '') ?>">
<input name="dis_no" placeholder="Diş no" size="6" value="<?= e($d['dis_no'] ?? '') ?>">
<textarea name="aciklama" cols="40" required><?= e($d['aciklama'] ?? '') ?></textarea>
<button><?= $d ? 'Notu güncelle' : 'Not ekle' ?></button></form>
<table><tr><th>Tarih</th><th>Diş</th><th>Açıklama</th><th>İşlemler</th></tr>
<?php foreach (q('SELECT * FROM tedaviler WHERE hasta_id = ? ORDER BY tarih DESC, id DESC', [$hid]) as $s): ?>
<tr><td><?= e($s['tarih']) ?></td><td><?= e($s['dis_no']) ?></td><td><?= nl2br(e($s['aciklama'])) ?></td>
<td><a href="?id=<?= (int)$hid ?>&amp;duzenle=<?= (int)$s['id'] ?>">Düzenle</a> <?= sil_butonu('sil', $s['id']) ?></td></tr>
<?php endforeach ?>
</table>
