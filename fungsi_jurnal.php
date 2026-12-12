<?php
// Fungsi untuk mencatat transaksi secara otomatis ke jurnal
function catat_jurnal_otomatis($koneksi, $no_transaksi, $tgl_jurnal, $keterangan, $kd_debit, $kd_kredit, $nominal) {
    if ($nominal <= 0) return false;

    $stmt_j = $koneksi->prepare("INSERT INTO tb_jurnal (no_transaksi, tgl_jurnal, keterangan) VALUES (?, ?, ?)");
    $stmt_j->bind_param("sss", $no_transaksi, $tgl_jurnal, $keterangan);
    if ($stmt_j->execute()) {
        $id_jurnal = $koneksi->insert_id;

        // Debit
        $stmt_d = $koneksi->prepare("INSERT INTO tb_jurnal_detail (id_jurnal, kd_akun, debit, kredit) VALUES (?, ?, ?, 0)");
        $stmt_d->bind_param("isd", $id_jurnal, $kd_debit, $nominal);
        $stmt_d->execute();

        // Kredit
        $stmt_k = $koneksi->prepare("INSERT INTO tb_jurnal_detail (id_jurnal, kd_akun, debit, kredit) VALUES (?, ?, 0, ?)");
        $stmt_k->bind_param("isd", $id_jurnal, $kd_kredit, $nominal);
        $stmt_k->execute();

        return true;
    }
    return false;
}
?>