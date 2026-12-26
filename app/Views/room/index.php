<?php
$rooms = is_array($data_room ?? null) ? $data_room : [];
$baseCtrl = rtrim((string) ($controller ?? 'room'), '/');

$jenisLabelMap = [
    '1' => 'Pribadi / Keluarga',
    '2' => 'Bisnis / Usaha',
    '3' => 'Lainnya',
];
?>

<?php if (empty($rooms)) : ?>
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body text-center py-5 text-muted">
            <i class="bi bi-door-closed fs-1 d-block mb-2"></i>
            <div class="fw-semibold text-dark">Belum ada ruang kas</div>
            <small>Tambahkan room baru untuk mulai mencatat keuangan.</small>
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
            $isActive    = ((string) ($room['status_room'] ?? '0') === '1');
            $aksesAktif  = ((string) ($room['status_akses'] ?? '0') === '1');
            $joinedAt    = !empty($room['joined_at']) ? date('d M Y', strtotime((string) $room['joined_at'])) : '-';
            ?>
            <div class="col">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-body p-3 p-sm-4 d-flex flex-column justify-content-between gap-3">

                        <!-- Header Card: Door Icon + Nama Room + Dropdown Opsi -->
                        <div class="d-flex align-items-start justify-content-between gap-2">
                            <div class="d-flex align-items-center gap-3 min-w-0">
                                <div class="d-flex align-items-center justify-content-center rounded-3 <?= $isActive ? 'bg-primary-subtle text-primary' : 'bg-secondary-subtle text-secondary' ?> flex-shrink-0" style="width: 46px; height: 46px;">
                                    <i class="bi bi-door-open fs-4"></i>
                                </div>
                                <div class="min-w-0">
                                    <h6 class="fw-bold text-dark mb-1 text-truncate"><?= esc($namaRoom) ?></h6>
                                    <div class="d-flex flex-wrap align-items-center gap-1">
                                        <span class="badge rounded-pill bg-light text-dark border fw-normal">
                                            <?= esc($jenisLabel) ?>
                                        </span>
                                        <span class="badge rounded-pill <?= $isOwner ? 'bg-primary-subtle text-primary' : 'bg-secondary-subtle text-secondary' ?>">
                                            <?= esc($role ?: 'MEMBER') ?>
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <!-- Opsi Lain-lain -->
                            <div class="dropdown flex-shrink-0">
                                <button class="btn btn-sm btn-light border rounded-3" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Opsi room">
                                    <i class="bi bi-three-dots-vertical"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 rounded-3">
                                    <li>
                                        <a class="dropdown-item d-flex align-items-center gap-2" href="<?= base_url($baseCtrl . '/detail/' . $roomId) ?>">
                                            <i class="bi bi-eye text-info"></i> Detail
                                        </a>
                                    </li>

                                    <?php if ($isOwner) : ?>
                                        <li>
                                            <a class="dropdown-item d-flex align-items-center gap-2" href="<?= base_url($baseCtrl . '/edit/' . $roomId) ?>">
                                                <i class="bi bi-pencil-square text-warning"></i> Ubah
                                            </a>
                                        </li>
                                        <li>
                                            <hr class="dropdown-divider">
                                        </li>
                                        <li>
                                            <button type="button" class="dropdown-item d-flex align-items-center gap-2 text-danger btn_confirm" hx-delete="<?= base_url($controller . '/delete') ?>" data-title="Hapus <?= $namaRoom ?> ?" data-text="Tenang, room bisa dipulihkan hingga 60 hari setelah dihapus. 😊" hx-vals='{"id":"<?= encrypt_url($roomId) ?>"}' hx-target="#htmx_target1" hx-swap="innerHTML">
                                                <i class="bi bi-trash"></i> Hapus
                                            </button>
                                        </li>

                                    <?php endif; ?>
                                </ul>
                            </div>
                        </div>

                        <!-- Metadata Ringkas -->
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pt-2 border-top small text-muted">
                            <div class="d-flex align-items-center gap-2">
                                <span class="badge <?= $isActive ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' ?>">
                                    <?= $isActive ? 'Room Aktif' : 'Nonaktif' ?>
                                </span>
                                <span class="badge <?= $aksesAktif ? 'bg-info-subtle text-info' : 'bg-warning-subtle text-warning' ?>">
                                    <?= $aksesAktif ? 'Akses Aktif' : 'Akses Tertutup' ?>
                                </span>
                            </div>
                            <span>Gabung: <?= esc($joinedAt) ?></span>
                        </div>

                        <!-- Aksi Utama Masuk Room -->
                        <a href="<?= base_url('home/switch_room/' . encrypt_url($roomId) . '/0') ?>" class="btn btn-outline-primary btn-sm rounded-3 fw-semibold w-100 d-inline-flex align-items-center justify-content-center gap-2">
                            <i class="bi bi-door-open"></i> Masuk Room
                        </a>

                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>