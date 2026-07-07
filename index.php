<?php
require_once 'config.php';

// Ambil semua kata mutiara dari database, urutkan dari yang terbaru
$stmt = $db->query("SELECT * FROM quotes ORDER BY id DESC");
$quotes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Kata Mutiara Elegan</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,400;0,600;1,400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
</head>
<body>

    <div class="container">
        <header>
            <h1>Mudita Quotes</h1>
            <p style="margin-bottom: 20px; opacity: 0.7;">Kumpulan untaian kalimat bijak penuh makna dan motivasi</p>
            <nav>
                <a href="input.php">+ Tambah Kata Mutiara</a>
            </nav>
        </header>

        <main class="quote-grid">
            <?php if (count($quotes) > 0): ?>
                <?php foreach ($quotes as $quote): ?>
                    <div class="quote-card" data-aos="fade-up">
                        <div class="quote-text">
                            "<?php echo htmlspecialchars($quote['text']); ?>"
                        </div>
                        <div class="quote-author">
                            — <?php echo htmlspecialchars($quote['author']); ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p style="text-align: center; grid-column: 1/-1;">Belum ada kata mutiara tersedia.</p>
            <?php endif; ?>
        </main>
    </div>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 800, // Durasi animasi dalam milidetik
            once: true     // Animasi berjalan sekali saja saat di-scroll
        });
    </script>
</body>
</html>