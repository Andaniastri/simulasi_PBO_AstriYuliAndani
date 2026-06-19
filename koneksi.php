<?php
try {
    // Koneksi ke database
    $pdo = new PDO("mysql:host=localhost;dbname=db_simulasi_pbo_trpl1a_astriyuliandani", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Jika baris di atas sukses, kalimat ini langsung muncul
    echo "Koneksi berhasil!";

} catch (PDOException $e) {
    // Jika gagal, hentikan program dan munculkan error-nya
    die("Koneksi gagal: " . $e->getMessage());
}

// --- Sisa kode Anda di bawah (Ambil data dari table_tiket) ---

?>