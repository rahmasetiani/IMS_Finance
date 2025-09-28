<?php
require_once __DIR__ . '/../../db/config.php';

$kontrak_no = $client_name = $bulan_terakhir_terbayar = $tanggal_sekarang = "";
$denda_per_hari = 0.001; 
$denda_list = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kontrak_no = $_POST['kontrak_no'];
    $client_name = $_POST['client_name'];
    $bulan_terakhir_terbayar = $_POST['bulan_terakhir_terbayar']; 
    $tanggal_sekarang = $_POST['tanggal_sekarang'];
   
    $tgl_bulan_terakhir = new DateTime($bulan_terakhir_terbayar . "-01");
    $tgl_bulan_terakhir->modify('+1 month');
    $tgl_perhitungan = new DateTime($tanggal_sekarang);

    $sql = "SELECT angsuran_ke, angsuran_per_bulan, tanggal_jatuh_tempo 
            FROM angsuran 
            WHERE kontrak_no = ? 
            ORDER BY angsuran_ke ASC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $kontrak_no);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $tgl_jatuh_tempo = new DateTime($row['tanggal_jatuh_tempo']);

        if ($tgl_jatuh_tempo > $tgl_bulan_terakhir && $tgl_jatuh_tempo <= $tgl_perhitungan) {
            $interval = $tgl_jatuh_tempo->diff($tgl_perhitungan);
            $hari_terlambat = $interval->days;
            $total_denda = $row['angsuran_per_bulan'] * $denda_per_hari * $hari_terlambat;

            $denda_list[] = [
                'kontrak_no' => $kontrak_no,
                'client_name' => $client_name,
                'angsuran_ke' => $row['angsuran_ke'],
                'hari_terlambat' => $hari_terlambat,
                'total_denda' => $total_denda
            ];
        }
    }
}
?>

<script>
document.addEventListener('DOMContentLoaded', function () {
  const btn = document.getElementById('btn_reset_denda');
  if (!btn) return;

  btn.addEventListener('click', function (e) {
    e.preventDefault();

    // opsional: reset form di sisi klien
    const form = document.getElementById('form_denda');
    if (form) form.reset();

    // reload sebagai GET untuk menghapus hasil POST ($denda_list)
    const url = window.location.origin + window.location.pathname;
    window.location.replace(url); // ganti history, hindari prompt re-POST
  });
});
</script>

</div>