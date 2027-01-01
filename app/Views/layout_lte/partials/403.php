<div class="container py-5">
    <div class="row justify-content-center">
        <div class=" col-sm-12">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-body p-4 p-sm-5">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
                        <span class="badge rounded-pill text-bg-warning-subtle text-warning-emphasis border border-warning-subtle px-3 py-2">
                            <i class="bi bi-shield-lock me-1" aria-hidden="true"></i>
                            Kode 403 · Batas Peran
                        </span>
                        <span class="small text-secondary">
                            Room sekarang:
                            <strong class="text-body">
                                <?= esc(session()->get('nama_room') ?? 'Tidak diketahui') ?>
                            </strong>
                            <?php if ($role = session()->get('member_role')) : ?>
                                <span class="text-body-secondary">(<?= esc(strtoupper((string) $role)) ?>)</span>
                            <?php endif; ?>
                        </span>
                    </div>

                    <h1 class="h4 fw-semibold mb-2"><?= $title ?? 'Halaman ini butuh akses lebih tinggi' ?></h1>
                    <p id="message" class="text-secondary mb-4">
                        <?= $message ?? 'Akun Anda belum diizinkan membuka fitur ini pada room yang sedang aktif. Anda bisa langsung berpindah ke room lain atau kembali ke halaman utama.' ?>

                    </p>

                    <div class="p-3 p-sm-4 rounded-3 bg-body-tertiary border mb-4">
                        <label class="form-label small fw-medium text-body-secondary mb-2">
                            Ganti ke room lain
                        </label>
                        <?= view('home/partials/menu_ganti_room') ?>
                    </div>

                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 pt-2 border-top">
                        <a href="<?= base_url('home') ?>" class="btn btn-dark px-3">
                            <i class="bi bi-arrow-left me-1" aria-hidden="true"></i>
                            Ke Beranda
                        </a>
                        <span class="small text-secondary">
                            Masih butuh akses? Minta ubah peran ke pengelola room.
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    window.addEventListener('pageshow', function(event) {
        if (event.persisted) {
            window.location.replace('<?= esc(site_url(''), 'js') ?>');
        }
    });
</script>