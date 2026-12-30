CREATE DATABASE IF NOT EXISTS klinik CHARACTER SET utf8mb4 COLLATE utf8mb4_turkish_ci;
USE klinik;
CREATE TABLE kullanicilar (
  id INT AUTO_INCREMENT PRIMARY KEY,
  kullanici_adi VARCHAR(50) NOT NULL UNIQUE,
  sifre VARCHAR(255) NOT NULL,
  rol ENUM('admin','kullanici') NOT NULL DEFAULT 'kullanici'
);
CREATE TABLE hastalar (
  id INT AUTO_INCREMENT PRIMARY KEY,
  ad_soyad VARCHAR(100) NOT NULL,
  telefon VARCHAR(20) NOT NULL,
  dogum_tarihi DATE NOT NULL,
  uyari VARCHAR(255) NOT NULL DEFAULT ''
);
CREATE TABLE randevular (
  id INT AUTO_INCREMENT PRIMARY KEY,
  hasta_id INT NOT NULL,
  tarih DATE NOT NULL,
  saat TIME NOT NULL,
  islem VARCHAR(100) NOT NULL,
  UNIQUE (tarih, saat),
  FOREIGN KEY (hasta_id) REFERENCES hastalar(id) ON DELETE CASCADE
);
CREATE TABLE tedaviler (
  id INT AUTO_INCREMENT PRIMARY KEY,
  hasta_id INT NOT NULL,
  tarih DATE NOT NULL,
  dis_no VARCHAR(2) NOT NULL DEFAULT '',
  aciklama TEXT NOT NULL,
  FOREIGN KEY (hasta_id) REFERENCES hastalar(id) ON DELETE CASCADE
);
