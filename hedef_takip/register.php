<?php
include 'db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if ($username && $password) {
        $stmt = $pdo->prepare("SELECT id FROM kullanicilar WHERE username = :username");
        $stmt->execute(['username' => $username]);
        if ($stmt->rowCount() > 0) {
            $error = "Bu kullanıcı adı zaten alınmış.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO kullanicilar (username, password) VALUES (:username, :password)");
            $stmt->execute(['username' => $username, 'password' => $hash]);
            header("Location: login.php");
            exit;
        }
    } else {
        $error = "Lütfen kullanıcı adı ve şifre girin.";
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Kayıt Ol</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body {
            background: linear-gradient(135deg, #3498db, #8e44ad);

            font-family: 'Segoe UI', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .register-container {
            background: #fff;
            padding: 40px 35px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
            max-width: 400px;
            width: 100%;
        }

        .register-container h2 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 25px;
        }

        .register-container input {
            width: 100%;
            padding: 12px 14px;
            margin-bottom: 18px;
            border: 1.5px solid #ddd;
            border-radius: 8px;
            font-size: 16px;
            transition: border-color 0.3s;
        }

        .register-container input:focus {
            border-color: #2ecc71;
            outline: none;
        }

        .register-container button {
            width: 100%;
            padding: 12px;
            background: #2ecc71;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s;
        }

        .register-container button:hover {
            background: #27ae60;
        }

        .register-container .login-link {
            text-align: center;
            margin-top: 15px;
            font-size: 14px;
        }

        .register-container .login-link a {
            color: #2980b9;
            text-decoration: none;
            font-weight: 600;
        }

        .error-box {
            background: #f8d7da;
            color: #721c24;
            border-left: 5px solid #dc3545;
            padding: 10px 15px;
            border-radius: 6px;
            margin-bottom: 20px;
            font-size: 14px;
        }
    </style>
</head>
<body>

<div class="register-container">
    <h2>Kayıt Ol</h2>

    <?php if (!empty($error)): ?>
        <div class="error-box"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="post">
        <input type="text" name="username" placeholder="Kullanıcı Adı" required />
        <input type="password" name="password" placeholder="Şifre" required />
        <button type="submit">Kayıt Ol</button>
    </form>

    <div class="login-link">
        Zaten hesabınız var mı? <a href="login.php">Giriş Yap</a>
    </div>
</div>

</body>
</html>
