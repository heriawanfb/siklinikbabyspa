<?php
// Hilangkan batasan waktu eksekusi PHP agar proses konversi berjalan sampai selesai tanpa timeout
set_time_limit(0);
ini_set('max_execution_time', 0);

$koneksi = new mysqli("localhost", "root", "", "db_fafa");

if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}

// Pastikan index pencarian ada
$koneksi->query("ALTER TABLE `tb_jurnal` ADD INDEX `idx_lookup` (`no_transaksi`, `keterangan`(100))");

// Matikan autocommit untuk mempercepat batch insert (Database Transaction)
$koneksi->begin_transaction();

// Statement Prepared untuk efisiensi eksekusi
$stmt_cek =$koneksi->prepare("SELECT id_jurnal FROM tb_jurnal WHERE no_transaksi = ? AND keterangan = ?");
$stmt_j   =$koneksi->prepare("INSERT INTO tb_jurnal (no_transaksi, tgl_jurnal, keterangan) VALUES (?, ?, ?)");
$stmt_d   =$koneksi->prepare("INSERT INTO tb_jurnal_detail (id_jurnal, kd_akun, debit, kredit) VALUES (?, ?, ?, 0)");
$stmt_k   =$koneksi->prepare("INSERT INTO tb_jurnal_detail (id_jurnal, kd_akun, debit, kredit) VALUES (?, ?, 0, ?)");

function catat_jurnal_migrasi_fast($stmt_cek,$stmt_j, $stmt_d,$stmt_k, $no_transaksi,$tgl, $keterangan,$kd_debit, $kd_kredit,$nominal) {
    if ($nominal <= 0) return 0;

    // Cek duplikasi
    $stmt_cek->bind_param("ss", $no_transaksi, $keterangan);$stmt_cek->execute();
    $res =$stmt_cek->get_result();

    if ($res->num_rows > 0) {
        return 0; // Sudah pernah dikonversi
    }

    // Insert Header Jurnal
    $stmt_j->bind_param("sss", $no_transaksi,$tgl, $keterangan);$stmt_j->execute();
    $id_jurnal =$stmt_j->insert_id;

    // Insert Detail Debit
    $stmt_d->bind_param("isd", $id_jurnal,$kd_debit, $nominal);$stmt_d->execute();

    // Insert Detail Kredit
    $stmt_k->bind_param("isd", $id_jurnal,$kd_kredit, $nominal);$stmt_k->execute();

    return 1;
}

$total_terkonversi = 0;

// 1. Konversi Data Tindakan Terapi Pasien (tb_rekam_medis_detail2)
$q_terapi =$koneksi->query("SELECT d2.no_rm, d2.cara_bayar, d2.nm_tarif, d2.harga, r.tgl_pemeriksaan 
                             FROM tb_rekam_medis_detail2 d2
                             JOIN tb_rekam_medis r ON d2.no_rm = r.no_rm");
while ($r =$q_terapi->fetch_assoc()) {
    $tgl        = date('Y-m-d', strtotime($r['tgl_pemeriksaan']));
    $kd_debit   = (strtolower($r['cara_bayar']) == 'transfer') ? '1102' : '1101';
    $kd_kredit  = '4101';$ket        = "Pendapatan Terapi: " . $r['nm_tarif'] . " (" . $r['no_rm'] . ")";

    $total_terkonversi += catat_jurnal_migrasi_fast($stmt_cek,$stmt_j, $stmt_d,$stmt_k, $r['no_rm'],$tgl, $ket,$kd_debit, $kd_kredit,$r['harga']);
}

// 2. Konversi Data Ongkir & Transport (tb_ongkir)
$q_ongkir =$koneksi->query("SELECT o.no_rm, o.cara_bayar, o.keterangan, o.nominal, r.tgl_pemeriksaan 
                             FROM tb_ongkir o
                             JOIN tb_rekam_medis r ON o.no_rm = r.no_rm");
while ($o =$q_ongkir->fetch_assoc()) {
    $tgl        = date('Y-m-d', strtotime($o['tgl_pemeriksaan']));
    $kd_debit   = (strtolower($o['cara_bayar']) == 'transfer') ? '1102' : '1101';
    $kd_kredit  = '4102';$ket        = "Pendapatan Ongkir: " . $o['keterangan'] . " (" . $o['no_rm'] . ")";

    $total_terkonversi += catat_jurnal_migrasi_fast($stmt_cek,$stmt_j, $stmt_d,$stmt_k, $o['no_rm'],$tgl, $ket,$kd_debit, $kd_kredit,$o['nominal']);
}

// 3. Konversi Data Deposit Pasien (tb_deposit)
$q_deposit =$koneksi->query("SELECT no_rm, cara_bayar, keterangan, nominal FROM tb_deposit");
while ($d = $q_deposit->fetch_assoc()) {$tgl        = date('Y-m-d');
    $kd_debit   = (strtolower($d['cara_bayar']) == 'transfer') ? '1102' : '1101';
    $kd_kredit  = '2101';$ket        = "Deposit Pasien: " . $d['keterangan'] . " (" . $d['no_rm'] . ")";

    $total_terkonversi += catat_jurnal_migrasi_fast($stmt_cek,$stmt_j, $stmt_d,$stmt_k, $d['no_rm'],$tgl, $ket,$kd_debit, $kd_kredit,$d['nominal']);
}

// Commit seluruh transaksi sekaligus
$koneksi->commit();

echo "<div style='font-family: sans-serif; padding: 20px; background: #e0f2fe; border-radius: 8px;'>";
echo "<h3 style='color: #0369a1; margin-top: 0;'>Konversi Berhasil Selesai!</h3>";
echo "<p>Berhasil memasukkan <b>{$total_terkonversi}</b> entri transaksi baru ke dalam jurnal akuntansi.</p>";
echo "<a href='index.php?page=buku_besar' style='display: inline-block; padding: 8px 16px; background: #0284c7; color: white; text-decoration: none; border-radius: 4px;'>Buka Buku Besar</a>";
echo "</div>";
?>