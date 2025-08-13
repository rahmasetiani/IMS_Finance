<?php
require_once __DIR__ . '/header.php';
require_once __DIR__ . '/../model/data_otomatis.php';

?>

<div class="container mt-5">
    <div class="card shadow-lg border-0 rounded-4">
        <div class="card-header bg-primary text-white py-3">
            <h3 class="mb-0"><i class="bi bi-calculator"></i> Kredit Mobil IMS Finance (Data Kontrak <?= $kontrak_no ?>)</h3>
        </div>
        <div class="card-body p-4">
            <form method="post" id="kreditForm" autocomplete="off">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Nama Client</label>
                        <input type="text" name="client_name" class="form-control form-control-lg" value="<?= htmlspecialchars($client_name) ?>" readonly>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Nama Mobil</label>
                        <input type="text" name="mobil_name" class="form-control form-control-lg" value="<?= htmlspecialchars($mobil_name) ?>" readonly>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">OTR (Harga Mobil)</label>
                        <input type="number" name="otr" id="otr" class="form-control form-control-lg" value="<?= $otr ?>" readonly>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">DP (20% dari OTR)</label>
                        <input type="number" name="dp" id="dp" class="form-control form-control-lg" value="<?= $dp ?>" readonly>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Jangka Waktu (bulan)</label>
                        <input type="number" name="jangka_waktu" class="form-control form-control-lg" value="<?= $jangka_waktu ?>" readonly>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div id="hasilPerhitungan" class="mt-4">
        <div class="card shadow-sm border-0">
            <div class="card-body bg-light rounded-4">
                <h5 class="fw-bold text-primary mb-3"><i class="bi bi-info-circle"></i> Rincian Perhitungan</h5>
                <ul class="list-group list-group-flush fs-5">
                    <li class="list-group-item"><strong>DP:</strong> Rp<?= number_format($dp, 0, ',', '.') ?></li>
                    <li class="list-group-item"><strong>Pokok Utang:</strong> Rp<?= number_format($pokok_utang, 0, ',', '.') ?></li>
                    <li class="list-group-item"><strong>Bunga per Bulan:</strong> Rp<?= number_format($bunga_per_bulan, 0, ',', '.') ?></li>
                    <li class="list-group-item"><strong>Angsuran Per Bulan:</strong> Rp<?= number_format($angsuran_bulan, 0, ',', '.') ?></li>
                </ul>
            </div>
        </div>

        <h4 class="fw-bold mt-4"><i class="bi bi-file-earmark-text"></i> Kontrak</h4>
        <table class="table table-bordered table-hover shadow-sm rounded">
            <thead class="table-primary">
            <tr>
                <th>KONTRAK_NO</th>
                <th>CLIENT NAME</th>
                <th>OTR</th>
            </tr>
            </thead>
            <tbody>
            <tr>
                <td><?= $kontrak_no ?></td>
                <td><?= htmlspecialchars($client_name) ?></td>
                <td>Rp<?= number_format($otr, 0, ',', '.') ?></td>
            </tr>
            </tbody>
        </table>

        <h4 class="fw-bold mt-4"><i class="bi bi-calendar-event"></i> Jadwal Angsuran</h4>
        <table class="table table-bordered table-striped shadow-sm rounded">
            <thead class="table-success">
            <tr>
                <th>KONTRAK_NO</th>
                <th>ANGSURAN_KE</th>
                <th>ANGSURAN_PER_BULAN</th>
                <th>TANGGAL_JATUH_TEMPO</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($jadwal_angsuran as $angsuran): ?>
                <tr>
                    <td><?= $angsuran['kontrak_no'] ?></td>
                    <td><?= $angsuran['angsuran_ke'] ?></td>
                    <td>Rp<?= number_format($angsuran['angsuran_per_bulan'], 0, ',', '.') ?></td>
                    <td><?= $angsuran['tanggal_jatuh_tempo'] ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>

<h4 class="fw-bold mt-4"><i class="bi bi-cash-coin"></i> Total Angsuran Jatuh Tempo 14 Agustus 2025</h4>
<table class="table table-bordered table-hover shadow-sm rounded">
    <thead class="table-warning">
        <tr>
            <th>KONTRAK NO</th>
            <th>CLIENT NAME</th>
            <th>TOTAL ANGSURAN JATUH TEMPO</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td><?= htmlspecialchars($kontrak_no) ?></td>
            <td><?= htmlspecialchars($client_name) ?></td>
            <td>Rp<?= number_format($total_jatuh_tempo, 0, ',', '.') ?></td>
        </tr>
    </tbody>
</table>


<div class="container mt-5">
    <h3 class="fw-bold mb-4"><i class="bi bi-exclamation-triangle"></i> Denda Keterlambatan Pak Sugus</h3>
    <table class="table table-bordered table-hover shadow-sm rounded">
        <thead class="table-danger">
            <tr>
                <th>KONTRAK NO</th>
                <th>CLIENT NAME</th>
                <th>INSTALLMENT NO</th>
                <th>HARI KETERLAMBATAN</th>
                <th>TOTAL DENDA</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($denda_list as $denda): ?>
                <tr>
                    <td><?= htmlspecialchars($denda['kontrak_no']) ?></td>
                    <td><?= htmlspecialchars($denda['client_name']) ?></td>
                    <td><?= $denda['angsuran_ke'] ?></td>
                    <td><?= $denda['hari_terlambat'] ?></td>
                    <td>Rp<?= number_format($denda['total_denda'], 0, ',', '.') ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

</div>
<?php
require_once __DIR__ . '/footer.php';
?>
