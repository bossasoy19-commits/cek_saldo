<?php
$rooms = is_array($data_room ?? null) ? $data_room : [];
$baseCtrl = rtrim((string) ($controller ?? 'room'), '/');

$jenisLabelMap = [
    '1' => 'Pribadi / Keluarga',
    '2' => 'Bisnis / Usaha',
    '3' => 'Lainnya',
];
?>

<!--begin::Accordion-->

<div class="accordion" id="accordionExample">
    <div class="accordion-item">
        <h2 class="accordion-header">
            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                <i class="bi bi-door-open fs-4"></i> Room Anda
            </button>
        </h2>
        <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#accordionExample">
            <div class="accordion-body">
                <?php if (empty($rooms)) : ?>
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-body text-center py-5 text-muted">
                            <i class="bi bi-door-closed fs-1 d-block mb-2"></i>
                            <div class="fw-semibold text-dark">Belum ada room keuangan</div>
                            <small><a href="<?= base_url('add_room') ?>">Tambahkan room baru</a> untuk mulai mencatat keuangan, atau <a href="#collapseTwo" class="link-danger fw-semibold text-decoration-none" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-controls="collapseTwo">
                                    lihat recycle bin.
                                </a> </small>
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
                                                            <button type="button" class="dropdown-item d-flex align-items-center gap-2 text-danger btn_confirm" hx-delete="<?= base_url($controller . '/delete') ?>" data-title="<?= esc($namaRoom, 'attr') ?> Pindah ke Recycle Bin?" data-text="Tenang, room bisa dipulihkan kembali. 😊" hx-vals='{"id":"<?= encrypt_url($roomId) ?>"}' data-confirm="Ya, Pindahkan" hx-target="#htmx_target1" hx-swap="innerHTML">
                                                                <i class="bi bi-trash"></i> Singkirkan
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
            </div>
        </div>
    </div>
    <div class="accordion-item">
        <h2 class="accordion-header">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                <span class="d-flex flex-column text-start">
                    <span class="d-flex align-items-center gap-2 fw-semibold">
                        <i class="bi bi-recycle fs-4 text-danger"></i>
                        Recycle bin
                    </span>
                    <small class="text-muted fw-normal mt-1">
                        Daftar room yang pernah dikelola lalu dihapus. Klik <strong>Restore</strong> untuk mengaktifkannya kembali, atau <strong>Hapus Selamanya</strong> jika tidak ingin ruangan ini ada lagi.
                    </small>
                </span>
            </button>
        </h2>
        <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
            <div class="accordion-body">
                <div id="recycleBinContainer" hx-get="<?= base_url($controller . '/recycle_bin') ?>" hx-trigger="load, recycle:refresh from:body" hx-swap="innerHTML">
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-body text-center py-4 text-muted small">
                            <span class="spinner-border spinner-border-sm me-2" role="status"></span>
                            Memuat konten...
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<!--end::Accordion-->