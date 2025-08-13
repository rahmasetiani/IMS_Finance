<?php
require_once __DIR__ . '/../../db/config.php';

$client_name = $mobil_name = $otr = $jangka_waktu = "";
$dp = $pokok_utang = $bunga_per_bulan = $angsuran_bulan = 0;
$jadwal_angsuran = [];

$result = $conn->query("SELECT kontrak_no FROM kontrak ORDER BY kontrak_no DESC LIMIT 1");
if ($result && $row = $result->fetch_assoc()) {
    $last_no = intval(substr($row['kontrak_no'], 3));
    $next_no = $last_no + 1;
} else {
    $next_no = 1;
}
$kontrak_no = "AGR" . str_pad($next_no, 5, "0", STR_PAD_LEFT);

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['hitung'])) {
    $client_name = $_POST['client_name'];
    $mobil_name = $_POST['mobil_name'];
    $otr = floatval($_POST['otr']);
    $dp = 0.20 * $otr;
    $jangka_waktu = intval($_POST['jangka_waktu']);

    $pokok_utang = $otr - $dp;

    if ($jangka_waktu <= 12) {
        $bunga_tahunan = 0.12;
    } elseif ($jangka_waktu <= 24) {
        $bunga_tahunan = 0.14;
    } else {
        $bunga_tahunan = 0.165;
    }

    $bunga_per_bulan = ($pokok_utang * $bunga_tahunan) / 12;
    $angsuran_bulan = ($pokok_utang / $jangka_waktu) + $bunga_per_bulan;

    $tanggal_mulai = new DateTime("2024-01-25");
    for ($i = 1; $i <= $jangka_waktu; $i++) {
        $jadwal_angsuran[] = [
            'kontrak_no' => $kontrak_no,
            'angsuran_ke' => $i,
            'angsuran_per_bulan' => $angsuran_bulan,
            'tanggal_jatuh_tempo' => $tanggal_mulai->format('Y-m-d')
        ];
        $tanggal_mulai->modify('+1 month');
    }

    $stmt = $conn->prepare("INSERT INTO kontrak (kontrak_no, client_name, mobil_name, otr, dp, jangka_waktu, pokok_utang, bunga_per_bulan, angsuran_per_bulan) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssddiidd", $kontrak_no, $client_name, $mobil_name, $otr, $dp, $jangka_waktu, $pokok_utang, $bunga_per_bulan, $angsuran_bulan);
    $stmt->execute();

    $stmt2 = $conn->prepare("INSERT INTO angsuran (kontrak_no, angsuran_ke, angsuran_per_bulan, tanggal_jatuh_tempo) VALUES (?, ?, ?, ?)");
    foreach ($jadwal_angsuran as $angsuran) {
        $stmt2->bind_param("sids", $angsuran['kontrak_no'], $angsuran['angsuran_ke'], $angsuran['angsuran_per_bulan'], $angsuran['tanggal_jatuh_tempo']);
        $stmt2->execute();
    }
    $stmt2->close();
    $stmt->close();
}
?>