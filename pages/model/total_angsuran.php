<?php
require_once __DIR__ . '/../../db/config.php';

$kontrak_no = '';
$client_name = '';
$tanggal_batas = '';
$total_jatuh_tempo = 0;
$showResult = false;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kontrak_no = $_POST['kontrak_no'] ?? '';
    $client_name = $_POST['client_name'] ?? '';
    $tanggal_batas = $_POST['tanggal_batas'] ?? '';

    if ($kontrak_no && $client_name && $tanggal_batas) {
        $sql = "SELECT 
                    k.kontrak_no,
                    k.client_name,
                    SUM(a.angsuran_per_bulan) AS total_angsuran_jatuh_tempo
                FROM kontrak k
                JOIN angsuran a ON k.kontrak_no = a.kontrak_no
                WHERE k.kontrak_no = ? 
                  AND k.client_name = ?
                  AND a.tanggal_jatuh_tempo <= ?
                GROUP BY k.kontrak_no, k.client_name";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sss", $kontrak_no, $client_name, $tanggal_batas);
        $stmt->execute();
        $result = $stmt->get_result();
        $data = $result->fetch_assoc();

        $total_jatuh_tempo = $data['total_angsuran_jatuh_tempo'] ?? 0;
        $showResult = true;

        $stmt->close();
    }
}
?>
<script>
document.addEventListener('DOMContentLoaded', function () {
  const btn = document.getElementById('btn_reset_total');
  if (!btn) return;

  btn.addEventListener('click', function (e) {
    e.preventDefault();

    // optional: reset input di form tanpa reload
    const form = document.getElementById('form_total');
    if (form) form.reset();

    // reload sebagai GET agar menghapus hasil POST ($showResult)
    const url = window.location.origin + window.location.pathname;
    window.location.replace(url); // hindari “Confirm Form Resubmission”
  });
});
</script>

