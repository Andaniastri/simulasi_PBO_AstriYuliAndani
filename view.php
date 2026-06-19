<?php
// Mengaktifkan output buffering untuk menangkap dan menghapus teks bocor seperti "Koneksi Berhasil" dari file koneksi
ob_start();

// 1. Sesuaikan path file koneksi database proseduralmu
require_once 'koneksi.php'; 

// Bersihkan pesan "Koneksi Berhasil" atau output teks lain yang keluar dari file koneksi.php
ob_clean();

// 2. Import file model kelas anak
require_once 'pendaftaranReguler.php';
require_once 'pendaftaranPrestasi.php';
require_once 'pendaftaranKedinasan.php';

/**
 * AMBIL DATA BERBASIS ASSOC AGAR AMAN DARI CONSTRUCTOR INDUK,
 * LALU KITA MAP SECARA BERSIH DAN AMAN MENGGUNAKAN REFLECTION
 */

// --- 1. AMBIL DATA JALUR REGULER ---
$stmtReg = $pdo->query("SELECT * FROM table_pendaftaran WHERE jalur_pendaftaran = 'regular'");
$listReguler = [];
while ($row = $stmtReg->fetch(PDO::FETCH_ASSOC)) {
    $mhs = new PendaftaranReguler(
        $row['id_pendaftaran'], 
        $row['nama_calon'], 
        $row['asal_sekolah'], 
        $row['nilai_ujian'], 
        $row['biaya_pendaftaran_dasar']
    );

    $ref = new ReflectionClass($mhs);
    
    $p1 = $ref->getProperty('pilihan_prodi');
    $p1->setAccessible(true);
    $p1->setValue($mhs, $row['pilihan_prodi'] ?? '');

    $p2 = $ref->getProperty('lokasi_kampus');
    $p2->setAccessible(true);
    $p2->setValue($mhs, $row['lokasi_kampus'] ?? '');

    $listReguler[] = $mhs;
}

// --- 2. AMBIL DATA JALUR PRESTASI ---
$stmtPres = $pdo->query("SELECT * FROM table_pendaftaran WHERE jalur_pendaftaran = 'prestasi'");
$listPrestasi = [];
while ($row = $stmtPres->fetch(PDO::FETCH_ASSOC)) {
    $mhs = new PendaftaranPrestasi(
        $row['id_pendaftaran'], 
        $row['nama_calon'], 
        $row['asal_sekolah'], 
        $row['nilai_ujian'], 
        $row['biaya_pendaftaran_dasar']
    );

    $ref = new ReflectionClass($mhs);
    
    $p1 = $ref->getProperty('jenis_prestasi');
    $p1->setAccessible(true);
    $p1->setValue($mhs, $row['jenis_prestasi'] ?? '');

    $p2 = $ref->getProperty('tingkat_prestasi');
    $p2->setAccessible(true);
    $p2->setValue($mhs, $row['tingkat_prestasi'] ?? '');

    $listPrestasi[] = $mhs;
}

// --- 3. AMBIL DATA JALUR KEDINASAN ---
$stmtKed = $pdo->query("SELECT * FROM table_pendaftaran WHERE jalur_pendaftaran = 'kedinasan'");
$listKedinasan = [];
while ($row = $stmtKed->fetch(PDO::FETCH_ASSOC)) {
    $mhs = new PendaftaranKedinasan(
        $row['id_pendaftaran'], 
        $row['nama_calon'], 
        $row['asal_sekolah'], 
        $row['nilai_ujian'], 
        $row['biaya_pendaftaran_dasar']
    );

    $ref = new ReflectionClass($mhs);
    
    $p1 = $ref->getProperty('sk_ikatan_dinas');
    $p1->setAccessible(true);
    $p1->setValue($mhs, $row['sk_ikatan_dinas'] ?? '');

    $p2 = $ref->getProperty('instansi_sponsor');
    $p2->setAccessible(true);
    $p2->setValue($mhs, $row['instansi_sponsor'] ?? '');

    $listKedinasan[] = $mhs;
}

// Hitung total untuk widget dashboard
$countReg = count($listReguler);
$countPres = count($listPrestasi);
$countKed = count($listKedinasan);
$totalPendaftar = $countReg + $countPres + $countKed;

// Hitung persentase untuk grafik batang di halaman overview
$pctReg = $totalPendaftar > 0 ? ($countReg / $totalPendaftar) * 100 : 0;
$pctPres = $totalPendaftar > 0 ? ($countPres / $totalPendaftar) * 100 : 0;
$pctKed = $totalPendaftar > 0 ? ($countKed / $totalPendaftar) * 100 : 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard PMB - Sistem Informasi Pendaftaran</title>
    <style>
        :root {
            --bg-primary: #f4f6f9;
            --sidebar-bg: #2c3e50;
            --text-light: #ecf0f1;
            --card-bg: #ffffff;
            --primary-color: #3498db;
            --success-color: #2ecc71;
            --warning-color: #f1c40f;
            --total-color: #9b59b6;
            --text-dark: #333333;
            --border-color: #e2e8f0;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background-color: var(--bg-primary); color: var(--text-dark); display: flex; min-height: 100vh; }

        /* Sidebar Layout - Tanpa Kotak Operator */
        .sidebar { width: 260px; background-color: var(--sidebar-bg); color: var(--text-light); padding: 30px 20px; flex-shrink: 0; }
        .sidebar h3 { font-size: 1.2rem; margin-bottom: 35px; text-align: center; color: var(--primary-color); letter-spacing: 1px; font-weight: 700; border-bottom: 1px solid rgba(255,255,255,0.1); padding-bottom: 15px; }
        
        /* Sidebar Tab Buttons */
        .tab-btn { width: 100%; text-align: left; padding: 12px 15px; display: block; color: #b8c7ce; background: transparent; border: none; border-radius: 4px; margin-bottom: 8px; font-size: 0.95rem; cursor: pointer; transition: all 0.3s; }
        .tab-btn.active { background-color: var(--primary-color); color: white; font-weight: bold; box-shadow: 0 2px 5px rgba(0,0,0,0.2); }
        .tab-btn:hover:not(.active) { background: rgba(255,255,255,0.08); color: #fff; }

        /* Main Content Layout */
        .main-content { flex-grow: 1; padding: 30px; overflow-y: auto; }
        .header-dash { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; border-bottom: 1px solid var(--border-color); padding-bottom: 15px; }
        .header-dash h1 { font-size: 1.8rem; color: #2c3e50; }
        .date-badge { background: #e1e8ed; padding: 6px 12px; border-radius: 20px; font-size: 0.85rem; color: #555; font-weight: 600; }

        /* Cards Statistik */
        .cards-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px; margin-bottom: 35px; }
        .card-stat { background: var(--card-bg); padding: 20px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); border-left: 5px solid var(--primary-color); cursor: pointer; transition: transform 0.2s, box-shadow 0.2s; }
        .card-stat:hover { transform: translateY(-3px); box-shadow: 0 6px 12px rgba(0,0,0,0.1); }
        .card-stat.reguler { border-left-color: var(--primary-color); }
        .card-stat.prestasi { border-left-color: var(--warning-color); }
        .card-stat.kedinasan { border-left-color: var(--success-color); }
        .card-stat.total { border-left-color: var(--total-color); }
        .card-stat .title { font-size: 0.85rem; color: #7f8c8d; text-transform: uppercase; font-weight: bold; }
        .card-stat .value { font-size: 1.8rem; font-weight: bold; color: #2c3e50; margin-top: 5px; }

        /* Tab Content Panel */
        .tab-panel { display: none; }
        .tab-panel.active { display: block; animation: fadeIn 0.4s ease-in-out; }

        /* Data Tables Container */
        .data-card { background: var(--card-bg); border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); padding: 20px; margin-bottom: 30px; }
        .data-card h2 { font-size: 1.25rem; color: #2c3e50; margin-bottom: 15px; display: flex; align-items: center; justify-content: space-between; }
        .badge-count { font-size: 0.8rem; background: #edf2f7; padding: 4px 10px; border-radius: 12px; color: #4a5568; font-weight: bold; }

        /* Gaya Visual Chart Batang CSS */
        .chart-container { background: #f8fafc; border: 1px solid var(--border-color); border-radius: 8px; padding: 20px; margin-bottom: 25px; }
        .chart-row { margin-bottom: 15px; }
        .chart-label { display: flex; justify-content: space-between; font-size: 0.9rem; font-weight: 600; margin-bottom: 5px; }
        .chart-bar-bg { background: #e2e8f0; height: 12px; border-radius: 6px; overflow: hidden; }
        .chart-bar-fill { height: 100%; border-radius: 6px; }

        /* Responsive Table styling */
        .table-responsive { width: 100%; overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; text-align: left; font-size: 0.9rem; }
        th { background-color: #f8fafc; color: #64748b; font-weight: 600; padding: 12px 16px; border-bottom: 2px solid var(--border-color); text-transform: uppercase; font-size: 0.75rem; letter-spacing: 0.5px; }
        td { padding: 14px 16px; border-bottom: 1px solid var(--border-color); color: #334155; }
        tr:hover { background-color: #f8fafc; }
        
        /* Badge Jalur pada Ringkasan Gabungan */
        .badge-jalur { padding: 4px 8px; border-radius: 4px; font-size: 0.75rem; font-weight: bold; text-transform: uppercase; color: #fff; }
        .badge-jalur.reg { background-color: var(--primary-color); }
        .badge-jalur.pres { background-color: var(--warning-color); color: #333; }
        .badge-jalur.ked { background-color: var(--success-color); }

        .total-biaya { font-weight: 600; color: var(--success-color); }
        .info-unik { font-style: italic; color: #64748b; font-size: 0.85rem; }
        .empty-row { text-align: center; color: #94a3b8; padding: 30px !important; }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>

    <div class="sidebar">
        <h3>DASHBOARD</h3>
        
        <button class="tab-btn active" onclick="switchTab('overview')">🏠 Overview & Total</button>
        <button class="tab-btn" onclick="switchTab('reguler')">📄 Jalur Reguler</button>
        <button class="tab-btn" onclick="switchTab('prestasi')">🏆 Jalur Prestasi</button>
        <button class="tab-btn" onclick="switchTab('kedinasan')">🏢 Jalur Kedinasan</button>
    </div>

    <div class="main-content">
        
        <div class="header-dash">
            <h1>Sistem Informasi Pendaftaran Mahasiswa Baru</h1>
        </div>

        <div class="cards-grid">
            <div class="card-stat reguler" onclick="switchTab('reguler')">
                <span class="title">Jalur Reguler</span>
                <span class="value"><?= $countReg; ?> <span style="font-size:1rem; font-weight:normal;">Mahasiswa</span></span>
            </div>
            <div class="card-stat prestasi" onclick="switchTab('prestasi')">
                <span class="title">Jalur Prestasi</span>
                <span class="value"><?= $countPres; ?> <span style="font-size:1rem; font-weight:normal;">Mahasiswa</span></span>
            </div>
            <div class="card-stat kedinasan" onclick="switchTab('kedinasan')">
                <span class="title">Jalur Kedinasan</span>
                <span class="value"><?= $countKed; ?> <span style="font-size:1rem; font-weight:normal;">Mahasiswa</span></span>
            </div>
            <div class="card-stat total" onclick="switchTab('overview')">
                <span class="title">Total Pendaftar</span>
                <span class="value"><?= $totalPendaftar; ?> <span style="font-size:1rem; font-weight:normal;">Total</span></span>
            </div>
        </div>

        <div id="panel-overview" class="tab-panel active">
            <div class="data-card">
                <h2><span>Grafik Proporsi Pendaftar </span> <span class="badge-count">Statistik</span></h2>
                <div class="chart-container">
                    <div class="chart-row">
                        <div class="chart-label"><span>Jalur Reguler (<?= number_format($pctReg, 1); ?>%)</span><span><?= $countReg; ?> Calon</span></div>
                        <div class="chart-bar-bg"><div class="chart-bar-fill" style="width: <?= $pctReg; ?>%; background-color: var(--primary-color);"></div></div>
                    </div>
                    <div class="chart-row">
                        <div class="chart-label"><span>Jalur Prestasi (<?= number_format($pctPres, 1); ?>%)</span><span><?= $countPres; ?> Calon</span></div>
                        <div class="chart-bar-bg"><div class="chart-bar-fill" style="width: <?= $pctPres; ?>%; background-color: var(--warning-color);"></div></div>
                    </div>
                    <div class="chart-row">
                        <div class="chart-label"><span>Jalur Kedinasan (<?= number_format($pctKed, 1); ?>%)</span><span><?= $countKed; ?> Calon</span></div>
                        <div class="chart-bar-bg"><div class="chart-bar-fill" style="width: <?= $pctKed; ?>%; background-color: var(--success-color);"></div></div>
                    </div>
                </div>
            </div>

            <div class="data-card">
                <h2><span>Keseluruhan Data Pendaftar (Semua Jalur)</span> <span class="badge-count"><?= $totalPendaftar; ?> Mahasiswa</span></h2>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nama Calon</th>
                                <th>Asal Sekolah</th>
                                <th>Nilai</th>
                                <th>Jalur</th>
                                <th>Total Biaya</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($totalPendaftar == 0): ?>
                                <tr><td colspan="6" class="empty-row">Belum ada data di dalam database.</td></tr>
                            <?php else: ?>
                                <?php foreach ($listReguler as $mhs): ?>
                                    <tr>
                                        <td><strong><?= $mhs->getIdPendaftaran(); ?></strong></td>
                                        <td><?= htmlspecialchars($mhs->getNamaCalon()); ?></td>
                                        <td><?= htmlspecialchars($mhs->getAsalSekolah()); ?></td>
                                        <td><?= $mhs->getNilaiUjian(); ?></td>
                                        <td><span class="badge-jalur reg">Reguler</span></td>
                                        <td class="total-biaya">Rp <?= number_format($mhs->hitungTotalBiaya(), 0, ',', '.'); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                                <?php foreach ($listPrestasi as $mhs): ?>
                                    <tr>
                                        <td><strong><?= $mhs->getIdPendaftaran(); ?></strong></td>
                                        <td><?= htmlspecialchars($mhs->getNamaCalon()); ?></td>
                                        <td><?= htmlspecialchars($mhs->getAsalSekolah()); ?></td>
                                        <td><?= $mhs->getNilaiUjian(); ?></td>
                                        <td><span class="badge-jalur pres">Prestasi</span></td>
                                        <td class="total-biaya">Rp <?= number_format($mhs->hitungTotalBiaya(), 0, ',', '.'); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                                <?php foreach ($listKedinasan as $mhs): ?>
                                    <tr>
                                        <td><strong><?= $mhs->getIdPendaftaran(); ?></strong></td>
                                        <td><?= htmlspecialchars($mhs->getNamaCalon()); ?></td>
                                        <td><?= htmlspecialchars($mhs->getAsalSekolah()); ?></td>
                                        <td><?= $mhs->getNilaiUjian(); ?></td>
                                        <td><span class="badge-jalur ked">Kedinasan</span></td>
                                        <td class="total-biaya">Rp <?= number_format($mhs->hitungTotalBiaya(), 0, ',', '.'); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div id="panel-reguler" class="tab-panel">
            <div class="data-card">
                <h2>
                    <span>Daftar Calon Mahasiswa - Jalur Reguler</span>
                    <span class="badge-count"><?= $countReg; ?> Data</span>
                </h2>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nama Calon</th>
                                <th>Asal Sekolah</th>
                                <th>Nilai Ujian</th>
                                <th>Biaya Dasar</th>
                                <th>Total Biaya </th>
                                <th>Informasi Spesifik Jalur</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($listReguler)): ?>
                                <tr><td colspan="7" class="empty-row">Tidak ada data pendaftar jalur reguler.</td></tr>
                            <?php else: ?>
                                <?php foreach ($listReguler as $mhs): ?>
                                    <tr>
                                        <td><strong><?= $mhs->getIdPendaftaran(); ?></strong></td>
                                        <td><?= htmlspecialchars($mhs->getNamaCalon()); ?></td>
                                        <td><?= htmlspecialchars($mhs->getAsalSekolah()); ?></td>
                                        <td><?= $mhs->getNilaiUjian(); ?></td>
                                        <td>Rp <?= number_format($mhs->getBiayaPendaftaranDasar(), 0, ',', '.'); ?></td>
                                        <td class="total-biaya">Rp <?= number_format($mhs->hitungTotalBiaya(), 0, ',', '.'); ?></td>
                                        <td class="info-unik"><?= htmlspecialchars($mhs->tampilkanInfoJalur()); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div id="panel-prestasi" class="tab-panel">
            <div class="data-card">
                <h2>
                    <span>Daftar Calon Mahasiswa - Jalur Prestasi</span>
                    <span class="badge-count"><?= $countPres; ?> Data</span>
                </h2>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nama Calon</th>
                                <th>Asal Sekolah</th>
                                <th>Nilai Ujian</th>
                                <th>Biaya Dasar</th>
                                <th>Total Biaya (Polimorfik)</th>
                                <th>Informasi Spesifik Jalur</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($listPrestasi)): ?>
                                <tr><td colspan="7" class="empty-row">Tidak ada data pendaftar jalur prestasi.</td></tr>
                            <?php else: ?>
                                <?php foreach ($listPrestasi as $mhs): ?>
                                    <tr>
                                        <td><strong><?= $mhs->getIdPendaftaran(); ?></strong></td>
                                        <td><?= htmlspecialchars($mhs->getNamaCalon()); ?></td>
                                        <td><?= htmlspecialchars($mhs->getAsalSekolah()); ?></td>
                                        <td><?= $mhs->getNilaiUjian(); ?></td>
                                        <td>Rp <?= number_format($mhs->getBiayaPendaftaranDasar(), 0, ',', '.'); ?></td>
                                        <td class="total-biaya">Rp <?= number_format($mhs->hitungTotalBiaya(), 0, ',', '.'); ?></td>
                                        <td class="info-unik"><?= htmlspecialchars($mhs->tampilkanInfoJalur()); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div id="panel-kedinasan" class="tab-panel">
            <div class="data-card">
                <h2>
                    <span>Daftar Calon Mahasiswa - Jalur Kedinasan</span>
                    <span class="badge-count"><?= $countKed; ?> Data</span>
                </h2>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nama Calon</th>
                                <th>Asal Sekolah</th>
                                <th>Nilai Ujian</th>
                                <th>Biaya Dasar</th>
                                <th>Total Biaya</th>
                                <th>Informasi Spesifik Jalur</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($listKedinasan)): ?>
                                <tr><td colspan="7" class="empty-row">Tidak ada data pendaftar jalur kedinasan.</td></tr>
                            <?php else: ?>
                                <?php foreach ($listKedinasan as $mhs): ?>
                                    <tr>
                                        <td><strong><?= $mhs->getIdPendaftaran(); ?></strong></td>
                                        <td><?= htmlspecialchars($mhs->getNamaCalon()); ?></td>
                                        <td><?= htmlspecialchars($mhs->getAsalSekolah()); ?></td>
                                        <td><?= $mhs->getNilaiUjian(); ?></td>
                                        <td>Rp <?= number_format($mhs->getBiayaPendaftaranDasar(), 0, ',', '.'); ?></td>
                                        <td class="total-biaya">Rp <?= number_format($mhs->hitungTotalBiaya(), 0, ',', '.'); ?></td>
                                        <td class="info-unik"><?= htmlspecialchars($mhs->tampilkanInfoJalur()); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

    <script>
        function switchTab(targetTab) {
            const panels = document.querySelectorAll('.tab-panel');
            panels.forEach(panel => panel.classList.remove('active'));

            const buttons = document.querySelectorAll('.tab-btn');
            buttons.forEach(btn => btn.classList.remove('active'));

            const activePanel = document.getElementById('panel-' + targetTab);
            if(activePanel) {
                activePanel.classList.add('active');
            }

            buttons.forEach(btn => {
                if(btn.getAttribute('onclick').includes(targetTab)) {
                    btn.classList.add('active');
                }
            });
        }
    </script>
</body>
</html>