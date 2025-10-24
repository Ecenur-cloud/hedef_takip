<?php
include "db.php";
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM hedefler WHERE id = ? AND user_id = ?");
$stmt->execute([$id, $_SESSION['user_id']]);
$hedef = $stmt->fetch();

if (!$hedef) {
    echo "Hedef bulunamadı.";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $metin = trim($_POST['metin']);
    $stmt = $pdo->prepare("UPDATE hedefler SET metin = ? WHERE id = ? AND user_id = ?");
    $stmt->execute([$metin, $id, $_SESSION['user_id']]);
    header("Location: index.php");
    exit;
}
?>

<form method="post">
    <textarea name="metin" rows="3" cols="50"><?= htmlspecialchars($hedef['metin']) ?></textarea><br>
    <button type="submit">Kaydet</button>
</form>
