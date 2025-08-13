<?php
require_once __DIR__ . '/header.php';

require_once __DIR__ . '/../model/kredit.php';
?>

<div class="container mt-5">
    <div class="card shadow-lg border-0 rounded-4">
        <div class="card-header bg-primary text-white py-3">
            <h3 class="mb-0"><i class="bi bi-calculator"></i> Kredit Mobil IMS Finance</h3>
        </div>
        <div class="card-body p-4">
            <form method="post" id="kreditForm" autocomplete="off">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Nama Client</label>
                        <input type="text" name="client_name" class="form-control form-control-lg"
                               value="<?= ($_SERVER['REQUEST_METHOD']=='POST' && isset($_POST['hitung'])) ? htmlspecialchars($client_name) : '' ?>"
                               required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Nama Mobil</label>
                        <input type="text" name="mobil_name" class="form-control form-control-lg"
                               value="<?= ($_SERVER['REQUEST_METHOD']=='POST' && isset($_POST['hitung'])) ? htmlspecialchars($mobil_name) : '' ?>"
                               required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">OTR (Harga Mobil)</label>
                        <input type="number" name="otr" id="otr" class="form-control form-control-lg"
                               value="<?= ($_SERVER['REQUEST_METHOD']=='POST' && isset($_POST['hitung'])) ? $otr : '' ?>"
                               required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">DP (20% dari OTR)</label>
                        <input type="number" name="dp" id="dp" class="form-control form-control-lg"
                               value="<?= ($_SERVER['REQUEST_METHOD']=='POST' && isset($_POST['hitung'])) ? $dp : '' ?>"
                               readonly>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Jangka Waktu (bulan)</label>
                        <input type="number" name="jangka_waktu" class="form-control form-control-lg"
                               value="<?= ($_SERVER['REQUEST_METHOD']=='POST' && isset($_POST['hitung'])) ? $jangka_waktu : '' ?>"
                               required>
                    </div>
                </div>
                <div class="mt-4 d-flex justify-content-end gap-2">
                    <button type="submit" id="btn_hitung_kredit" name="hitung" class="btn btn-success btn-lg">
                        <i class="bi bi-play-circle"></i> Hitung
                    </button>

                    <button type="button" id="btn_reset_kredit" class="btn btn-outline-danger btn-lg">
                        <i class="bi bi-arrow-counterclockwise"></i> Reset
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.getElementById('otr').addEventListener('input', function () {
            let otr = parseFloat(this.value) || 0;
            document.getElementById('dp').value = (otr * 0.20).toFixed(0);
        });

        document.getElementById('btn_reset_kredit').addEventListener('click', function () {
            document.getElementById('kreditForm').reset();
            document.querySelectorAll('#kreditForm input').forEach(function (input) {
                input.value = '';
            });
            document.getElementById('dp').value = '';
            document.getElementById('hasilPerhitungan').innerHTML = '';
        });
    </script>

    <div id="hasilPerhitungan">
        <?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['hitung'])): ?>
            <div class="card shadow-sm border-0 mt-4">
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
        <?php endif; ?>
    </div>
</div>
<?php
require_once __DIR__ . '/footer.php';
?>