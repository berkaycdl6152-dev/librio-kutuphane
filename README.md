LIBRIO – Kütüphane Yönetim Sistemi

PHP ve MySQL ile geliştirilmiş web tabanlı kütüphane sitesi.

Canlı site: https://librio.is-great.net

Özellikler
Herkese açık kitap kataloğu
Online üyelik kaydı
Kitap ve üye yönetimi
Ödünç takibi, geçmiş ve rapor sayfaları
Yönetici girişi ve şifre değiştirme
İletişim sayfası
Kullanılan Teknolojiler

PHP (PDO), MySQL, HTML, CSS

Güvenlik
Şifreler password_hash() ile saklanır.
Formlardan gelen veriler PDO prepared statement ile sorgulanır.
Kayıt formunda botlara karşı gizli alan kullanılır.
Kurulum (XAMPP)
Dosyaları htdocs/librio klasörüne kopyalayın.
phpMyAdmin'de kutuphane adında bir veritabanı oluşturun ve database.sql dosyasını içe aktarın.
config.example.php dosyasını config.php adıyla kopyalayıp bilgileri doldurun (XAMPP varsayılanı: localhost, root, boş şifre).
users tablosuna bir yönetici ekleyin. password_hash sütununa PHP'nin password_hash() çıktısını yazın.
Yerelde çalıştırmak için .htaccess içindeki yönlendirme satırlarını kaldırın.
Tarayıcıda http://localhost/librio adresini açın.
Ekran Görüntüleri
<img width="1920" height="1080" alt="Ekran Görüntüsü (250)" src="https://github.com/user-attachments/assets/cd93dfcf-3cc7-45c2-a265-2469f6939d40" />
<img width="1920" height="1080" alt="Ekran Görüntüsü (251)" src="https://github.com/user-attachments/assets/c29023f8-b338-46aa-91bc-234800861170" />
<img width="1920" height="1080" alt="Ekran Görüntüsü (252)" src="https://github.com/user-attachments/assets/3679c6e9-2aab-45ea-a8dc-7e4dcb7f852d" />
<img width="1920" height="1080" alt="Ekran Görüntüsü (253)" src="https://github.com/user-attachments/assets/8a913bf6-f2c8-4d7d-bbf0-1e77fafc751f" />
<img width="1920" height="1080" alt="Ekran Görüntüsü (254)" src="https://github.com/user-attachments/assets/02a0d430-db0f-4acf-a8ee-54ebd3e1db04" />
<img width="1920" height="1080" alt="Ekran Görüntüsü (255)" src="https://github.com/user-attachments/assets/4e7fa005-2549-4d8d-bb75-9be7f2a690ba" />
<img width="1920" height="1080" alt="Ekran Görüntüsü (256)" src="https://github.com/user-attachments/assets/ef4ea8c4-e756-433f-abb8-b50ae17fa4f1" />
<img width="1920" height="1080" alt="Ekran Görüntüsü (257)" src="https://github.com/user-attachments/assets/fdf1ab3f-f2b7-4025-8edb-00bdf5226b8d" />
<img width="1920" height="1080" alt="Ekran Görüntüsü (258)" src="https://github.com/user-attachments/assets/0aa3bda0-cae4-4e14-ad3b-813d65f47327" />


