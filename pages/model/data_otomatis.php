<?php
//Nomor 2. Hitung Angsuran / Kredit

require_once __DIR__ . '/../../db/config.php';

$kontrak_no = "AGR00001"; 
$client_name = "Sugus";
$mobil_name = "Avanza";
$otr = 240000000;
$jangka_waktu = 18;
$dp = 0.20 * $otr;
$pokok_utang = $bunga_per_bulan = $angsuran_bulan = 0;
$jadwal_angsuran = [];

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
?>

<?php
//Nomor 2. Total Angsuran

$kontrak_no = 'AGR00001'; 
$client_name = 'Sugus';
$tanggal_batas = '2024-08-14'; 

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
?>

<?php
//Nomor 3. Keterlambatan Denda

$kontrak_no = "AGR00001";
$client_name = "Sugus";
$tanggal_perhitungan = "2024-08-14"; 
$denda_per_hari = 0.001; 

$sql = "SELECT angsuran_ke, angsuran_per_bulan, tanggal_jatuh_tempo 
        FROM angsuran 
        WHERE kontrak_no = ? 
        ORDER BY angsuran_ke ASC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $kontrak_no);
$stmt->execute();
$result = $stmt->get_result();

$denda_list = [];
while ($row = $result->fetch_assoc()) {
    $tgl_jatuh_tempo = new DateTime($row['tanggal_jatuh_tempo']);
    $tgl_perhitungan = new DateTime($tanggal_perhitungan);

    if ($tgl_jatuh_tempo > new DateTime("2024-05-31") && $tgl_jatuh_tempo <= $tgl_perhitungan) {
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

?>