<?php
// Koneksi ke SQLite
try {
    $db = new PDO('sqlite:database.sqlite');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Membuat tabel jika belum ada
    $query = "CREATE TABLE IF NOT EXISTS quotes (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                text TEXT NOT NULL,
                author TEXT NOT NULL,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
              )";
    $db->exec($query);

    // Cek apakah database masih kosong, jika ya, isi dengan 20 kata mutiara default
    $check = $db->query("SELECT COUNT(*) FROM quotes")->fetchColumn();
    if ($check == 0) {
        $default_quotes = [
            ["Hiduplah seolah kamu akan mati besok. Belajarlah seolah kamu akan hidup selamanya.", "Mahatma Gandhi"],
            ["Cara terbaik untuk memprediksi masa depan adalah dengan menciptakannya.", "Abraham Lincoln"],
            ["Jangan berjalan di belakangku, aku mungkin tidak akan memimpin. Berjalanlah di sampingku saja.", "Albert Camus"],
            ["Kesuksesan bukanlah akhir, kegagalan bukanlah fatal: keberanian untuk melanjutkan yang utama.", "Winston Churchill"],
            ["Energi dan ketekunan menaklukkan segala hal.", "Benjamin Franklin"],
            ["Pendidikan adalah senjata paling mematikan di dunia, karena dengan itu Anda dapat mengubah dunia.", "Nelson Mandela"],
            ["Usaha dan keberanian tidak cukup tanpa tujuan dan arah perencanaan.", "John F. Kennedy"],
            ["Jangan tanyakan apa yang negara berikan kepadamu, tapi tanyakan apa yang kamu berikan kepada negaramu.", "John F. Kennedy"],
            ["Satu-satunya cara untuk melakukan pekerjaan hebat adalah dengan mencintai apa yang Anda lakukan.", "Steve Jobs"],
            ["Waktu Anda terbatas, jangan sia-siakan dengan hidup dalam hidup orang lain.", "Steve Jobs"],
            ["Kebahagiaan hidup Anda bergantung pada kualitas pikiran Anda.", "Marcus Aurelius"],
            ["Balas dendam terbaik adalah dengan memperbaiki diri sendiri.", "Ali bin Abi Thalib"],
            ["Maka sesungguhnya bersama kesulitan ada kemudahan.", "QS. Al-Insyirah: 5"],
            ["Bukan karena semua ini sulit kita tidak berani, tetapi karena kita tidak berani semua ini menjadi sulit.", "Seneca"],
            ["Keyakinan adalah kunci yang membuka pintu keberhasilan.", "Anonim"],
            ["Tindakan adalah kunci dasar untuk semua kesuksesan.", "Pablo Picasso"],
            ["Mimpi tidak akan menjadi kenyataan melalui sihir; itu membutuhkan keringat, tekad, dan kerja keras.", "Colin Powell"],
            ["Gagal itu biasa, tetapi bangkit setelah gagal itu yang luar biasa.", "Anonim"],
            ["Jangan biarkan hari kemarin merenggut terlalu banyak hari ini.", "Cherokee Proverb"],
            ["Mengetahui saja tidak cukup; kita harus menerapkannya. Keinginan saja tidak cukup; kita harus melakukannya.", "Johann Wolfgang von Goethe"]
        ];

        $stmt = $db->prepare("INSERT INTO quotes (text, author) VALUES (?, ?)");
        foreach ($default_quotes as $q) {
            $stmt->execute($q);
        }
    }
} catch (PDOException $e) {
    die("Koneksi database gagal: " . $e->getMessage());
}
?>