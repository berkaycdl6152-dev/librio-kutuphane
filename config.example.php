<?php
session_start();

try {
    $pdo = new PDO(
        "mysql:host=SUNUCU_BURAYA;dbname=VERITABANI_BURAYA;charset=utf8mb4",
        "KULLANICI_BURAYA",
        "SIFRE_BURAYA",
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $ex) {
    exit('Veritabanı bağlantı hatası.');
}

function e($s) {
    return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}

function flash($m) {
    $_SESSION['msg'] = $m;
}

function go($url) {
    header("Location: $url");
    exit;
}