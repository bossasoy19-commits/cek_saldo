<style>
    .decorative-circle {
        width: 140px;
        height: 140px;
        background: rgba(255, 255, 255, 0.5);
    }
</style>
<?php

use PhpParser\Node\Stmt\Echo_;

helper('number');
function render_wallet_list($dompet): string
{
    if (empty($dompet)) {
        return '<p class="text-muted text-center py-3">Tidak ada data dompet.</p>';
    }

    $html = '';
    $dompet_wallet = array_filter($dompet, function ($row) {
        return $row['is_wallet'] == 1;
    });
    foreach ($dompet_wallet as $row_dom) {
        // Tentukan icon berdasarkan jenis wallet menggunakan match expression PHP
        $jenis = $row_dom['jenis_wallet'] ?? null;
        $icon = match ($jenis) {
            'CASH'    => 'bi-cash-stack',
            'BANK'    => 'bi-bank',
            'EWALLET' => 'bi-wallet2',
            default   => 'bi-wallet2',
        };

        // Amankan data teks untuk mencegah XSS (menggunakan htmlspecialchars atau esc() CodeIgniter)
        $namaAkun = htmlspecialchars($row_dom['nama_akun'] ?? '', ENT_QUOTES, 'UTF-8');

        // Format angka ke format mata uang Rupiah (IDR)
        $saldoVal = $row_dom['saldo'] ?? 0;
        $saldoFormatted = number_to_currency($saldoVal, 'IDR', 'id_ID', 0);

        // Gabungkan string HTML
        $html .= '
        <div class="p-3 rounded-3 d-flex align-items-center justify-content-between hover-bg-light">
            <div class="d-flex align-items-center gap-3">
                <div class="p-2 bg-light rounded-3 text-primary">
                    <i class="bi ' . $icon . ' fs-5"></i>
                </div>
                <span class="fw-semibold text-dark">
                    ' . $namaAkun . '
                </span>
            </div>
            <span class="fw-bold text-dark">
                ' . $saldoFormatted . '
            </span>
        </div>';
    }

    return $html;
}
$data_hutang = [];
$data_piutang = [];
if ($dompet) {
    $data_hutang = array_values(array_filter($dompet, function ($row) {
        return str_starts_with($row['kode_akun'], '2-10');
    }));
    $data_piutang = array_values(array_filter($dompet, function ($row) {
        return str_starts_with($row['kode_akun'], '1-20');
    }));
}

?>

<div class="container-fluid min-vh-100 pb-5 px-3 bg-body-tertiary">

    <!-- Top App Bar / User Greeting -->
    <div class="d-flex align-items-center justify-content-between py-3">
        <div class="d-flex align-items-center gap-2">
            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 42px; height: 42px;">
                <?= strtoupper(substr($user['nama'] ?? 'Guest', 0, 1)) ?>
            </div>
            <div>
                <span class="text-muted small d-block mb-0">Halo,</span>
                <h6 class="fw-bold text-dark mb-0"><?= $user['nama'] ?? 'Andi' ?> 👋</h6>
            </div>
        </div>

    </div>

    <!-- BANNER KHUSUS GUEST (Jika status_akun == 0) -->
    <?php if (isset($user['status_akun']) && $user['status_akun'] == 0) : ?>
        <div class="alert alert-warning border-0 shadow-sm rounded-4 mb-3 p-3">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-shield-exclamation text-warning fs-4"></i>
                    <span class="fw-bold text-dark small">Mode Tamu (Guest)</span>
                </div>
                <span class="badge bg-warning text-dark rounded-pill px-2 py-1 fs-8">Belum Aman</span>
            </div>
            <p class="text-secondary small mb-2">
                Amankan data keuangan Anda agar tidak hilang saat aplikasi dibersihkan.
            </p>
            <a href="<?= base_url('auth/claim_account') ?>" class="btn btn-warning btn-sm w-100 rounded-3 fw-semibold text-dark shadow-sm">
                <i class="bi bi-shield-lock-fill me-1"></i> Klaim / Amankan Akun Saya
            </a>
        </div>
    <?php endif; ?>

    <!-- MAIN CARD: TOTAL UANG & RINGKASAN UTANG/PIUTANG -->
    <div class="card border-0 bg-primary text-white rounded-4 shadow mb-4 overflow-hidden position-relative">
        <div class="card-body p-4 position-relative z-1">
            <span class="text-white-50 small d-block mb-1">Total Saldo</span>
            <h2 class="fw-bold mb-3"><?= number_to_currency($total_saldo ?? 0, 'IDR', 'id_ID', 0) ?></h2>

            <div class="row g-2 pt-2 border-top border-white-10">
                <?php if ($data_piutang) : ?>
                    <?php foreach ($data_piutang as $row_piutang) : ?>
                        <div class="col-6">
                            <div class="p-2 bg-white bg-opacity-10 rounded-3">
                                <span class="text-white-50 fs-7 d-block"><?= $row_piutang['nama_akun'] ?></span>
                                <?php if ($row_piutang['saldo'] >= 0) : ?>
                                    <span class="fw-semibold text-white small"><?= number_to_currency($row_piutang['saldo'] ?? 0, 'IDR', 'id_ID', 0) ?></span>
                                <?php else : ?>
                                    <span class="text text-warning">salah catat / ada kurang <?= number_to_currency(($row_piutang['saldo'] ?? 0), 'IDR', 'id_ID', 0) ?></span>
                                <?php endif ?>
                            </div>
                        </div>
                    <?php endforeach ?>
                <?php endif ?>
                <?php if ($data_hutang) : ?>

                    <?php foreach ($data_hutang as $row_hutang) : ?>
                        <div class="col-6">
                            <div class="p-2 bg-white bg-opacity-10 rounded-3">
                                <span class="text-white-50 fs-7 d-block"><?= $row_hutang['nama_akun'] ?></span>
                                <!-- Gunakan abs() agar nilainya selalu positif saat ditampilkan -->
                                <span class="fw-semibold text-white small">
                                    <?php if ($row_hutang['saldo'] <= 0) : ?>
                                        <?= number_to_currency(abs($row_hutang['saldo'] ?? 0), 'IDR', 'id_ID', 0) ?>
                                    <?php else : ?>
                                        <span class="text text-warning">salah catat / ada kelebihan <?= number_to_currency(($row_hutang['saldo'] ?? 0), 'IDR', 'id_ID', 0) ?></span>
                                    <?php endif ?>

                                </span>
                            </div>
                        </div>
                    <?php endforeach ?>
                <?php endif ?>

            </div>
        </div>
        <!-- Decorative Background Circle -->
        <div class="position-absolute bottom-0 end-0 rounded-circle me-n4 mb-n4 decorative-circle"></div>
    </div>




    <?php if ($room) : ?>
        <!-- QUICK ACTION BUTTONS: TRANSAKSI -->
        <div class="row g-2 mb-4">
            <div class="col-4">
                <a href="<?= base_url('transaction/form/pemasukan') ?>" class="btn btn-success w-100 py-3 rounded-4 shadow-sm d-flex flex-column align-items-center gap-1">
                    <i class="bi bi-plus-circle-fill fs-4"></i>
                    <span class="fw-semibold fs-7">Pemasukan</span>
                </a>
            </div>
            <div class="col-4">
                <a href="<?= base_url('transaction/form/pengeluaran') ?>" class="btn btn-danger w-100 py-3 rounded-4 shadow-sm d-flex flex-column align-items-center gap-1">
                    <i class="bi bi-dash-circle-fill fs-4"></i>
                    <span class="fw-semibold fs-7">Pengeluaran</span>
                </a>
            </div>
            <div class="col-4">
                <a href="<?= base_url('transaction/form/transfer') ?>" class="btn btn-primary w-100 py-3 rounded-4 shadow-sm d-flex flex-column align-items-center gap-1">
                    <i class="bi bi-arrow-left-right fs-4"></i>
                    <span class="fw-semibold fs-7">Transfer</span>
                </a>
            </div>
        </div>
        <!-- Bagian Kontainer Menu Tambahan (Contoh ditaruh di sebelah tulisan "Saldo per Dompet" atau di area atas) -->
        <div x-data="{ openMenu: false }" class="position-relative">

            <!-- Tombol Pemicu (Bisa disesuaikan posisinya, misal teks "Kelola" atau tombol titik tiga) -->
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="fw-bold text-dark m-0">Saldo per Dompet</h6>

                <!-- Tombol Trigger -->
                <button @click="openMenu = !openMenu" class="btn btn-sm btn-light text-primary fw-semibold px-2 py-1 rounded-pill shadow-sm d-flex align-items-center gap-1">
                    <span>Menu Lainnya</span>
                    <i class="bi" :class="openMenu ? 'bi-chevron-up' : 'bi-chevron-down'"></i>
                </button>
            </div>

            <!-- Kotak Menu Kecil (Awalnya disembunyikan pakai x-show & x-transition) -->
            <div x-show="openMenu" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 transform scale-95" x-transition:enter-end="opacity-100 transform scale-100" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 transform scale-100" x-transition:leave-end="opacity-0 transform scale-95" class="card border-0 shadow-lg rounded-4 p-3 mb-3 bg-white position-absolute w-100 z-3" style="display: none;"> <!-- display: none mencegah kedip sebelum alpine load -->

                <div class="text-muted small fw-bold text-uppercase mb-2 px-1" style="font-size: 0.7rem;">Menu Navigasi Cepat</div>

                <!-- Grid Menu Kecil (Icon + Teks) -->
                <div class="row g-2">

                    <!-- 1. Kelola Akun -->
                    <div class="col-4">
                        <a href="<?= base_url('account') ?>" class="text-decoration-none text-dark d-flex flex-column align-items-center justify-content-center p-2 rounded-3 bg-body-tertiary hover-bg-light h-100">
                            <div class="text-primary fs-5 mb-1"><i class="bi bi-wallet2"></i></div>
                            <span class="text-center fw-medium" style="font-size: 0.75rem;">Kelola Dompet & Kategori</span>
                        </a>
                    </div>

                    <!-- 2. Riwayat / History Transaksi -->
                    <div class="col-4">
                        <a href="<?= base_url('history') ?>" class="text-decoration-none text-dark d-flex flex-column align-items-center justify-content-center p-2 rounded-3 bg-body-tertiary hover-bg-light h-100">
                            <div class="text-success fs-5 mb-1"><i class="bi bi-clock-history"></i></div>
                            <span class="text-center fw-medium" style="font-size: 0.75rem;">Riwayat</span>
                        </a>
                    </div>

                    <!-- 3. Laporan Keuangan -->
                    <div class="col-4">
                        <a href="<?= base_url('report') ?>" class="text-decoration-none text-dark d-flex flex-column align-items-center justify-content-center p-2 rounded-3 bg-body-tertiary hover-bg-light h-100">
                            <div class="text-info fs-5 mb-1"><i class="bi bi-file-earmark-bar-graph"></i></div>
                            <span class="text-center fw-medium" style="font-size: 0.75rem;">Laporan</span>
                        </a>
                    </div>

                    <!-- 4. Anggaran / Budgeting -->
                    <div class="col-4">
                        <a href="<?= base_url('budget') ?>" class="text-decoration-none text-dark d-flex flex-column align-items-center justify-content-center p-2 rounded-3 bg-body-tertiary hover-bg-light h-100">
                            <div class="text-warning fs-5 mb-1"><i class="bi bi-pie-chart"></i></div>
                            <span class="text-center fw-medium" style="font-size: 0.75rem;">Anggaran</span>
                        </a>
                    </div>

                    <!-- 5. Target Menabung / Goals -->
                    <div class="col-4">
                        <a href="<?= base_url('savings') ?>" class="text-decoration-none text-dark d-flex flex-column align-items-center justify-content-center p-2 rounded-3 bg-body-tertiary hover-bg-light h-100">
                            <div class="text-danger fs-5 mb-1"><i class="bi bi-bullseye"></i></div>
                            <span class="text-center fw-medium" style="font-size: 0.75rem;">Target Dana</span>
                        </a>
                    </div>

                    <!-- 6. Ekspor Data Excel/PDF -->
                    <div class="col-4">
                        <a href="<?= base_url('export') ?>" class="text-decoration-none text-dark d-flex flex-column align-items-center justify-content-center p-2 rounded-3 bg-body-tertiary hover-bg-light h-100">
                            <div class="text-secondary fs-5 mb-1"><i class="bi bi-file-earmark-arrow-down"></i></div>
                            <span class="text-center fw-medium" style="font-size: 0.75rem;">Ekspor Data</span>
                        </a>
                    </div>

                </div>
            </div>
        </div>
        <!-- LIST SALDO PER DOMPET -->
        <!-- <div class="d-flex justify-content-between align-items-center mb-2">
            <h6 class="fw-bold text-dark mb-0">Saldo per Dompet</h6>
            <a href="<?= base_url('') ?>" class="text-primary text-decoration-none small fw-semibold">Kelola</a>
        </div> -->
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body p-2">
                <div class="d-flex flex-column gap-1">
                    <?= render_wallet_list($hanyaDompet) ?>
                </div>
            </div>
        </div>
        <?php if ($total_dompet_pending) : ?>
            <!-- LIST SALDO GANTUNG-->
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="fw-bold text-dark mb-0">Saldo Gantung per Dompet</h6>
                <a href="<?= base_url('') ?>" class="text-primary text-decoration-none small fw-semibold">Kelola</a>
            </div>
            <div class="card border-warning shadow-sm rounded-4 mb-4">
                <div class="card-body p-2">
                    <div class="d-flex flex-column gap-1">
                        <?= render_wallet_list($dompet_pending) ?>
                    </div>
                </div>
            </div>
        <?php endif ?>

    <?php else :

    ?>
        <div class="alert alert-warning alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
            <div class="d-flex align-items-center">
                <div class="me-3 fs-3 text-warning">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                </div>
                <div>
                    <h5 class="alert-heading mb-1 fw-bold">Bikin catatan rapi mulai dari sini ✨</h5>
                    <p class="mb-2 text-secondary">
                        Biar pencatatannya beres, yuk tentukan saldo awal atau rekening utamanya sebentar. Habis itu langsung siap dipakai!
                    </p>
                    <a href="<?= base_url('setup') ?>" class="btn btn-warning btn-sm fw-semibold text-dark rounded-2">
                        <i class="bi bi-gear-fill me-1"></i> Mulai Setup Sederhana
                    </a>
                </div>
            </div>
            <!-- <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button> -->
        </div>
    <?php endif ?>


</div>