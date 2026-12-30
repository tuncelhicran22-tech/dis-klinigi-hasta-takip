<?php
require 'config.php';
$k = giris_gerekli();
$h = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)al('id');
    if (al('islem') === 'sil') { q('DELETE FROM randevular WHERE id = ?', [$id]); git('randevular.php'); }
    $hid = (int)al('hasta_id'); $t = al('tarih'); $s = al('saat'); $i = al('islem_adi');
    if (!q('SELECT id FROM hastalar WHERE id = ?', [$hid])->fetch()) $h = 'Hasta seçin.';
    elseif (!tarih_gecerli($t) || !preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', $s)) $h = 'Tarih veya saat geçersiz.';
    elseif ($i === '' || mb_strlen($i) > 100) $h = 'İşlem 1-100 karakter olmalı.';
    else {
        try {
            if ($id) q('UPDATE randevular SET hasta_id=?, tarih=?, saat=?, islem=? WHERE id=?', [$hid, $t, $s, $i, $id]);
            else q('INSERT INTO randevular (hasta_id, tarih, saat, islem) VALUES (?,?,?,?)', [$hid, $t, $s, $i]);
            git("randevular.php?tarih=$t");
        } catch (PDOException $x) {
            if ($x->getCode() !== '23000') throw $x;
            $h = 'Bu tarih ve saat dolu.';
        }
    }
}
$d = q('SELECT * FROM randevular WHERE id = ?', [(int)al('duzenle', 'get')])->fetch() ?: [];
$gun = al('tarih', 'get');
$sql = 'SELECT r.*, h.ad_soyad FROM randevular r JOIN hastalar h ON h.id = r.hasta_id';
$liste = tarih_gecerli($gun)
    ? q("$sql WHERE r.tarih = ? ORDER BY r.saat", [$gun])
    : q("$sql WHERE r.tarih >= CURDATE() ORDER BY r.tarih, r.saat");
ust('Randevu takvimi', $k); hata($h);
?>
<form method="post"><?= csrf() ?><input type="hidden" name="id" value="<?= e($d['id'] ?? '') ?>">
<select name="hasta_id" required><option value="">Hasta seçin</option>
<?php foreach (q('SELECT id, ad_soyad FROM hastalar ORDER BY ad_soyad') as $p): ?>
<option value="<?= (int)$p['id'] ?>" <?= ($d['hasta_id'] ?? 0) == $p['id'] ? 'selected' : '' ?>><?= e($p['ad_soyad']) ?></option>
<?php endforeach ?></select>
<input type="date" name="tarih" value="<?= e($d['tarih'] ?? '') ?>" required>
<input type="time" name="saat" value="<?= e(substr($d['saat'] ?? '', 0, 5)) ?>" required>
<input name="islem_adi" placeholder="İşlem" value="<?= e($d['islem'] ?? '') ?>" required>
<button><?= $d ? 'Güncelle' : 'Randevu ekle' ?></button></form>
<form><input type="date" name="tarih" value="<?= e($gun) ?>"><button>Güne göre filtrele</button> <a href="randevular.php">Yaklaşanlar</a></form>
<table><tr><th>Tarih</th><th>Saat</th><th>Hasta</th><th>İşlem</th><th>İşlemler</th></tr>
<?php foreach ($liste as $s): ?>
<tr><td><?= e($s['tarih']) ?></td><td><?= e(substr($s['saat'], 0, 5)) ?></td><td><?= e($s['ad_soyad']) ?></td><td><?= e($s['islem']) ?></td>
<td><a href="?duzenle=<?= (int)$s['id'] ?>">Düzenle</a> <?= sil_butonu('sil', $s['id']) ?></td></tr>
<?php endforeach ?>
</table>
