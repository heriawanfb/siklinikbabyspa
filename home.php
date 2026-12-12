<?php
// Set zona waktu otomatis ke Indonesia (WIB)
date_default_timezone_set('Asia/Jakarta');
$tgl = date("Y-m-d");

// Mengambil jumlah data pasien
$sql2 = $koneksi->query("SELECT COUNT(*) AS total FROM tb_pasien");
$jumlah_pasien = ($sql2 && $sql2->num_rows > 0) ? (int)$sql2->fetch_assoc()['total'] : 0;

// Mengambil jumlah data terapis / dokter
$sql3 = $koneksi->query("SELECT COUNT(*) AS total FROM tb_dokter");
$jumlah_dokter = ($sql3 && $sql3->num_rows > 0) ? (int)$sql3->fetch_assoc()['total'] : 0;

// Mengambil daftar pasien terapi hari ini (Disamakan kuerinya dengan daftar.php)
$sql_antrian = $koneksi->query("SELECT tb_rekam_medis.no_rm, tb_rekam_medis.no_pasien, tb_rekam_medis.kd_dokter, tb_rekam_medis.status,
                                       tb_pasien.nm_pasien, tb_rekam_medis_detail3.keluhan
                                FROM tb_pasien, tb_rekam_medis, tb_rekam_medis_detail3 
                                WHERE tb_pasien.no_pasien=tb_rekam_medis.no_pasien 
                                AND tb_rekam_medis.no_rm=tb_rekam_medis_detail3.no_rm 
                                AND DATE(tgl_pemeriksaan)='$tgl'
                                ORDER BY tb_rekam_medis.id DESC");

$list_antrian   = [];
$jumlah_selesai = 0;
$jumlah_proses  = 0;

if ($sql_antrian && $sql_antrian->num_rows > 0) {
    while ($row = $sql_antrian->fetch_assoc()) {
        $list_antrian[] = $row;
        if (strtolower(trim($row['status'] ?? '')) === 'selesai') {
            $jumlah_selesai++;
        } else {
            $jumlah_proses++;
        }
    }
}
$jumlah_remek = count($list_antrian);

// Rekap jumlah pasien per terapis hari ini
$sql_terapis_today = $koneksi->query("SELECT tb_rekam_medis.kd_dokter, COUNT(*) AS jumlah
                                      FROM tb_pasien, tb_rekam_medis, tb_rekam_medis_detail3
                                      WHERE tb_pasien.no_pasien=tb_rekam_medis.no_pasien
                                      AND tb_rekam_medis.no_rm=tb_rekam_medis_detail3.no_rm
                                      AND DATE(tgl_pemeriksaan)='$tgl'
                                      GROUP BY tb_rekam_medis.kd_dokter
                                      ORDER BY jumlah DESC");

$level_user = isset($data['level']) ? $data['level'] : ($_SESSION['level'] ?? 'User');
?>

<style>
/* =========================================================================
   DYNAMIC FULL 1-PAGE DASHBOARD STYLING
   ========================================================================= */
@media (min-width: 992px) {
    html, body {
        height: 100%;
        overflow: hidden;
    }
    .dashboard-1page-wrapper {
        display: flex;
        flex-direction: column;
        height: calc(100vh - 70px);
        overflow: hidden;
    }
    .dashboard-main-grid {
        flex: 1 1 auto;
        min-height: 0;
        overflow: hidden;
    }
    .dashboard-col-full {
        height: 100%;
        display: flex;
        flex-direction: column;
        min-height: 0;
    }
    .dashboard-card-fill {
        flex: 1 1 auto;
        min-height: 0;
        display: flex;
        flex-direction: column;
    }
    .dashboard-scroll-box {
        flex: 1 1 auto;
        min-height: 0;
        overflow-y: auto;
    }
    .dashboard-scroll-box thead th {
        position: sticky;
        top: 0;
        z-index: 2;
        background-color: #f8f9fa;
        box-shadow: inset 0 -1px 0 #dee2e6;
    }
}

.dashboard-scroll-box::-webkit-scrollbar {
    width: 5px;
    height: 5px;
}
.dashboard-scroll-box::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 4px;
}
.dashboard-scroll-box::-webkit-scrollbar-thumb:hover {
    background: #94a3b8;
}
</style>

<div id="dashboardWorkspace" class="dashboard-1page-wrapper container-fluid px-0">
    <!-- BARIS 1: HEADER & BANNER SELAMAT DATANG COMPACT -->
    <div class="card border-0 shadow-sm rounded-3 mb-2 flex-shrink-0">
        <div class="card-body py-2 px-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div class="d-flex align-items-center gap-2">
                <div class="bg-info bg-opacity-10 text-info p-2 rounded-3">
                    <i class="fa-solid fa-bullhorn fs-5"></i>
                </div>
                <div>
                    <h6 class="fw-bold m-0 text-dark">DASHBOARD — Sistem Informasi Klinik FAFA</h6>
                    <small class="text-muted">Selamat datang kembali, pantau ringkasan operasional dan antrian terapi hari ini secara langsung.</small>
                </div>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-light text-dark border px-3 py-2">
                    <i class="fa-regular fa-calendar me-1 text-primary"></i> <?php echo date("d F Y"); ?>
                </span>
                <span class="badge bg-primary px-3 py-2" id="liveClockWIB">
                    <i class="fa-regular fa-clock me-1"></i> <?php echo date("H:i:s"); ?> WIB
                </span>
            </div>
        </div>
    </div>

    <!-- BARIS 2: 4 KARTU STATISTIK UTAMA -->
    <div class="row g-2 mb-2 flex-shrink-0">
        <!-- Data Pasien -->
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-body d-flex align-items-center justify-content-between py-2 px-3">
                    <div>
                        <div class="text-muted small fw-semibold text-uppercase">Data Pasien</div>
                        <h3 class="fw-bold my-1"><?php echo number_format($jumlah_pasien, 0, ',', '.'); ?></h3>
                        <a href="?page=pasien" class="text-decoration-none small text-primary">Lihat Detail <i class="fa-solid fa-arrow-right"></i></a>
                    </div>
                    <div class="bg-primary bg-opacity-10 text-primary p-3 rounded-circle">
                        <i class="fa-solid fa-hospital-user fs-4"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Data Terapis -->
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-body d-flex align-items-center justify-content-between py-2 px-3">
                    <div>
                        <div class="text-muted small fw-semibold text-uppercase">Terapis</div>
                        <h3 class="fw-bold my-1"><?php echo number_format($jumlah_dokter, 0, ',', '.'); ?></h3>
                        <a href="?page=dokter" class="text-decoration-none small text-success">Lihat Detail <i class="fa-solid fa-arrow-right"></i></a>
                    </div>
                    <div class="bg-success bg-opacity-10 text-success p-3 rounded-circle">
                        <i class="fa-solid fa-user-doctor fs-4"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pasien Hari Ini -->
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-body d-flex align-items-center justify-content-between py-2 px-3">
                    <div>
                        <div class="text-muted small fw-semibold text-uppercase">Pasien Hari Ini</div>
                        <h3 class="fw-bold my-1"><?php echo number_format($jumlah_remek, 0, ',', '.'); ?></h3>
                        <a href="?page=pemeriksaan_dokter" class="text-decoration-none small text-warning">Lihat Detail <i class="fa-solid fa-arrow-right"></i></a>
                    </div>
                    <div class="bg-warning bg-opacity-10 text-warning p-3 rounded-circle">
                        <i class="fa-solid fa-stethoscope fs-4"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Akses Level -->
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-body d-flex align-items-center justify-content-between py-2 px-3">
                    <div>
                        <div class="text-muted small fw-semibold text-uppercase">Masuk Sebagai</div>
                        <h4 class="fw-bold my-1 text-capitalize text-dark"><?php echo htmlspecialchars($level_user); ?></h4>
                        <span class="text-success small fw-semibold"><i class="fa-solid fa-circle-check me-1"></i> Sesi Aktif</span>
                    </div>
                    <div class="bg-info bg-opacity-10 text-info p-3 rounded-circle">
                        <i class="fa-solid fa-user-shield fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- BARIS 3: AREA DINAMIS PENGISI SISA LAYAR (100% FLEX FILL) -->
    <div class="row g-2 dashboard-main-grid">
        <!-- KOLOM KIRI: DAFTAR ANTRIAN PASIEN TERAPI HARI INI -->
        <div class="col-lg-8 dashboard-col-full">
            <div class="card border-0 shadow-sm rounded-3 dashboard-card-fill">
                <div class="card-header bg-white py-2 px-3 d-flex flex-wrap justify-content-between align-items-center gap-2 flex-shrink-0">
                    <h6 class="m-0 fw-bold text-dark small">
                        <i class="fa-solid fa-clipboard-list me-1 text-primary"></i> ANTRIAN & PEMERIKSAAN TERAPI HARI INI
                    </h6>
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge bg-warning text-dark">Proses: <?php echo $jumlah_proses; ?></span>
                        <span class="badge bg-success">Selesai: <?php echo $jumlah_selesai; ?></span>
                        <a href="?page=pemeriksaan_dokter" class="btn btn-outline-primary btn-sm py-0 px-2">
                            Semua Antrian <i class="fa-solid fa-arrow-up-right-from-square ms-1"></i>
                        </a>
                    </div>
                </div>
                <div class="card-body p-2 dashboard-scroll-box">
                    <table class="table table-hover table-bordered table-sm align-middle mb-0 small">
                        <thead class="table-light">
                            <tr>
                                <th width="40" class="text-center">No</th>
                                <th width="130">No. RM</th>
                                <th>Nama Pasien</th>
                                <th>Keluhan</th>
                                <th width="130">Terapis</th>
                                <th width="105" class="text-center">Status</th>
                                <th width="95" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($list_antrian)) {
                                $no_a = 1;
                                foreach ($list_antrian as $antri) {
                                    $is_done = (strtolower(trim($antri['status'] ?? '')) === 'selesai');
                            ?>
                                <tr>
                                    <td class="text-center"><?php echo $no_a++; ?></td>
                                    <td><span class="badge bg-light text-dark border"><?php echo htmlspecialchars($antri['no_rm']); ?></span></td>
                                    <td class="fw-semibold"><?php echo htmlspecialchars($antri['nm_pasien']); ?></td>
                                    <td class="text-muted"><?php echo htmlspecialchars($antri['keluhan'] ?: '-'); ?></td>
                                    <td><span class="badge bg-info text-dark"><?php echo htmlspecialchars($antri['kd_dokter']); ?></span></td>
                                    <td class="text-center">
                                        <?php if ($is_done) { ?>
                                            <span class="badge bg-success"><i class="fa-solid fa-check me-1"></i> Selesai</span>
                                        <?php } else { ?>
                                            <span class="badge bg-warning text-dark">Dalam Proses</span>
                                        <?php } ?>
                                    </td>
                                    <td class="text-center">
                                        <a href="?page=pemeriksaan_dokter&aksi=tambah_obat&no_rm=<?php echo urlencode($antri['no_rm']); ?>" class="btn btn-primary btn-sm py-0 px-2" title="Buka Billing">
                                            <i class="fa-solid fa-file-invoice-dollar me-1"></i> Billing
                                        </a>
                                    </td>
                                </tr>
                            <?php
                                }
                            } else {
                                echo '<tr><td colspan="7" class="text-center text-muted py-5">Belum ada pasien terapi yang terdaftar hari ini (' . date('d-m-Y') . ').</td></tr>';
                            } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- KOLOM KANAN: AKSES CEPAT & REKAP TERAPIS HARI INI -->
        <div class="col-lg-4 dashboard-col-full gap-2">
            <!-- Pintasan Menu Utama -->
            <div class="card border-0 shadow-sm rounded-3 flex-shrink-0">
                <div class="card-header bg-white py-2 px-3">
                    <h6 class="m-0 fw-bold text-dark small">
                        <i class="fa-solid fa-bolt me-1 text-warning"></i> AKSES CEPAT MODUL
                    </h6>
                </div>
                <div class="card-body p-2">
                    <div class="row g-2">
                        <div class="col-6">
                            <a href="?page=pemeriksaan_dokter" class="btn btn-outline-primary btn-sm w-100 text-start py-2">
                                <i class="fa-solid fa-file-invoice-dollar me-1"></i> Billing & Terapi
                            </a>
                        </div>
                        <div class="col-6">
                            <a href="?page=pasien" class="btn btn-outline-success btn-sm w-100 text-start py-2">
                                <i class="fa-solid fa-hospital-user me-1"></i> Data Pasien
                            </a>
                        </div>
                        <div class="col-6">
                            <a href="?page=dokter" class="btn btn-outline-info btn-sm w-100 text-start py-2">
                                <i class="fa-solid fa-user-doctor me-1"></i> Data Terapis
                            </a>
                        </div>
                        <div class="col-6">
                            <a href="?page=laprm" class="btn btn-outline-secondary btn-sm w-100 text-start py-2">
                                <i class="fa-solid fa-notes-medical me-1"></i> Riwayat RM
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Rekap Penanganan per Terapis Hari Ini -->
            <div class="card border-0 shadow-sm rounded-3 dashboard-card-fill">
                <div class="card-header bg-white py-2 px-3 d-flex justify-content-between align-items-center flex-shrink-0">
                    <h6 class="m-0 fw-bold text-dark small">
                        <i class="fa-solid fa-user-nurse me-1 text-success"></i> PASIEN PER TERAPIS HARI INI
                    </h6>
                    <span class="badge bg-light text-dark border"><?php echo date('d/m/Y'); ?></span>
                </div>
                <div class="card-body p-2 dashboard-scroll-box">
                    <table class="table table-bordered table-sm align-middle mb-0 small">
                        <thead class="table-light">
                            <tr>
                                <th width="35" class="text-center">No</th>
                                <th>Nama / Kode Terapis</th>
                                <th width="95" class="text-center">Pasien</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($sql_terapis_today && $sql_terapis_today->num_rows > 0) {
                                $no_trp = 1;
                                while ($trp = $sql_terapis_today->fetch_assoc()) {
                            ?>
                                <tr>
                                    <td class="text-center"><?php echo $no_trp++; ?></td>
                                    <td class="fw-semibold"><?php echo htmlspecialchars($trp['kd_dokter']); ?></td>
                                    <td class="text-center">
                                        <span class="badge bg-primary rounded-pill px-2"><?php echo (int)$trp['jumlah']; ?> Pasien</span>
                                    </td>
                                </tr>
                            <?php
                                }
                            } else {
                                echo '<tr><td colspan="3" class="text-center text-muted py-4">Belum ada aktivitas terapis hari ini.</td></tr>';
                            } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Penyesuaian tinggi dinamis agar pas 1 layar penuh (100vh) pada desktop
function sesuaikanTinggiDashboard() {
    const workspace = document.getElementById('dashboardWorkspace');
    if (!workspace) return;

    if (window.innerWidth >= 992) {
        const topOffset  = workspace.getBoundingClientRect().top;
        const sisaTinggi = window.innerHeight - topOffset - 12;
        workspace.style.height = Math.max(460, sisaTinggi) + 'px';
    } else {
        workspace.style.height = 'auto';
    }
}

// Jam digital real-time WIB
function perbaruiJamWIB() {
    const clockEl = document.getElementById('liveClockWIB');
    if (!clockEl) return;

    const now = new Date();
    const waktuWIB = now.toLocaleTimeString('id-ID', {
        timeZone: 'Asia/Jakarta',
        hour12: false,
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit'
    }).replace(/\./g, ':');

    clockEl.innerHTML = '<i class="fa-regular fa-clock me-1"></i> ' + waktuWIB + ' WIB';
}

document.addEventListener('DOMContentLoaded', function () {
    sesuaikanTinggiDashboard();
    window.addEventListener('resize', sesuaikanTinggiDashboard);
    setInterval(perbaruiJamWIB, 1000);
});
</script>