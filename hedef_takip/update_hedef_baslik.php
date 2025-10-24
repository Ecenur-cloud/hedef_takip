<?php
include 'db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'], $_POST['baslik'])) {
    $id = (int)$_POST['id'];
    $baslik = trim($_POST['baslik']);

    if ($baslik !== '') {
        $stmt = $pdo->prepare("UPDATE hedefler SET baslik = :baslik WHERE id = :id AND user_id = :user_id");
        $stmt->execute([
            ':baslik' => $baslik,
            ':id' => $id,
            ':user_id' => $_SESSION['user_id']
        ]);
        echo 'OK';
        exit;
    }
}

http_response_code(400);
echo 'Hata';
