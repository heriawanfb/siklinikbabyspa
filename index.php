<?php 
session_start();
error_reporting(E_ALL ^ (E_NOTICE | E_WARNING));

include "koderm.php";
include "fungsi_jurnal.php";

$koneksi = new mysqli("localhost", "root", "", "db_fafa");

if ($_SESSION['admin'] || $_SESSION['petugas'] || $_SESSION['dokter'] || $_SESSION['apoteker']) {

    if ($_SESSION['admin']) {
        $user = $_SESSION['admin'];
    } elseif ($_SESSION['petugas']) {
        $user = $_SESSION['petugas'];
    } elseif ($_SESSION['dokter']) {
        $user = $_SESSION['dokter'];
    } elseif ($_SESSION['apoteker']) {
        $user = $_SESSION['apoteker'];
    }

    $sql = $koneksi->query("SELECT * FROM tb_pengguna WHERE id='$user'");
    $data = $sql->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home | Sistem Informasi Klinik</title>
    <link rel="icon" href="images/favicon.png" type="image/x-icon">

    <!-- Bootstrap 5 CSS Offline & FontAwesome Offline -->
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/all.min.css" rel="stylesheet">
    <!-- Pastikan baris ini ada di dalam <head> -->
    <link href="css/themes/theme-pink.css" rel="stylesheet" />

    <style>
        :root {
            --sidebar-width: 260px;
            --primary-color: #C97A8E;      /* Dusty Rose */
            --secondary-color: #8A9A86;    /* Sage Green */
            --bg-body: #FAF7F5;            /* Off-white */
        }

        body {
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            background-color: var(--bg-body);
            color: #2C2523;
        }

        .sidebar {
            width: var(--sidebar-width);
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            background-color: #C97A8E;     /* Dusty Rose background */
            color: #ffffff;
            z-index: 1000;
            overflow-y: auto;
            transition: all 0.3s;
        }

        .sidebar .user-panel {
            padding: 1.25rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.15);
            background-color: rgba(0, 0, 0, 0.1); /* Overlay gelap transparan */
        }

        .sidebar .nav-link {
            color: #FAF7F5;
            padding: 0.75rem 1.25rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-weight: 500;
        }

        .sidebar .nav-link:hover, 
        .sidebar .nav-link.active {
            color: #ffffff;
            background-color: rgba(0, 0, 0, 0.15);
            border-left: 4px solid #8A9A86; /* Aksentuasi menggunakan warna Sage Green */
        }

        .sidebar .nav-header {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #F3E3E6; /* Teks krem lembut di atas background pink */
            padding: 1.25rem 1.25rem 0.5rem;
            font-weight: 700;
        }

        .main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
        }

        .top-navbar {
            background-color: #ffffff;
            border-bottom: 1px solid #EADFD9;
            padding: 0.75rem 1.5rem;
        }

        @media (max-width: 991.88px) {
            .sidebar { 
                margin-left: calc(-1 * var(--sidebar-width)); 
            }
            .sidebar.active { 
                margin-left: 0; 
            }
            .main-content { 
                margin-left: 0; 
            }
        }
    </style>
</head>

<body>

    <!-- Left Sidebar -->
    <aside class="sidebar">
        <div class="d-flex align-items-center gap-2 p-3 border-bottom border-secondary">
            <img src="images/logofafa.png" width="32" height="32" alt="Logo" onerror="this.src='images/favicon.png'">
            <span class="fw-bold fs-5 text-white">Klinik FAFA</span>
        </div>

        <!-- User Info -->
        <!-- <div class="user-panel d-flex align-items-center gap-3">
            <img src="images/<?php echo !empty($data['foto']) ? $data['foto'] : 'user.png'; ?>" class="rounded-circle" width="45" height="45" alt="User" onerror="this.src='images/favicon.png'">
            <div class="overflow-hidden">
                <div class="fw-bold text-truncate text-white"><?php echo $data['nama']; ?></div>
                <small class="text-muted d-block text-capitalize">Anda login sebagai <?php echo $data['level']; ?></small>
            </div>
        </div> -->

        <!-- Navigation Menu -->
        <ul class="nav flex-column my-2">
            <li class="nav-header">MENU</li>
            <li class="nav-item">
                <a href="index.php" class="nav-link"><i class="fa-solid fa-house"></i> Home</a>
            </li>

            <?php if($_SESSION['admin']){ ?>
                <li class="nav-header">Master</li>
                <li class="nav-item">
                    <a href="?page=obat" class="nav-link"><i class="fa-solid fa-file-invoice-dollar"></i> Data Tarif Terapi</a>
                </li>
                <li class="nav-item">
                    <a href="?page=dokter" class="nav-link"><i class="fa-solid fa-user-doctor"></i> Data Terapis</a>
                </li>
                <li class="nav-item">
                    <a href="?page=pengguna" class="nav-link"><i class="fa-solid fa-users-gear"></i> Data User</a>
                </li>
            <?php } ?>

            <?php if($_SESSION['petugas'] || $_SESSION['admin']){ ?>
                    <li class="nav-header">Data Pasien</li>
                    <li class="nav-item">
                        <a href="?page=pasien&aksi=tambah" class="nav-link"><i class="fa-solid fa-user-plus"></i> Tambah Pasien Baru</a>
                    </li>
                    <li class="nav-item">
                        <a href="?page=pasien" class="nav-link"><i class="fa-solid fa-hospital-user"></i> Lihat Data Pasien</a>
                    </li>
            <?php } ?>

            <?php if($_SESSION['petugas'] || $_SESSION['admin']){ ?>
                    <li class="nav-header">Rekam Medis</li>
                    <li class="nav-item">
                        <a href="?page=rekam_medis&koderm=<?php echo $rmkode; ?>" class="nav-link"><i class="fa-solid fa-notes-medical"></i> Rekam Medis</a>
                    </li>
                    <li class="nav-item">
                         <a href="?page=laprm" class="nav-link"><i class="fa-solid fa-folder-open"></i> Riwayat RM</a>
                    </li>
            <?php } ?>

            <?php if($_SESSION['dokter'] || $_SESSION['admin'] || $_SESSION['petugas']){ ?>
                    <li class="nav-header">Pemeriksaan</li>    
                    <li class="nav-item">
                        <a href="?page=pemeriksaan_dokter" class="nav-link"><i class="fa-solid fa-stethoscope"></i> Pemeriksaan Terapi</a>
                    </li>
            <?php } ?>

            <!-- <?php if($_SESSION['dokter'] || $_SESSION['admin'] || $_SESSION['petugas']){ ?>
                <li class="nav-header">Deposit</li>
                <li class="nav-item">
                    <a href="?page=deposit&koderm=<?php echo $rmkode; ?>" class="nav-link"><i class="fa-solid fa-wallet"></i> Deposit Baru</a>
                </li> 
                <li class="nav-item">
                    <a href="?page=daftardeposit" class="nav-link"><i class="fa-solid fa-receipt"></i> Daftar Data Deposit</a>
                </li>
            <?php } ?> -->

            <li class="nav-header">Laporan</li>
            <?php if($_SESSION['admin'] || $_SESSION['petugas']){ ?>
                <li class="nav-item">
                    <a href="?page=rekaphasilpageharian" class="nav-link"><i class="fa-solid fa-calendar-day"></i> Laporan Harian Pasien</a>
                </li>
            <?php } ?>

            <?php if($_SESSION['admin']){ ?>
                <li class="nav-item">
                    <a href="?page=rekaphasilpage" class="nav-link"><i class="fa-solid fa-calendar-days"></i> Laporan Bulanan Pasien</a>
                </li>
                <li class="nav-item">
                    <a href="?page=rekaphasilpageterapis" class="nav-link"><i class="fa-solid fa-user-check"></i> Laporan Per-Terapis</a>
                </li>
            <?php } ?>

            <?php if($_SESSION['admin']){ ?>
                <li class="nav-header">Keuangan & Pajak</li>
                <li class="nav-item">
                    <a href="?page=jurnal_manual" class="nav-link"><i class="fa-solid fa-book-journal-whills"></i> Jurnal Manual</a>
                </li>
                <li class="nav-item">
                    <a href="?page=buku_besar" class="nav-link"><i class="fa-solid fa-book-journal-whills"></i> Buku Besar</a>
                </li>
                <li class="nav-item">
                    <a href="?page=laba_rugi" class="nav-link"><i class="fa-solid fa-chart-line"></i> Laporan Laba Rugi</a>
                </li>
                <li class="nav-item">
                    <a href="?page=neraca" class="nav-link"><i class="fa-solid fa-scale-balanced"></i> Laporan Neraca</a>
                </li>
            <?php } ?>

            <!-- <li class="nav-item mt-3">
                <a href="logout.php" class="btn btn-outline-danger btn-sm rounded-pill"><i class="fa-solid fa-power-off"></i> Logout</a>
            </li> -->
        </ul>

        <!-- Footer -->
        <div class="p-3 border-top border-secondary text-muted text-white small">
            <span class="text-white">&copy; 2026 Klinik Fafa - Heriawan</span><br>
            <b class="text-white">Version: 2.0</b>
        </div>
    </aside>

    <!-- Main Content Layout -->
    <div class="main-content">
        <!-- Top Navbar -->
        <header class="top-navbar d-flex justify-content-between align-items-center">
            <button class="btn btn-light d-lg-none" id="sidebarToggle"><i class="fa-solid fa-bars"></i></button>
            <span class="text-muted small">Sistem Informasi Klinik FAFA v2.0</span>
            <a href="logout.php" class="btn btn-outline-danger btn-sm rounded-pill"><i class="fa-solid fa-power-off me-1"></i> Logout</a>
        </header>

        <!-- Main Dynamic Page Content -->
        <main class="p-4">
            <?php 
            $page = $_GET['page'];
            $aksi = $_GET['aksi'];

            if ($page == "dokter") {
                if ($aksi == "") include "page/dokter/dokter.php";
                if ($aksi == "tambah") include "page/dokter/tambah.php";
                if ($aksi == "ubah") include "page/dokter/ubah.php";
                if ($aksi == "hapus") include "page/dokter/hapus.php";
            }
            if ($page == "obat") {
                if ($aksi == "") include "page/obat/obat.php";
                if ($aksi == "tambah") include "page/obat/tambah.php";
                if ($aksi == "ubah") include "page/obat/ubah.php";
                if ($aksi == "hapus") include "page/obat/hapus.php";
            }
            if ($page == "diagnosa") {
                if ($aksi == "") include "page/diagnosa/diagnosa.php";
                if ($aksi == "tambah") include "page/diagnosa/tambah.php";
                if ($aksi == "ubah") include "page/diagnosa/ubah.php";
                if ($aksi == "hapus") include "page/diagnosa/hapus.php";
            }
            if ($page == "pasien") {
                if ($aksi == "") include "page/pasien/pasien.php";
                if ($aksi == "tambah") include "page/pasien/tambah.php";
                if ($aksi == "ubah") include "page/pasien/ubah.php";
                if ($aksi == "hapus") include "page/pasien/hapus.php";
            }
            if ($page == "registrasi") {
                if ($aksi == "") include "page/registrasi/registrasi.php";
                if ($aksi == "tambah") include "page/pasien/tambah.php";
                if ($aksi == "ubah") include "page/pasien/ubah.php";
                if ($aksi == "hapus") include "page/pasien/hapus.php";
            }
            if ($page == "pengguna") {
                if ($aksi == "") include "page/pengguna/pengguna.php";
                if ($aksi == "tambah") include "page/pengguna/tambah.php";
                if ($aksi == "ubah") include "page/pengguna/ubah.php";
                if ($aksi == "hapus") include "page/pengguna/hapus.php";
            }
            if ($page == "rekam_medis") {
                if ($aksi == "") include "page/rekam_medis/rekam_medis.php";
                if ($aksi == "hapus") include "page/rekam_medis/hapus.php";
            }
            if ($page == "deposit") {
                if ($aksi == "") include "page/deposit/deposit.php";
                if ($aksi == "hapus") include "page/deposit/hapus.php";
            }
            if ($page == "daftardeposit") {
                if ($aksi == "") include "page/deposit/daftar.php";
                if ($aksi == "cetak") include "page/deposit/nota_deposit.php";
                if ($aksi == "hapus_deposit") include "page/deposit/hapus_deposit.php";
            }
            if ($page == "pemeriksaan_dokter") {
                if ($aksi == "") include "page/pemeriksaan_dokter/daftar.php";
                if ($aksi == "pemeriksaan_dokter") include "page/pemeriksaan_dokter/pemeriksaan_dokter.php";
                if ($aksi == "deposit") include "page/pemeriksaan_dokter/deposit.php";
                if ($aksi == "hapus_deposit") include "page/pemeriksaan_dokter/hapus_deposit.php";
                if ($aksi == "hapus_ongkir") include "page/pemeriksaan_dokter/hapus_ongkir.php";
                if ($aksi == "tambah_obat") include "page/pemeriksaan_dokter/tambah_obat.php";
                if ($aksi == "tambah_obattf") include "page/pemeriksaan_dokter/tambah_obattf.php";
                if ($aksi == "ubah_rm") include "page/pemeriksaan_dokter/ubah_rm.php";
                if ($aksi == "nota") include "page/pemeriksaan_dokter/nota.php";
                if ($aksi == "ubah_tgl") include "page/pemeriksaan_dokter/ubah_tgl.php";
                if ($aksi == "hapus_tindakan") include "page/pemeriksaan_dokter/hapus_tindakan.php";
                if ($aksi == "hapus_diskon") include "page/pemeriksaan_dokter/hapus_diskon.php";
                if ($aksi == "ubah_terapis") include "page/pemeriksaan_dokter/ubah_terapis.php";
                if ($aksi == "tambah") include "page/pemeriksaan_dokter/tambah.php";
                if ($aksi == "kurang") include "page/pemeriksaan_dokter/kurang.php";
                if ($aksi == "hapus") include "page/pemeriksaan_dokter/hapus.php";
                if ($aksi == "tambahdosis") include "page/pemeriksaan_dokter/tambahdosis.php";
                if ($aksi == "kurangdosis") include "page/pemeriksaan_dokter/kurangdosis.php";
                if ($aksi == "hapus_deposit") include "page/pemeriksaan_dokter/hapus_deposit.php";
            }
            if ($page == "rekaphasilpage") {
                if ($aksi == "") include "page/laporan/rekaphasilpage.php";
                if ($aksi == "cetak") include "page/laporan/cetak.php";
            }
            if ($page == "rekaphasilpageterapis") {
                if ($aksi == "") include "page/laporan/rekaphasilpageterapis.php";
                if ($aksi == "cetak") include "page/laporan/cetak.php";
            }
            if ($page == "rekaphasilpageharian") {
                if ($aksi == "") include "page/laporan/rekaphasilpageharian.php";
                if ($aksi == "cetak") include "page/laporan/cetak.php";
            }
            if ($page == "rekapterapis") {
                if ($aksi == "") include "page/laporan/rekapterapis.php";
                if ($aksi == "cetak") include "page/laporan/cetak.php";
            }
            if ($page == "rekaphasil") {
                if ($aksi == "") include "page/laporan/rekaphasil.php";
            }
            if ($page == "tambahstok") {
                if ($aksi == "") include "page/tambahstok/tambahstok.php";
                if ($aksi == "tambah") include "page/tambahstok/tambah.php";
                if ($aksi == "hapus") include "page/tambahstok/hapus.php";
            }
            if ($page == "cetakobat") {
                if ($aksi == "") include "page/cetakobat/cetakobat.php";
            }
            if ($page == "laprm") {
                if ($aksi == "") include "page/laprm/laprm.php";
                if ($aksi == "daftar") include "page/laprm/daftar.php";
            }
            if ($page == "buku_besar") {
                if ($aksi == "") include "page/keuangan/buku_besar.php";
            }
            if ($page == "laba_rugi") {
                if ($aksi == "") include "page/keuangan/laba_rugi.php";
            }
            if ($page == "neraca") {
                if ($aksi == "") include "page/keuangan/neraca.php";
            }
            if ($page == "jurnal_manual") {
                if ($aksi == "") include "page/keuangan/jurnal_manual.php";
            }
            if ($page == "") {
                include "home.php";
            }
            ?>
        </main>
    </div>

    <!-- Modals Laporan Bootstrap 5 -->
    <!-- Modal Rekap Pendaftaran Pasien -->
    <div class="modal fade" id="smallModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-sm">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Laporan Pasien</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="page/laporan/rekapdaftarpasien.php" target="_blank">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Tanggal Awal</label>
                            <input type="date" name="tgl_awal" class="form-control" required />
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Tanggal Akhir</label>
                            <input type="date" name="tgl_akhir" class="form-control" required />
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Cetak</button>
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Rekap Pemakaian Obat / Pemeriksaan -->
    <div class="modal fade" id="smallModal1" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-sm">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Laporan Pemeriksaan Pasien</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="page/laporan/rekaphasil.php" target="_blank">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Tanggal Awal</label>
                            <input type="date" name="tgl_awal" class="form-control" required />
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Tanggal Akhir</label>
                            <input type="date" name="tgl_akhir" class="form-control" required />
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Cetak</button>
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Rekap Pemasukan Obat -->
    <div class="modal fade" id="smallModal2" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-sm">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Laporan Pemasukan Obat</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="page/laporan/rekaphasil.php" target="_blank">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Tanggal Awal</label>
                            <input type="date" name="tgl_awal" class="form-control" required />
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Tanggal Akhir</label>
                            <input type="date" name="tgl_akhir" class="form-control" required />
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Cetak</button>
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Rekap Berobat Pasien -->
    <div class="modal fade" id="smallModal3" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-sm">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Laporan Berobat Pasien</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="page/laporan/rekapberobatpasien.php" target="_blank">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Tanggal Awal</label>
                            <input type="date" name="tgl_awal" class="form-control" required />
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Tanggal Akhir</label>
                            <input type="date" name="tgl_akhir" class="form-control" required />
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Cetak</button>
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Script JS Offline -->
    <script src="js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('sidebarToggle')?.addEventListener('click', function() {
            document.querySelector('.sidebar').classList.toggle('active');
        });
    </script>
</body>
</html>

<?php
} else {
    header("location:login.php");
}
?>