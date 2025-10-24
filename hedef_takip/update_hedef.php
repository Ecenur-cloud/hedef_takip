<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'], $_POST['tamamlandi'])) {
    $id = (int)$_POST['id'];
    $tamamlandi = (int)$_POST['tamamlandi'];

    $stmt = $pdo->prepare("UPDATE hedefler SET tamamlandi = :tamamlandi WHERE id = :id");
    $stmt->execute(['tamamlandi' => $tamamlandi, 'id' => $id]);

    echo "success";
} else {
    echo "error";
}
