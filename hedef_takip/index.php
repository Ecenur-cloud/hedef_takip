<?php
include 'db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Yeni hedef ekle
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['baslik'])) {
    $baslik = trim($_POST['baslik']);
    if ($baslik !== "") {
        $stmt = $pdo->prepare("INSERT INTO hedefler (user_id, baslik) VALUES (:user_id, :baslik)");
        $stmt->execute([
            'user_id' => $user_id,
            'baslik' => $baslik
        ]);

        header("Location: index.php");
        exit;
    }
}

// Kullanıcıya ait hedefleri çek
$stmt = $pdo->prepare("SELECT * FROM hedefler WHERE user_id = :user_id ORDER BY tarih DESC");
$stmt->execute(['user_id' => $user_id]);
$hedefler = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="tr">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title></title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            background: linear-gradient(135deg, #3498db, #8e44ad);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #333;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 20px;
            justify-content: center;
        }

        .container {
            background: white;
            max-width: 700px;
            width: 100%;
            padding: 30px 40px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            border-radius: 12px;
        }

        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        header h1 {
            font-weight: 700;
            color: #2c3e50;
        }

        header a.logout-btn {
            background: #e74c3c;
            color: white;
            padding: 8px 14px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 600;
            transition: background-color 0.3s ease;
        }

        header a.logout-btn:hover {
            background: #c0392b;
        }

        form {
            display: flex;
            gap: 12px;
            margin-bottom: 30px;
        }

        form input[type="text"] {
            flex-grow: 1;
            padding: 12px 16px;
            font-size: 16px;
            border: 2px solid #ddd;
            border-radius: 8px;
            transition: border-color 0.3s ease;
        }

        form input[type="text"]:focus {
            border-color: #3498db;
            outline: none;
        }

        form button {
            background: #3498db;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        form button:hover {
            background: #2980b9;
        }

        .content-wrapper {
            display: flex;
            gap: 30px;
            align-items: flex-start;
        }

        .sil-btn {
            background: #f44336;
            color: white;
            border: none;
            padding: 6px 10px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
            font-size: 14px;
            transition: background-color 0.3s ease;
        }

        .sil-btn:hover {
            background-color: #c0392b;
        }

        #hedefListesi {
            flex: 1;
            max-height: 400px;
            overflow-y: auto;
            padding-right: 8px;
            list-style: none;
        }

        #hedefListesi li {
            background: #f5f7fa;
            border-radius: 10px;
            padding: 14px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.06);
            transition: background-color 0.3s ease;
            font-size: 16px;
        }

        #hedefListesi li.tamamlandi {
            background: #d4edda;
            color: #2e7d32;
            text-decoration: line-through;
            font-style: italic;
        }

        #hedefListesi li:hover {
            background: #e1e8f0;
        }

        #hedefListesi input[type="checkbox"] {
            width: 20px;
            height: 20px;
            cursor: pointer;
            accent-color: #3498db;
        }

        .grafik-container {
            width: 320px;
            background: #f5f7fa;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 1px 5px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        h2#basariOranMetin {
            text-align: center;
            font-weight: 700;
            margin-bottom: 15px;
            color: #34495e;
            font-size: 20px;
        }

        canvas#basariGrafik {
            display: block;
            margin: 0 auto;
            max-width: 280px;
            max-height: 280px;
        }

        .motivation {
            padding: 16px;
            background-color: #d1ecf1;
            border-left: 5px solid #17a2b8;
            border-radius: 8px;
            margin-top: 25px;
            font-weight: 600;
            color: #0c5460;
            text-align: center;
            display: none;
            font-size: 16px;
        }

        /* Scrollbar styling for hedef list */
        #hedefListesi::-webkit-scrollbar {
            width: 8px;
        }

        #hedefListesi::-webkit-scrollbar-thumb {
            background-color: #3498db;
            border-radius: 4px;
        }

        /* Responsive */
        @media (max-width: 750px) {
            .content-wrapper {
                flex-direction: column;
            }

            .grafik-container {
                width: 100%;
                max-width: none;
                margin-top: 25px;
            }
        }
    </style>
</head>

<body>

    <div class="container">
        <header>
            <h1>Hedef Takip - Hoşgeldin <?= htmlspecialchars($_SESSION['username']) ?></h1>
            <a href="logout.php" class="logout-btn">Çıkış Yap</a>
        </header>

        <form method="post" action="">
            <input type="text" name="baslik" placeholder="Yeni hedefinizi yazın..." required autocomplete="off" />
            <button type="submit">Ekle</button>
        </form>

        <div class="content-wrapper">
            <ul id="hedefListesi">
                <?php foreach ($hedefler as $hedef): ?>
                    <li data-id="<?= $hedef['id'] ?>" class="<?= $hedef['tamamlandi'] ? 'tamamlandi' : '' ?>">
                        <span class="editable-text"><?= htmlspecialchars($hedef['baslik']) ?></span>
                        <input class="edit-input" type="text" style="display:none; margin-left:10px;" />

                        <div style="display: flex; align-items: center; gap: 8px;">
                            <input type="checkbox" class="tamamlaCheckbox" <?= $hedef['tamamlandi'] ? 'checked' : '' ?> />
                            <button class="sil-btn" style="margin-left:10px; background:#e74c3c; color:white; border:none; border-radius:5px; cursor:pointer;">✖</button>

                        </div>
                    </li>

                <?php endforeach; ?>
            </ul>

            <div class="grafik-container">
                <h2 id="basariOranMetin">Başarı Oranınız: 0%</h2>
                <canvas id="basariGrafik" width="300" height="300"></canvas>
            </div>
        </div>

        <div class="motivation" id="motivationMessage">Tebrikler! Bir hedef tamamladınız! 🎉</div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        //konfeti patlama fonksiyonu 
        function konfetiPatlat() {
            confetti({
                particleCount: 500, // Parçacık sayısı arttı
                spread: 200, // Yayılma açısı genişletildi
                startVelocity: 60, // Daha hızlı çıkış
                gravity: 0.5, // Daha yavaş düşüş
                ticks: 500, // Daha uzun süre görünür
                origin: {
                    y: 0.6
                }
            });
        }
        

        // Chart.js setup
        const ctx = document.getElementById('basariGrafik').getContext('2d');
        let chart = new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Tamamlandı', 'Tamamlanmadı'],
                datasets: [{
                    label: 'Başarı Oranı',
                    data: [0, 100],
                    backgroundColor: ['#4caf50', '#e0e0e0'],
                    hoverOffset: 8
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            font: {
                                size: 14
                            }
                        }
                    },
                    tooltip: {
                        enabled: true
                    }
                }
            }
        });

        function guncelleGrafik() {
            fetch('istatistik.php')
                .then(res => res.json())
                .then(data => {
                    if (!data.error) {
                        chart.data.datasets[0].data = [data.basariOrani, 100 - data.basariOrani];
                        chart.update();
                        document.getElementById('basariOranMetin').textContent = `Başarı Oranınız: ${data.basariOrani}%`;
                        if (data.basariOrani === 100) {
                            konfetiPatlat();
                        }
                    }
                });
        }

        function showMotivation() {
            const messages = [
                "Harikasın, devam et!",
                "Hedefini tamamladın, tebrikler!",
                "Başarıya giden yolda bir adım daha!",
                "Çok iyi gidiyorsun, pes etme!",
                "Motivasyonunu yüksek tut, süpersin!"
            ];
            const randomMessage = messages[Math.floor(Math.random() * messages.length)];
            const msg = document.getElementById('motivationMessage');
            msg.textContent = randomMessage;
            msg.style.display = 'block';
            setTimeout(() => {
                msg.style.display = 'none';
            }, 3000);
        }
        document.querySelectorAll('#hedefListesi li').forEach(li => {
            const span = li.querySelector('.editable-text');
            const input = li.querySelector('.edit-input');
            const hedefId = li.getAttribute('data-id');

            // Span'a çift tıklayınca input göster, span gizle
            span.addEventListener('dblclick', () => {
                input.value = span.textContent;
                span.style.display = 'none';
                input.style.display = 'inline-block';
                input.focus();
            });

            // Input'tan çıkınca (blur), değişiklik varsa kaydet
            input.addEventListener('blur', () => {
                const yeniYazi = input.value.trim();
                if (yeniYazi && yeniYazi !== span.textContent) {
                    // Ajax ile güncelle
                    fetch('update_hedef_baslik.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded'
                        },
                        body: `id=${hedefId}&baslik=${encodeURIComponent(yeniYazi)}`
                    }).then(res => res.text()).then(res => {
                        // Başarılı ise ekranda göster
                        span.textContent = yeniYazi;
                    }).catch(err => {
                        alert('Güncelleme başarısız!');
                    });
                }
                input.style.display = 'none';
                span.style.display = 'inline';
            });

            // İstersen Enter ile kaydetmek için:
            input.addEventListener('keydown', e => {
                if (e.key === 'Enter') {
                    input.blur();
                }
            });
        });
        document.querySelectorAll('.sil-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                const li = btn.closest('li');
                const hedefId = li.getAttribute('data-id');

                if (confirm('Bu hedefi silmek istediğinize emin misiniz?')) {
                    fetch('delete_hedef.php', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/x-www-form-urlencoded'
                            },
                            body: `id=${hedefId}`
                        }).then(res => res.text())
                        .then(res => {
                            if (res === 'OK') {
                                li.remove();
                                guncelleGrafik(); // başarı oranını güncelle
                            } else {
                                alert('Silme işlemi başarısız oldu!');
                            }
                        }).catch(() => alert('Bir hata oluştu!'));
                }
            });
        });

        document.querySelectorAll('.tamamlaCheckbox').forEach(chk => {
            chk.addEventListener('change', function() {
                const li = this.closest('li');
                const hedefId = li.getAttribute('data-id');
                const tamamlandi = this.checked ? 1 : 0;

                fetch('update_hedef.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded'
                        },
                        body: 'id=' + hedefId + '&tamamlandi=' + tamamlandi
                    })
                    .then(response => response.text())
                    .then(data => {
                        if (tamamlandi) {
                            li.classList.add('tamamlandi');
                            showMotivation();
                        } else {
                            li.classList.remove('tamamlandi');
                        }
                        guncelleGrafik();
                    });
            });
        });

        // Sayfa açılır açılmaz grafik güncelle
        guncelleGrafik();
    </script>

</body>

</html>