<div class="container-fluid min-vh-100 pb-5 px-3 bg-body-tertiary" x-data="account_view()">

    <!-- Header Title -->
    <div class="d-flex align-items-center justify-content-between mb-4 pt-2">
        <div class="d-flex align-items-center">
            <a href="<?= base_url('dashboard') ?>" class="btn btn-icon btn-sm btn-light rounded-circle me-3 shadow-sm">
                <i class="bi bi-arrow-left fs-6"></i>
            </a>
            <h5 class="fw-bold text-dark m-0">Kelola Akun Keuangan</h5>
        </div>

        <?= view('home/partials/menu_ganti_room') ?>
    </div>

    <!-- Accordion Wrapper -->
    <div class="accordion accordion-flush d-flex flex-column gap-3" id="accountAccordion">

        <!-- 1. ACCORDION: DOMPET / AKUN KAS -->
        <div class="accordion-item border-0 shadow-sm rounded-4 overflow-hidden">
            <h2 class="accordion-header" id="headingDompet">
                <button class="accordion-button collapsed fw-semibold text-dark bg-white py-3 px-3" type="button" data-bs-toggle="collapse" data-bs-target="#collapseDompet" aria-expanded="false" aria-controls="collapseDompet">
                    <div class="d-flex align-items-center gap-3 w-100">
                        <div class="bg-primary bg-opacity-10 text-primary rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 40px; height: 40px;">
                            <i class="bi bi-wallet2 fs-5"></i>
                        </div>
                        <div class="flex-grow-1 text-start">
                            <h6 class="mb-0 fw-bold">Dompet / Akun Kas</h6>
                            <small class="text-muted fw-normal">Tunai, Bank, & E-Wallet</small>
                        </div>
                    </div>
                </button>
            </h2>
            <div id="collapseDompet" class="accordion-collapse collapse" aria-labelledby="headingDompet" data-bs-parent="#accountAccordion">
                <div class="accordion-body bg-light p-3">

                    <!-- Tombol Tambah Dompet -->
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="small text-muted fw-bold text-uppercase">Daftar Dompet</span>
                        <button type="button" class="btn btn-sm btn-primary rounded-pill px-3 d-flex align-items-center gap-1 cek_role" data-role='["owner","editor"]' @click.stop="openHtmxModal({ url: '<?= base_url('account/formulir/1') ?>', title: 'Tambah Dompet Baru', mode:'add_dompet' })">
                            <i class="bi bi-plus-lg"></i> Tambah
                        </button>
                    </div>

                    <!-- List Item Akun Dompet (Looping) -->
                    <div class="d-flex flex-column gap-2">
                        <?php
                        if ($dompet) : ?>
                            <!-- Data Looping Dompet -->
                            <?php foreach ($dompet as $row_d) :
                                $nama_akun = $row_d['nama_akun'];
                                $account_id = $row_d['account_id'];
                            ?>
                                <div class="card border-0 shadow-sm rounded-3 p-2.5 bg-white">
                                    <div class="d-flex justify-content-between align-items-center p-2" title="<?= $nama_akun ?>">
                                        <div>
                                            <h6 class="fw-semibold text-dark mb-0 fs-7">
                                                <!-- Tampil di Mobile (Layar kecil): Dipotong maksimal 20 karakter -->
                                                <span class="d-inline d-md-none">
                                                    <?= character_limiter($nama_akun, 30) ?>
                                                </span>

                                                <!-- Tampil di Desktop / Tablet (Layar md ke atas): Tampil utuh -->
                                                <span class="d-none d-md-inline">
                                                    <?= character_limiter($nama_akun, 100) ?>
                                                </span>
                                            </h6>
                                            <span class="badge bg-secondary bg-opacity-10 text-secondary fs-8 mt-1"><?= $row_d['jenis_wallet'] ?></span>
                                            <span class="text-success small fw-semibold ms-1">Rp <?= formatRupiahSmart($row_d['saldo']) ?></span>
                                        </div>
                                        <div class="d-flex align-items-center gap-1">
                                            <button type="button" class="btn btn-sm btn-light text-info p-1.5 rounded-2 cek_role" data-role='["owner","editor"]' title="Edit <?= $nama_akun ?>" @click.stop="openHtmxModal({ url: '<?= base_url('account/formulir/1') ?>', title: 'Form Perbaharui Dompet', mode:'edit', id: '<?= encrypt_url($account_id) ?>' })">
                                                <i class="bi bi-pencil fs-7"></i>
                                            </button>
                                            <?php if ($row_d['saldo'] == 0) : ?>
                                                <button class="btn btn-sm btn-light text-danger p-1.5 rounded-2 btn_confirm cek_role" data-role='["owner","editor"]' hx-delete="<?= base_url($controller . '/delete') ?>" data-title="Hapus dompet <?= $nama_akun ?> ?" data-text="Data  yang sudah dihapus tidak dapat dikembalikan." hx-vals='{"id":"<?= encrypt_url($account_id) ?>"}' hx-target="#htmx_target1" hx-swap="innerHTML">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            <?php endif ?>

                                        </div>
                                    </div>
                                </div>
                            <?php endforeach ?>
                            <!-- End Looping -->
                        <?php endif ?>
                    </div>

                </div>
            </div>
        </div>

        <!-- 2. ACCORDION: PENDAPATAN -->
        <div class="accordion-item border-0 shadow-sm rounded-4 overflow-hidden">
            <h2 class="accordion-header" id="headingPendapatan">
                <button class="accordion-button collapsed fw-semibold text-dark bg-white py-3 px-3" type="button" data-bs-toggle="collapse" data-bs-target="#collapsePendapatan" aria-expanded="false" aria-controls="collapsePendapatan">
                    <div class="d-flex align-items-center gap-3 w-100">
                        <div class="bg-success bg-opacity-10 text-success rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 40px; height: 40px;">
                            <i class="bi bi-arrow-down-left-circle fs-5"></i>
                        </div>
                        <div class="flex-grow-1 text-start">
                            <h6 class="mb-0 fw-bold">Sumber Pendapatan</h6>
                            <small class="text-muted fw-normal">Gaji, Uang Saku, Freelance</small>
                        </div>
                    </div>
                </button>
            </h2>
            <div id="collapsePendapatan" class="accordion-collapse collapse" aria-labelledby="headingPendapatan" data-bs-parent="#accountAccordion">
                <div class="accordion-body bg-light p-3">

                    <!-- Tombol Tambah Pendapatan -->
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="small text-muted fw-bold text-uppercase">Daftar Pendapatan</span>
                        <button type="button" class="btn btn-sm btn-success rounded-pill px-3 d-flex align-items-center gap-1 cek_role" data-role='["owner","editor"]' @click.stop="openHtmxModal({ url: '<?= base_url('account/formulir/4') ?>', title: 'Tambah Akun Pendapatan', mode:'add_akun_pendapatan' })">
                            <i class="bi bi-plus-lg"></i> Tambah
                        </button>
                    </div>

                    <!-- List Item Akun Pendapatan (Looping) -->
                    <div class="d-flex flex-column gap-2">
                        <?php if ($pendapatan) :
                        ?>

                            <!-- Data Looping pendapatan -->
                            <?php foreach ($pendapatan as $row_d) :
                                $nama_akun = $row_d['nama_akun'];
                                $account_id = $row_d['account_id'];
                            ?>
                                <div class="card border-0 shadow-sm rounded-3 p-2.5 bg-white">
                                    <div class="d-flex justify-content-between align-items-center p-2" title="<?= $nama_akun ?>">
                                        <div>
                                            <h6 class="fw-semibold text-dark mb-0 fs-7">
                                                <!-- Tampil di Mobile (Layar kecil): Dipotong maksimal 20 karakter -->
                                                <span class="d-inline d-md-none">
                                                    <?= character_limiter($nama_akun, 30) ?>
                                                </span>

                                                <!-- Tampil di Desktop / Tablet (Layar md ke atas): Tampil utuh -->
                                                <span class="d-none d-md-inline">
                                                    <?= character_limiter($nama_akun, 100) ?>
                                                </span>
                                            </h6>
                                        </div>
                                        <div class="d-flex align-items-center gap-1">
                                            <button type="button" class="btn btn-sm btn-light text-info p-1.5 rounded-2 cek_role" data-role='["owner","editor"]' title="Edit <?= $nama_akun ?>" @click.stop="openHtmxModal({ url: '<?= base_url('account/formulir/4') ?>', title: 'Form Perbaharui Akun Pendapatan', mode:'edit', id: '<?= encrypt_url($account_id) ?>' })">
                                                <i class="bi bi-pencil fs-7"></i>
                                            </button>
                                            <?php if ($row_d['saldo'] == 0) : ?>
                                                <button class="btn btn-sm btn-light text-danger p-1.5 rounded-2 btn_confirm cek_role" data-role='["owner","editor"]' hx-delete="<?= base_url($controller . '/delete') ?>" data-title="Hapus akun pendapatan" data-text="Yakin mau hapus akun <?= $nama_akun ?> ?" hx-vals='{"id":"<?= encrypt_url($account_id) ?>"}' hx-target="#htmx_target1" hx-swap="innerHTML">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            <?php endif ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach ?>
                            <!-- End Looping -->
                        <?php endif ?>
                    </div>

                </div>
            </div>
        </div>

        <!-- 3. ACCORDION: BEBAN / PENGELUARAN -->
        <div class="accordion-item border-0 shadow-sm rounded-4 overflow-hidden">
            <h2 class="accordion-header" id="headingPengeluaran">
                <button class="accordion-button collapsed fw-semibold text-dark bg-white py-3 px-3" type="button" data-bs-toggle="collapse" data-bs-target="#collapsePengeluaran" aria-expanded="false" aria-controls="collapsePengeluaran">
                    <div class="d-flex align-items-center gap-3 w-100">
                        <div class="bg-danger bg-opacity-10 text-danger rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 40px; height: 40px;">
                            <i class="bi bi-arrow-up-right-circle fs-5"></i>
                        </div>
                        <div class="flex-grow-1 text-start">
                            <h6 class="mb-0 fw-bold">Beban / Pengeluaran</h6>
                            <small class="text-muted fw-normal">Makan, Transport, Belanja</small>
                        </div>
                    </div>
                </button>
            </h2>
            <div id="collapsePengeluaran" class="accordion-collapse collapse" aria-labelledby="headingPengeluaran" data-bs-parent="#accountAccordion">
                <div class="accordion-body bg-light p-3">

                    <!-- Tombol Tambah Pengeluaran -->
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="small text-muted fw-bold text-uppercase">Daftar Pengeluaran</span>
                        <button type="button" class="btn btn-sm btn-danger rounded-pill px-3 d-flex align-items-center gap-1 cek_role" data-role='["owner","editor"]' @click.stop="openHtmxModal({ url: '<?= base_url('account/formulir/5') ?>', title: 'Tambah Akun Pengeluaran', mode:'add_akun_pendapatan' })">
                            <i class="bi bi-plus-lg"></i> Tambah
                        </button>
                    </div>

                    <!-- List Item Akun Pengeluaran (Looping) -->
                    <div class="d-flex flex-column gap-2">
                        <?php if ($pengeluaran) : ?>
                            <!-- Data Looping pengeluaran -->
                            <?php foreach ($pengeluaran as $row_d) :
                                $nama_akun = $row_d['nama_akun'];
                                $account_id = $row_d['account_id'];
                            ?>
                                <div class="card border-0 shadow-sm rounded-3 p-2.5 bg-white">
                                    <div class="d-flex justify-content-between align-items-center p-2" title="<?= $row_d['nama_akun'] ?>">
                                        <div>
                                            <h6 class="fw-semibold text-dark mb-0 fs-7">
                                                <!-- Tampil di Mobile (Layar kecil): Dipotong maksimal 20 karakter -->
                                                <span class="d-inline d-md-none">
                                                    <?= character_limiter($row_d['nama_akun'], 30) ?>
                                                </span>

                                                <!-- Tampil di Desktop / Tablet (Layar md ke atas): Tampil utuh -->
                                                <span class="d-none d-md-inline">
                                                    <?= character_limiter($row_d['nama_akun'], 100) ?>
                                                </span>
                                            </h6>
                                        </div>
                                        <div class="d-flex align-items-center gap-1">
                                            <button type="button" class="btn btn-sm btn-light text-info p-1.5 rounded-2 cek_role" data-role='["owner","editor"]' title="Edit <?= $nama_akun ?>" @click.stop="openHtmxModal({ url: '<?= base_url('account/formulir/5') ?>', title: 'Form Perbaharui Akun Pengeluaran', mode:'edit', id: '<?= encrypt_url($account_id) ?>' })">
                                                <i class="bi bi-pencil fs-7"></i>
                                            </button>
                                            <button class="btn btn-sm btn-light text-danger p-1.5 rounded-2 btn_confirm cek_role" data-role='["owner","editor"]' hx-delete="<?= base_url($controller . '/delete') ?>" data-title="Hapus akun pendapatan" data-text="Yakin mau hapus akun <?= $nama_akun ?> ?" hx-vals='{"id":"<?= encrypt_url($account_id) ?>"}' hx-target="#htmx_target1" hx-swap="innerHTML">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach ?>
                            <!-- End Looping -->
                        <?php endif ?>
                    </div>

                </div>
            </div>
        </div>

    </div>

</div>

<script>
    if (typeof window.account_view === "undefined") {
        window.account_view = () => ({});
    }
</script>