<?php
require_once 'config.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $text = trim($_POST['text'] ?? '');
    $author = trim($_POST['author'] ?? '');

    if (!empty($text) && !empty($author)) {
        try {
            $stmt = $db->prepare("INSERT INTO quotes (text, author) VALUES (?, ?)");
            $stmt->execute([$text, $author]);
            $message = "<div class='alert alert-success'>Kata mutiara berhasil ditambahkan!</div>";
        } catch (PDOException $e) {
            $message = "<div class='alert' style='background: rgba(244, 67, 54, 0.3); border: 1px solid #f44336;'>Gagal menyimpan: " . $e->getMessage() . "</div>";
        }
    } else {
        $message = "<div class='alert' style='background: rgba(255, 152, 0, 0.3); border: 1px solid #ff9800;'>Harap isi semua kolom!</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Kata Mutiara</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="container">
        <header>
            <h1>Bagikan Inspirasi Anda</h1>
            <nav>
                <a href="index.php">← Kembali ke Dashboard</a>
            </nav>
        </header>

        <main>
            <div class="form-box">
                <?php echo $message; ?>
                
                <form action="input.php" method="POST">
                    <div class="form-group">
                        <label for="text">Kata Mutiara</label>
                        <textarea id="text" name="text" rows="5" class="form-control" placeholder="Tuliskan kalimat bijak di sini..." required></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="author">Penulis / Tokoh</label>
                        <input type="text" id="author" name="author" class="form-control" placeholder="Nama pencipta atau 'Anonim'" required>
                    </div>
                    
                    <button type="submit" class="btn-submit">Simpan Kata Mutiara</button>
                </form>
            </div>
        </main>
    </div>

</body>
</html>