<?php
require_once 'Pendaftaran.php';

class PendaftaranPrestasi extends Pendaftaran {
    // Properti tambahan sesuai spesifikasi (dipetakan dari kolom database)
    protected $jenis_prestasi;  // Merepresentasikan jenisPrestasi
    protected $tingkat_prestasi; // Merepresentasikan tingkatPrestasi

    /**
     * Implementasi Metode Abstrak dari Induk
     * Menghitung total biaya setelah potongan prestasi (Misal: Diskon 50%)
     */
    // OVERRIDING: Potongan/insentif Rp50.000 dari biaya dasar
    public function hitungTotalBiaya() {
        return $this->biaya_pendaftaran_dasar * 0.5;
    }

    /**
     * Implementasi Metode Abstrak dari Induk
     * Menampilkan informasi spesifik jalur prestasi
     */
    public function tampilkanInfoJalur() {
        return "Jalur Pendaftaran: Prestasi | Jenis: " . $this->getJenisPrestasi() . " | Tingkat: " . $this->getTingkatPrestasi();
    }

    // ================= GETTER PROPERTI TAMBAHAN =================
    public function getJenisPrestasi() { 
        return $this->jenis_prestasi; 
    }

    public function getTingkatPrestasi() { 
        return $this->tingkat_prestasi; 
    }

    // ================= METODE QUERY SPESIFIK =================
    /**
     * Mengambil semua data pendaftaran yang hanya relevan dengan jalur prestasi
     * @param PDO $db Instance koneksi database PDO
     * @return array Kumpulan objek (Array of PendaftaranPrestasi)
     */
    public static function getDaftarPrestasi($db) {
        // Query SQL spesifik untuk mengambil data jalur prestasi beserta atribut khususnya
        $query = "SELECT id_pendaftaran, nama_calon, asal_sekolah, nilai_ujian, biaya_pendaftaran_dasar, jenis_prestasi, tingkat_prestasi 
                  FROM table_pendaftaran 
                  WHERE jalur_pendaftaran = 'prestasi'";
        
        $stmt = $db->prepare($query);
        $stmt->execute();
        
        // Memetakan secara otomatis hasil query kolom database ke properti objek class ini
        return $stmt->fetchAll(PDO::FETCH_CLASS, 'PendaftaranPrestasi');
    }
}