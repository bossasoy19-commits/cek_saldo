<?php
$rooms          = is_array($room_deleted ?? null) ? $room_deleted : [];
$baseCtrl       = rtrim((string) ($controller ?? 'room'), '/');
$retentionDays  = (int) ($retention_days ?? 60);

$jenisLabelMap = [
    '1' => 'Pribadi / Keluarga',
    '2' => 'Bisnis / Usaha',
    '3' => 'Lainnya',
];
?>

<?php if (empty($rooms)) : ?>
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body text-center py-5 text-muted">
            <i class="bi bi-trash3 fs-1 d-block mb-2"></i>
            <div class="fw-semibold text-dark">Recycle Bin kosong</div>
            <small>Tidak ada room yang sedang menunggu penghapusan permanen, silahkan <a href="#collapseOne" class="link-success fw-semibold text-decoration-none" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-controls="collapseOne">
                    lihat room aktif anda.
                </a> </small>.</small>
        </div>
    </div>
<?php else : ?>
    <div class="row row-cols-1 row-cols-md-2 g-3">
        <?php foreach ($rooms as $room) : ?>
            <?php
            $roomId      = (int) ($room['room_id'] ?? 0);
            $namaRoom    = (string) ($room['nama_room'] ?? 'Tanpa Nama');
            $jenisKey    = (string) ($room['jenis_room'] ?? '');
            $jenisLabel  = $jenisLabelMap[$jenisKey] ?? ('Jenis ' . $jenisKey);
            $role        = strtoupper(trim((string) ($room['member_role'] ?? '')));
            $isOwner     = ($role === 'OWNER');
            $deletedAt   = (string) ($room['deleted_at'] ?? '');
            $infoSisa    = sisa_hari($deletedAt, $retentionDays);
            $daysLeft    = $infoSisa['days_remaining'];
            $isExpired   = $infoSisa['is_expired'];

            $badgeClass = $isExpired
                ? 'bg-danger-subtle text-danger'
                : ($daysLeft <= 7 ? 'bg-warning-subtle text-warning-emphasis' : 'bg-secondary-subtle text-secondary');
            ?>
            <div class="col" id="recycle-room-<?= $roomId ?>">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-body p-3 p-sm-4 d-flex flex-column justify-content-between gap-3">

                        <!-- Header -->
                        <div class="d-flex align-items-start justify-content-between gap-2">
                            <div class="d-flex align-items-center gap-3 min-w-0">
                                <div class="d-flex align-items-center justify-content-center rounded-3 bg-danger-subtle text-danger flex-shrink-0" style="width: 46px; height: 46px;">
                                    <i class="bi bi-door-closed fs-4"></i>
                                </div>
                                <div class="min-w-0">
                                    <h6 class="fw-bold text-dark mb-1 text-truncate"><?= esc($namaRoom) ?></h6>
                                    <div class="d-flex flex-wrap align-items-center gap-1">
                                        <span class="badge rounded-pill bg-light text-dark border fw-normal">
                                            <?= esc($jenisLabel) ?>
                                        </span>
                                        <span class="badge rounded-pill <?= $badgeClass ?>">
                                            <i class="bi bi-hourglass-split me-1"></i><?= esc($infoSisa['label']) ?>
                                        </span>
                                    </div>
                                </div>
                            </div>


                        </div>

                        <!-- Info Waktu -->
                        <div class="small text-muted border-top pt-2 d-flex flex-column gap-1">
                            <div class="d-flex justify-content-between">
                                <span>Dihapus</span>
                                <span class="fw-medium text-dark"><?= esc($deletedAt ? date('d M Y H:i', strtotime($deletedAt)) : '-') ?></span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span>Jadwal hapus permanen (<?= $retentionDays ?> hr)</span>
                                <span class="fw-medium text-dark"><?= esc($infoSisa['expires_formatted']) ?></span>
                            </div>
                        </div>

                        <!-- Tombol Cepat Mobile/Tablet -->
                        <?php if ($isOwner) : ?>
                            <div class="d-flex gap-2">
                                <button type="button" class="btn btn-outline-success btn-sm rounded-3 fw-semibold flex-fill btn_confirm" hx-delete="<?= base_url($baseCtrl . '/restore/') ?>" hx-target="#recycleBinContainer" hx-vals='{"id":"<?= encrypt_url($roomId)  ?>"}' hx-swap="innerHTML" data-title="Restore Room?" data-text="Pulihkan room &quot;<?= esc($namaRoom, 'attr') ?>&quot; ke daftar aktif?" data-icon="question" data-confirm="Ya, Restore" data-cancel="Batal">
                                    <i class="bi bi-arrow-counterclockwise me-1"></i> Restore
                                </button>
                                <button type="button" class="btn btn-outline-danger btn-sm rounded-3 fw-semibold flex-fill btn_confirm" hx-delete="<?= base_url($baseCtrl . '/hapus_selamanya') ?>" hx-target="#recycleBinContainer" hx-swap="innerHTML" hx-vals='{"id":"<?= encrypt_url($roomId)  ?>"}' data-title="Hapus Selamanya?" data-text="Room &quot;<?= esc($namaRoom, 'attr') ?>&quot; akan dihapus permanen dan tidak bisa dikembalikan." data-icon="warning" data-confirm="Ya, Hapus Permanen" data-cancel="Batal">
                                    <i class="bi bi-trash3 me-1"></i> Hapus Selamanya
                                </button>


                            </div>
                        <?php else : ?>
                            <div class="text-center small text-muted bg-light rounded-3 py-2">
                                <i class="bi bi-lock me-1"></i> Akses baca saja (bukan OWNER)
                            </div>
                        <?php endif; ?>

                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>