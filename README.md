# Diş Kliniği Hasta Takip Sistemi

Bu proje Dicle Üniversitesi Ergani MYO 2026-2027 Güz Dönemi İnternet Programcılığı 2 dersi kapsamında gerçekleştirilmiştir.

## İçindekiler
- [Özellikler](#özellikler)
- [Veritabanı](#veritabanı)
- [Kurulum](#kurulum)
- [Roller](#roller)
- [Güvenlik](#güvenlik)
- [Ekran Görüntüleri](#ekran-görüntüleri)

## Özellikler
Hasta kayıt kartı, randevu takvimi ve tedavi geçmişi notları (ekleme, listeleme, güncelleme, silme).

## Veritabanı
`kullanicilar`, `hastalar`, `randevular`, `tedaviler`. Randevu ve tedaviler hastaya yabancı anahtarla bağlıdır.

## Kurulum
1. XAMPP'te Apache ve MySQL'i başlatın (PHP 8+).
2. Proje klasörünü `htdocs/klinik` olarak kopyalayın.
3. phpMyAdmin > İçe Aktar ile `klinik.sql` dosyasını yükleyin.
4. `http://localhost/klinik/kurulum.php` adresinden ilk yöneticiyi oluşturun.
5. `http://localhost/klinik/` adresinden giriş yapın.

## Roller
- Admin: tüm işlemler, hasta silme ve kullanıcı yönetimi.
- Kullanıcı: hasta ekleme/güncelleme, randevu ve tedavi işlemleri.

## Güvenlik
PDO prepared statements, `htmlspecialchars()`, `password_hash()`, CSRF belirteci ve sunucu tarafı doğrulama.

## Ekran Görüntüleri
![Giriş](ekran/giris.png)
![Hastalar](ekran/hastalar.png)
![Randevular](ekran/randevular.png)
![Tedavi geçmişi](ekran/tedavi.png)
