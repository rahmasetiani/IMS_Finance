<?php
require_once __DIR__ . '/header.php';
require_once __DIR__ . '/../model/total_angsuran.php';
?>

<div class="container mt-5">
    <div class="card shadow-lg border-0 rounded-4 mb-4">
        <div class="card-header bg-primary text-white py-3">
            <h3 class="mb-0"><i class="bi bi-calculator"></i> Cek Total Angsuran Jatuh Tempo</h3>
        </div>
        <div class="card-body p-4">
            <form method="post" autocomplete="off">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label for="kontrak_no" class="form-label fw-bold">Kontrak No</label>
                        <input type="text" id="kontrak_no" name="kontrak_no" class="form-control form-control-lg" 
                               value="<?= htmlspecialchars($kontrak_no) ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label for="client_name" class="form-label fw-bold">Client Name</label>
                        <input type="text" id="client_name" name="client_name" class="form-control form-control-lg" 
                               value="<?= htmlspecialchars($client_name) ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label for="tanggal_batas" class="form-label fw-bold">Tanggal Jatuh Tempo (Sampai)</label>
                        <input type="date" id="tanggal_batas" name="tanggal_batas" class="form-control form-control-lg" 
                               value="<?= htmlspecialchars($tanggal_batas) ?>" required>
                    </div>
                </div>
                <div class="mt-4 d-flex justify-content-end gap-2">
                    <button type="submit_total" id="btn_hitung_total" class="btn btn-success btn-lg">
                        <i class="bi bi-search"></i> Hitung Total Angsuran
                    </button>
                    <button type="button_total" id="btn_reset_total" class="btn btn-outline-danger btn-lg">
                        <i class="bi bi-arrow-counterclockwise"></i> Reset
                    </button>
                </div>
            </form>
        </div>
    </div>

    <?php if ($showResult): ?>
        <h4 class="fw-bold mt-4"><i class="bi bi-cash-coin"></i> Total Angsuran Jatuh Tempo - <?= htmlspecialchars($tanggal_batas) ?></h4>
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
    <?php endif; ?>
</div>

<script>
document.getElementById("reset_total_anggsuran_Btn").addEventListener("click", function() {
    window.location.href = window.location.pathname; 
});
</script>
<?php

require_once __DIR__ . '/footer.php';
?>