<?php
$rooms = is_array($data_room ?? null) ? $data_room : [];
$baseCtrl = rtrim((string) ($controller ?? 'room'), '/');
$config = new \Config\Additional();
$jenisLabelMap = $config->jenis_room;
?>

<!--begin::Accordion-->
<a href="<?= base_url('add_room') ?>" class="btn btn-primary rounded-circle shadow-lg d-flex align-items-center justify-content-center position-fixed fab-shine" style="right: 1.5rem; bottom: 5rem; width: 3.5rem; height: 3.5rem; z-index: 1030;" title="Tambah ruang baru" aria-label="Tambah ruang baru">
    <i class="bi bi-plus-lg fs-4 position-relative z-1"></i>
</a>

<style>
    .fab-shine {
        overflow: hidden;
        isolation: isolate;
        animation: fabHop 3.2s ease-in-out infinite;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .fab-shine::after {
        content: "";
        position: absolute;
        top: -30%;
        left: -130%;
        width: 65%;
        height: 160%;
        background: linear-gradient(115deg,
                transparent 0%,
                rgba(255, 255, 255, 0.1) 35%,
                rgba(255, 255, 255, 0.65) 50%,
                rgba(255, 255, 255, 0.1) 65%,
                transparent 100%);
        transform: skewX(-20deg);
        animation: fabSweep 3.2s ease-in-out infinite;
        pointer-events: none;
    }

    @keyframes fabHop {

        0%,
        100% {
            transform: translateY(0);
        }

        8% {
            transform: translateY(-7px);
        }

        16% {
            transform: translateY(0);
        }

        22% {
            transform: translateY(-3.5px);
        }

        28% {
            transform: translateY(0);
        }
    }

    @keyframes fabSweep {
        0% {
            left: -130%;
        }

        45%,
        100% {
            left: 160%;
        }
    }

    .fab-shine:hover {
        animation-play-state: paused;
        transform: translateY(-2px) scale(1.05);
        box-shadow: 0 0 0 4px rgba(13, 110, 253, 0.25), 0 0.75rem 1.5rem rgba(0, 0, 0, 0.25);
    }

    @media (prefers-reduced-motion: reduce) {

        .fab-shine,
        .fab-shine::after {
            animation: none;
        }
    }
</style>

<div class="accordion" id="accordionExample">

    <div class="accordion-item">
        <h2 class="accordion-header">
            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                <span class="d-flex flex-column text-start">
                    <span class="d-flex align-items-center gap-2 fw-semibold">
                        <i class="bi bi-door-open fs-4 text-success"></i>
                        Room Anda
                    </span>
                    <small class="text-muted fw-normal mt-1">
                        Daftar ruang kerja keuangan yang sedang dalam proses pengolahan.
                    </small>
                </span>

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
                                                    <!-- <li>
                                                        <a class="dropdown-item d-flex align-items-center gap-2" href="<?= base_url($baseCtrl . '/detail/' . $roomId) ?>">
                                                            <i class="bi bi-eye text-info"></i> Detail
                                                        </a>
                                                    </li> -->

                                                    <?php if ($isOwner) : ?>
                                                        <li>
                                                            <button class="dropdown-item d-flex align-items-center gap-2 btn_action" onclick="openHtmxModal({
                                                                url: '<?= base_url($controller . '/member') ?>',
                                                                title: 'Member Room ' + '<?= $namaRoom ?>' ,
                                                                static: true,
                                                                mode : '',
                                                                id : '<?= encrypt_url($roomId) ?>',
                                                                size: 'md' })" type="button">
                                                                <i class="bi bi-people text-info"></i> Member
                                                            </button>
                                                        </li>
                                                        <li>
                                                            <button class="dropdown-item d-flex align-items-center gap-2 btn_action" onclick="openHtmxModal({
                                                                url: '<?= base_url($controller . '/form') ?>',
                                                                title: 'Perbaharui Room ' + '<?= $namaRoom ?>' ,
                                                                static: true,
                                                                mode : 'edit',
                                                                id : '<?= encrypt_url($roomId) ?>',
                                                                size: 'lg' })" type="button">
                                                                <i class="bi bi-pencil-square text-warning"></i> Ubah
                                                            </button>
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


<script>
    (() => {
        const ROOM_MODAL_BODY_ID = 'modalMemberBody'; // sesuaikan ID body modal utama kamu

        // Pastikan Alpine memproses ulang elemen baru setelah HTMX swap di dalam modal
        document.addEventListener('htmx:afterSwap', (event) => {
            const target = event.detail?.target;
            if (!target) return;

            const container = target.id === 'roomMembersContainer' ?
                target :
                target.querySelector?.('#roomMembersContainer');

            if (container && window.Alpine && typeof window.Alpine.initTree === 'function') {
                window.Alpine.initTree(container);
            }
        });

        // Tangani respon toast/error dari endpoint HTMX (mis. HX-Trigger atau status >= 400)
        document.addEventListener('htmx:responseError', (event) => {
            const msg = event.detail?.xhr?.responseText || 'Gagal memproses perubahan member.';
            if (typeof swal === 'function') {
                swal('Gagal', msg.slice(0, 140), 'error');
            } else {
                console.error(msg);
            }
        });

        // Sinkronkan CSRF token CI4 otomatis pada setiap request HTMX
        document.addEventListener('htmx:configRequest', (event) => {
            const csrfMeta = document.querySelector('meta[name="csrf-token-value"]');
            const csrfHeader = document.querySelector('meta[name="csrf-header-name"]');
            if (csrfMeta && csrfHeader) {
                event.detail.headers[csrfHeader.content] = csrfMeta.content;
            }
        });

        // Helper opsional untuk membuka & memuat modal member dari tombol kartu Room
        window.openRoomMembersModal = function(url, modalSelector = '#modalMembers') {
            const modalEl = document.querySelector(modalSelector);
            const bodyEl = modalEl?.querySelector(`#${ROOM_MODAL_BODY_ID}`) || modalEl?.querySelector('.modal-body');
            if (!modalEl || !bodyEl) return;

            bodyEl.innerHTML = '<div class="py-5 text-center text-muted small">Memuat data member...</div>';
            if (window.bootstrap?.Modal) {
                bootstrap.Modal.getOrCreateInstance(modalEl).show();
            }
            if (window.htmx) {
                htmx.ajax('GET', url, {
                    target: bodyEl,
                    swap: 'innerHTML'
                });
            }
        };
    })();
</script>