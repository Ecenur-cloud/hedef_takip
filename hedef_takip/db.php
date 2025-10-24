<?php
$host = "localhost";
$db = "hedef_takip";
$user = "root";    // Kendi kullanıcı adını yaz
$pass = "nur123";        // Kendi şifreni yaz

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Veritabanı bağlantı hatası: " . $e->getMessage());
}
?>