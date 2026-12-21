KÜTÜPHANE YÖNETİM SİSTEMİ (PHP + MySQL)

GEREKSİNİMLER
- XAMPP (veya WAMP / Laragon): Apache + PHP 8 + MySQL/MariaDB

KURULUM
1) Bu klasörü şuraya kopyalayın: C:\xampp\htdocs\kutuphane
2) XAMPP Control Panel'den Apache ve MySQL'i başlatın.
3) Tarayıcıda http://localhost/phpmyadmin adresini açın.
4) Aynı adlı bir "kutuphane" veritabanı varsa önce silin.
5) İçe Aktar sekmesinden kutuphane.sql dosyasını yükleyin.
   (Veritabanı ve örnek veriler otomatik oluşur.)
6) config.php içindeki $DB_PORT değeri 3306'dır.
   MySQL'iniz farklı bir portta çalışıyorsa (ör. 3307) bu değeri değiştirin.
7) Tarayıcıda http://localhost/kutuphane adresini açın.

GİRİŞ BİLGİLERİ
Kullanıcı adı: admin
Şifre:

ÖZELLİKLER
- Görevli girişi ve şifre değiştirme
- Herkese açık üye kayıt sayfası (kayit.php)
- Kitap yönetimi: ekleme, düzenleme, silme, arama, kapak resmi yükleme
- Üye yönetimi: ekleme, düzenleme, silme, arama, tekrarlayan e-posta kontrolü
- Ödünç verme / iade alma ve gecikme takibi
- Ödünç geçmişi (üye, kitap veya tümü)
- Raporlar: en çok ödünç alınan kitaplar, en aktif üyeler,
  kategori dağılımı, aylık ödünç sayısı, geç iade oranı

KLASÖR YAPISI
- assets/   : stil dosyası
- uploads/  : yüklenen kapak resimleri (silmeyin)
- kutuphane.sql : veritabanı (örnek verilerle)

KULLANILAN TEKNOLOJİLER
PHP 8 (PDO), MySQL/MariaDB, HTML, CSS