<?php

// Menggunakan kata kunci 'abstract' untuk membuat class abstrak
abstract class Pendaftaran {
    // Properti yang memetakan kolom dari database
    protected $id_pendaftaran;
    protected $nama_calon;
    protected $asal_sekolah;
    protected $nilai_ujian;
    protected $biaya_pendaftaran_dasar;

    // Constructor untuk menginisialisasi properti saat objek dibuat
    public function __construct($id_pendaftaran, $nama_calon, $asal_sekolah, $nilai_ujian, $biaya_pendaftaran_dasar) {
        $this->id_pendaftaran = $id_pendaftaran;
        $this->nama_calon = $nama_calon;
        $this->asal_sekolah = $asal_sekolah;
        $this->nilai_ujian = $nilai_ujian;
        $this->biaya_pendaftaran_dasar = $biaya_pendaftaran_dasar;
    }

    // Getter untuk mengakses properti yang dilindungi (protected)
    public function getIdPendaftaran() { return $this->id_pendaftaran; }
    public function getNamaCalon() { return $this->nama_calon; }
    public function getAsalSekolah() { return $this->asal_sekolah; }
    public function getNilaiUjian() { return $this->nilai_ujian; }
    public function getBiayaPendaftaranDasar() { return $this->biaya_pendaftaran_dasar; }

    // ================= METODE ABSTRAK =================
    // Metode ini tidak memiliki body ({}) dan WAJIB diimplementasikan 
    // oleh class anak (Regular, Prestasi, Kedinasan) nanti.
    
    abstract public function hitungTotalBiaya();
    abstract public function tampilkanInfoJalur();
}