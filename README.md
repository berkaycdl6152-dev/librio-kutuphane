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
<img width="1920" height="1080" alt="Ekran Görüntüsü (170)" src="https://github.com/user-attachments/assets/eed87ebd-7f37-4f83-9978-d56ffd1f74c0" />
<img width="1920" height="1080" alt="Ekran Görüntüsü (172)" src="https://github.com/user-attachments/assets/ae5efba4-aeb0-4464-91aa-ccfaba99545d" />
<img width="1920" height="1080" alt="Ekran Görüntüsü (173)" src="https://github.com/user-attachments/assets/bf9647ab-e2ff-4f08-82e5-0049e9e37d8c" />
<img width="1920" height="1080" alt="Ekran Görüntüsü (171)" src="https://github.com/user-attachments/assets/863544db-d5af-4855-972e-33f834317bf2" />
<img width="1920" height="1080" alt="Ekran Görüntüsü (174)" src="https://github.com/user-attachments/assets/8d8a7d85-ee45-4f28-8f6b-ce94258f0848" />
<img width="1920" height="1080" alt="Ekran Görüntüsü (175)" src="https://github.com/user-attachments/assets/10a544bd-76e6-4997-ad55-6b938681781b" />
<img width="1920" height="1080" alt="Ekran Görüntüsü (176)" src="https://github.com/user-attachments/assets/71cd4b20-bec9-4996-b317-80faa0cb71e5" />
<img width="1920" height="1080" alt="Ekran Görüntüsü (177)" src="https://github.com/user-attachments/assets/f5d1ac65-6579-4fe9-9129-c2247b890044" />

