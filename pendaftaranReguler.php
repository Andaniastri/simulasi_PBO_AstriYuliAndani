<?php
require_once 'Pendaftaran.php';

class PendaftaranReguler extends Pendaftaran {
    // Properti tambahan sesuai spesifikasi kolom database regular
    protected $pilihan_prodi;
    protected $lokasi_kampus;

    // Implementasi Metode Abstrak

    // OVERRIDING 1:
    // Mengganti/mengimplementasikan metode hitungTotalBiaya() dari kelas induk
    // Reguler  (Dasar: 250.000) -> Total Biaya: Rp 250.000
    public function hitungTotalBiaya() {
        // Jalur reguler membayar biaya pendaftaran dasar penuh
        return $this->biaya_pendaftaran_dasar;
    }

    // OVERRIDING 2:
    // Mengganti/mengimplementasikan metode tampilkanInfoJalur() dari kelas induk
    public function tampilkanInfoJalur() {
        return "Jalur Pendaftaran: Reguler | Prodi: {$this->pilihan_prodi} | Kampus: {$this->lokasi_kampus}";
    }

    // Getter untuk properti tambahan
    public function getPilihanProdi() { return $this->pilihan_prodi; }
    public function getLokasiKampus() { return $this->lokasi_kampus; }

    // Metode Query Spesifik untuk Jalur Reguler
    public static function getDaftarReguler($db) {
        $query = "SELECT id_pendaftaran, nama_calon, asal_sekolah, nilai_ujian, biaya_pendaftaran_dasar, pilihan_prodi, lokasi_kampus 
                  FROM table_pendaftaran 
                  WHERE jalur_pendaftaran = 'regular'";
        
        $stmt = $db->prepare($query);
        $stmt->execute();
        
        // Memetakan hasil query langsung menjadi kumpulan objek (Array of PendaftaranReguler)
        return $stmt->fetchAll(PDO::FETCH_CLASS, 'PendaftaranReguler');
    }
}