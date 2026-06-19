<?php
require_once 'Pendaftaran.php';

class PendaftaranKedinasan extends Pendaftaran {
    // Properti tambahan sesuai spesifikasi (dipetakan dari kolom database)
    protected $sk_ikatan_dinas;   // Merepresentasikan skIkatanDinas
    protected $instansi_sponsor;  // Merepresentasikan instansiSponsor

    /**
     * Implementasi Metode Abstrak dari Induk
     * Menghitung total biaya pendaftaran (Jalur kedinasan diset 0 karena ditanggung sponsor)
     */
    // OVERRIDING: Surcharge/biaya tambahan sebesar 25% (dikali 1.25)
    public function hitungTotalBiaya() {
        return 0;
    }

    /**
     * Implementasi Metode Abstrak dari Induk
     * Menampilkan informasi spesifik jalur kedinasan
     */
    public function tampilkanInfoJalur() {
        return "Jalur Pendaftaran: Kedinasan | Instansi Sponsor: " . $this->getInstansiSponsor() . " | No. SK: " . $this->getSkIkatanDinas();
    }

    // ================= GETTER PROPERTI TAMBAHAN =================
    public function getSkIkatanDinas() { 
        return $this->sk_ikatan_dinas; 
    }

    public function getInstansiSponsor() { 
        return $this->instansi_sponsor; 
    }

    // ================= METODE QUERY SPESIFIK =================
    /**
     * Mengambil semua data pendaftaran yang hanya relevan dengan jalur kedinasan
     * @param PDO $db Instance koneksi database PDO
     * @return array Kumpulan objek (Array of PendaftaranKedinasan)
     */
    public static function getDaftarKedinasan($db) {
        // Query SQL spesifik untuk mengambil data jalur kedinasan beserta atribut khususnya
        $query = "SELECT id_pendaftaran, nama_calon, asal_sekolah, nilai_ujian, biaya_pendaftaran_dasar, sk_ikatan_dinas, instansi_sponsor 
                  FROM table_pendaftaran 
                  WHERE jalur_pendaftaran = 'kedinasan'";
        
        $stmt = $db->prepare($query);
        $stmt->execute();
        
        // Memetakan secara otomatis hasil query kolom database ke properti objek class ini
        return $stmt->fetchAll(PDO::FETCH_CLASS, 'PendaftaranKedinasan');
    }
}