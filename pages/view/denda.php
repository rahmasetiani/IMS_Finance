<?php
require_once __DIR__ . '/header.php';
require_once __DIR__ . '/../model/denda.php';
?>

<div class="container mt-5">
    <div class="card shadow-lg border-0 rounded-4 mb-4">
        <div class="card-header bg-primary text-white py-3">
            <h3 class="mb-0"><i class="bi bi-exclamation-triangle"></i> Hitung Denda Keterlambatan</h3>
        </div>
        <div class="card-body p-4">
            <form method="post" id="form_denda" autocomplete="off">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Kontrak No</label>
                        <input type="text" name="kontrak_no" class="form-control form-control-lg" value="<?= htmlspecialchars($kontrak_no) ?>" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Nama Client</label>
                        <input type="text" name="client_name" class="form-control form-control-lg" value="<?= htmlspecialchars($client_name) ?>" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Bulan Terakhir Terbayar</label>
                        <input type="month" name="bulan_terakhir_terbayar" class="form-control form-control-lg" value="<?= htmlspecialchars($bulan_terakhir_terbayar) ?>" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Tanggal Sekarang</label>
                        <input type="date" name="tanggal_sekarang" class="form-control form-control-lg" value="<?= htmlspecialchars($tanggal_sekarang) ?>" required>
                    </div>
                </div>
                <div class="mt-4 d-flex justify-content-end gap-2">
                    <button type="submit" id="btn_hitung_denda" class="btn btn-success btn-lg">
                        <i class="bi bi-calculator"></i> Hitung Denda
                    </button>
                    <button type="button" id="btn_reset_denda" class="btn btn-outline-danger btn-lg">
                        <i class="bi bi-arrow-counterclockwise"></i> Reset
                    </button>
                </div>
            </form>
        </div>
    </div>

    <?php if (!empty($denda_list)): ?>
        <h4 class="fw-bold mt-4"><i class="bi bi-cash-coin"></i> Hasil Denda Keterlambatan</h4>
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
    <?php elseif ($_SERVER['REQUEST_METHOD'] == 'POST'): ?>
        <div class="alert alert-warning">Tidak ada angsuran yang terlambat sesuai input.</div>
    <?php endif; ?>
</div>

<?php
require_once __DIR__ . '/footer.php';
?>