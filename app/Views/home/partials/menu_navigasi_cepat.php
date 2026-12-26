<!-- Kotak Menu Kecil (Awalnya disembunyikan pakai x-show & x-transition) -->
<div x-show="openMenu" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 transform scale-95" x-transition:enter-end="opacity-100 transform scale-100" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 transform scale-100" x-transition:leave-end="opacity-0 transform scale-95" class="card border-0 shadow-lg rounded-4 p-3 mb-3 bg-white position-absolute w-100 z-3" style="display: none;"> <!-- display: none mencegah kedip sebelum alpine load -->

    <div class="text-muted small fw-bold text-uppercase mb-2 px-1" style="font-size: 0.7rem;">Menu Navigasi Cepat</div>

    <!-- Grid Menu Kecil (Icon + Teks) -->
    <div class="row g-2">

        <!-- 1. Kelola Akun -->
        <div class="col">
            <a href="<?= base_url('account') ?>" class="text-decoration-none text-dark d-flex flex-column align-items-center justify-content-center p-2 rounded-3 bg-body-tertiary hover-bg-light h-100">
                <div class="text-primary fs-5 mb-1"><i class="bi bi-wallet2"></i></div>
                <span class="text-center fw-medium" style="font-size: 0.75rem;">Kelola Dompet & Kategori</span>
            </a>
        </div>

        <!-- 2. Riwayat / History Transaksi -->
        <div class="col">
            <a href="<?= base_url('history') ?>" class="text-decoration-none text-dark d-flex flex-column align-items-center justify-content-center p-2 rounded-3 bg-body-tertiary hover-bg-light h-100">
                <div class="text-success fs-5 mb-1"><i class="bi bi-clock-history"></i></div>
                <span class="text-center fw-medium" style="font-size: 0.75rem;">Riwayat</span>
            </a>
        </div>

        <!-- 3. Laporan Keuangan -->
        <div class="col">
            <a href="<?= base_url('report') ?>" class="text-decoration-none text-dark d-flex flex-column align-items-center justify-content-center p-2 rounded-3 bg-body-tertiary hover-bg-light h-100">
                <div class="text-info fs-5 mb-1"><i class="bi bi-file-earmark-bar-graph"></i></div>
                <span class="text-center fw-medium" style="font-size: 0.75rem;">Laporan</span>
            </a>
        </div>

        <!-- 4. Anggaran / Budgeting -->
        <div class="col">
            <a href="<?= base_url('room') ?>" class="text-decoration-none text-dark d-flex flex-column align-items-center justify-content-center p-2 rounded-3 bg-body-tertiary hover-bg-light h-100">
                <div class="text-warning fs-5 mb-1"><i class="bi bi-door-closed"></i></div>
                <span class="text-center fw-medium" style="font-size: 0.75rem;">Room</span>
            </a>
        </div>

        <!-- 5. Target Menabung / Goals -->
        <!-- <div class="col-4">
            <a href="<?= base_url('savings') ?>" class="text-decoration-none text-dark d-flex flex-column align-items-center justify-content-center p-2 rounded-3 bg-body-tertiary hover-bg-light h-100">
                <div class="text-danger fs-5 mb-1"><i class="bi bi-bullseye"></i></div>
                <span class="text-center fw-medium" style="font-size: 0.75rem;">Target Dana</span>
            </a>
        </div> -->

        <!-- 6. Ekspor Data Excel/PDF -->
        <!-- <div class="col-4">
            <a href="<?= base_url('export') ?>" class="text-decoration-none text-dark d-flex flex-column align-items-center justify-content-center p-2 rounded-3 bg-body-tertiary hover-bg-light h-100">
                <div class="text-secondary fs-5 mb-1"><i class="bi bi-file-earmark-arrow-down"></i></div>
                <span class="text-center fw-medium" style="font-size: 0.75rem;">Ekspor Data</span>
            </a>
        </div> -->

    </div>
</div>