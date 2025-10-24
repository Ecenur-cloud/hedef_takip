<?php
session_start();
include 'db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['error' => 'Giriş yapılmamış']);
    exit;
}

$user_id = $_SESSION['user_id'];

// Kullanıcının tüm hedeflerini al
$stmt = $pdo->prepare("SELECT tamamlandi FROM hedefler WHERE user_id = :user_id");
$stmt->execute(['user_id' => $user_id]);
$hedefler = $stmt->fetchAll(PDO::FETCH_COLUMN);

if (count($hedefler) === 0) {
    echo json_encode(['basariOrani' => 0]);
    exit;
}

$toplam = count($hedefler);
$tamamlanan = array_sum($hedefler);
$oran = round(($tamamlanan / $toplam) * 100);

echo json_encode(['basariOrani' => $oran]);
