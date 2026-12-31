<style>
    .badge-owner-tech {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        padding: 0.25rem 0.65rem;
        font-size: 0.7rem;
        letter-spacing: 0.08em;
        color: #00e5ff;
        background: rgba(0, 229, 255, 0.12);
        border: 1px solid rgba(0, 229, 255, 0.6);
        border-radius: 0.45rem;
        box-shadow: 0 0 12px rgba(0, 229, 255, 0.28);
    }

    .tech-members-wrap {
        --tech-cyan: #00e5ff;
        --tech-border: rgba(13, 110, 253, 0.28);
    }

    .tech-label {
        letter-spacing: 0.12em;
        color: #0d6efd;
        font-weight: 700;
    }

    .tech-card,
    .tech-member-card {
        position: relative;
        border-radius: 0.85rem;
        border: 1px solid var(--tech-border);
        background: linear-gradient(145deg, rgba(13, 110, 253, 0.04), rgba(0, 229, 255, 0.02));
        transition: transform 0.18s ease, box-shadow 0.18s ease, border-color 0.18s ease;
    }

    .tech-member-card:hover {
        border-color: rgba(0, 229, 255, 0.65);
        box-shadow: 0 0 0 1px rgba(0, 229, 255, 0.18), 0 8px 20px rgba(13, 110, 253, 0.12);
        transform: translateY(-1px);
    }

    .tech-member-card.is-protected {
        border-color: rgba(255, 193, 7, 0.65);
        box-shadow: inset 3px 0 0 #ffc107;
    }

    .tech-avatar {
        width: 2.4rem;
        height: 2.4rem;
        border-radius: 0.65rem;
        display: grid;
        place-items: center;
        background: rgba(13, 110, 253, 0.12);
        color: #0d6efd;
        border: 1px solid rgba(0, 229, 255, 0.35);
    }

    .tech-badge-core {
        background: rgba(255, 193, 7, 0.18);
        color: #856404;
        border: 1px solid rgba(255, 193, 7, 0.55);
        font-weight: 600;
    }

    .tech-input:focus {
        border-color: var(--tech-cyan);
        box-shadow: 0 0 0 0.2rem rgba(0, 229, 255, 0.2);
    }

    .tech-btn-glow {
        box-shadow: 0 0 14px rgba(13, 110, 253, 0.35);
    }
</style>
<?php
// Hitung member tertua (fallback ke owner_user_id jika tanggal sama/kosong)
$oldestMemberId = null;
$oldestTs       = PHP_INT_MAX;

foreach ($members as $m) {
    if ($m['role'] == 'OWNER') {
        if ($m['user_id'] == $m['owner_user_id']) {

            $oldestMemberId = (int) $m['room_member_id'];
        }
    }
}
$roomEncId = encrypt_url((string) $room['room_id']);
?>

<div id="roomMembersContainer" x-data="{
         search: '',
         filterRole: 'ALL',
         showAddForm: false
     }" class="tech-members-wrap">

    <div id="roomMembers_return"></div>

    <!-- Header bar: info + tombol tambah member -->
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <div>
            <div class="small text-uppercase tech-label">Manajemen Akses</div>
            <div class="fw-semibold"><?= esc($room['nama_room']) ?>
                <span class="badge rounded-pill text-bg-dark ms-1"><?= count($members) ?> Member</span>
            </div>
        </div>

        <button type="button" class="btn btn-primary btn-sm tech-btn-glow d-inline-flex align-items-center gap-1" @click="showAddForm = !showAddForm">
            <i class="bi bi-person-plus-fill"></i>
            <span>Tambah Member</span>
        </button>
    </div>

    <!-- Form tambah member (HTMX) -->
    <div x-show="showAddForm" x-transition class="tech-card p-3 mb-3">
        <!-- <form hx-post="<?= base_url("room/{$roomEncId}/members/add") ?>" hx-target="#roomMembersContainer" hx-swap="outerHTML" class="row g-2 align-items-end">
            <?= csrf_field() ?> -->

        <?php
        echo form_open(
            base_url($controller . '/add_member'),
            [
                'id'           => 'form_datas',
                'class'        => 'row g-2 align-items-end needs-validation',
                'novalidate'   => 'novalidate',
                'autocomplete' => 'off',
                'data-title'   => 'Tambahkan Member',
                'data-text'    => 'Nanti member yang dipilih bisa ikut lihat data room kamu.',
                'data-icon'    => 'question',
                'data-confirm' => 'Ya, Tambahkan 👥',
                'data-cancel'  => 'Cek kembali 🔍',
                'data-method'  => 'POST',
                'data-target' => '#member_respon',
            ]
        );
        ?>
        <div class="col-12">
            <label for="cari_anggota_x99" class="form-label small fw-semibold mb-1">Pengguna Terdaftar</label>
            <!-- readonly onfocus="this.removeAttribute('readonly');" onblur="this.setAttribute('readonly', true);" -->
            <input required type="text" name="cari_anggota_x99" id="cari_anggota_x99" class="form-control form-control-sm tech-input my_autocomplete" autocomplete="off" data-url="<?= base_url('auth/autocomplete') ?>" data-on-select="isiFormUser" data-on-clear="clearFormUser" data-min-chars="3" minlength="3" placeholder="Ketik nama, email, atau no WA (min. 3 huruf)...">

            <input type="hidden" id="user_id" name="user_id">
            <input type="hidden" id="room_id" name="room_id" value="<?= $roomEncId ?>">
            <input type="hidden" id="user_email" name="email" readonly>
        </div>

        <div class="col-12 col-sm-6">
            <label for="role_select" class="form-label small fw-semibold mb-1">Hak Akses</label>
            <select required id="role_select" name="role" class="form-select form-select-sm tech-input">
                <option value="VIEWER">VIEWER</option>
                <option value="EDITOR">EDITOR</option>
            </select>
        </div>

        <div class="col-12 col-sm-6 d-flex gap-2">
            <button type="submit" class="btn btn-success btn-sm flex-grow-1">
                Simpan
            </button>
            <button type="button" class="btn btn-outline-secondary btn-sm" @click="showAddForm = false">
                Batal
            </button>
        </div>
        <?= form_close() ?>
        <hr>
        <div id="member_respon"></div>
    </div>

    <!-- Filter ringan untuk mobile/tablet -->
    <div class="row g-2 mb-3">
        <div class="col-7 col-sm-8">
            <input type="search" x-model="search" class="form-control form-control-sm tech-input" placeholder="Cari nama atau email...">
        </div>
        <div class="col-5 col-sm-4">
            <select x-model="filterRole" class="form-select form-select-sm tech-input">
                <option value="ALL">--Semua Role</option>
                <option value="OWNER">OWNER</option>
                <option value="EDITOR">EDITOR</option>
                <option value="VIEWER">VIEWER</option>
            </select>
        </div>
    </div>

    <!-- List member (tanpa tabel) -->
    <div class="d-flex flex-column gap-2">
        <?php
        $no = 0;
        foreach ($members as $m) : ?>
            <?php
            $no++;
            $memberId   = (int) $m['room_member_id'];
            $isProtected = ($memberId === $oldestMemberId);
            $isActive   = (int) $m['status_akses'] === 1;
            $role       = strtoupper((string) $m['role']);
            $searchText = strtolower(($m['nama'] ?? '') . ' ' . ($m['email'] ?? '') . ' ' . $role);
            ?>
            <div id="card_member_<?= $no ?>" class="tech-member-card p-3 <?= $isProtected ? 'is-protected' : '' ?>" data-search="<?= esc($searchText) ?>" data-role="<?= esc($role) ?>" x-show="
                     (filterRole === 'ALL' || $el.dataset.role === filterRole) &&
                     (search.trim() === '' || $el.dataset.search.includes(search.toLowerCase().trim()))
                 ">
                <div class="d-flex align-items-start justify-content-between gap-2">
                    <div class="d-flex align-items-center gap-2 min-w-0">
                        <div class="tech-avatar flex-shrink-0">
                            <i class="bi <?= $role === 'OWNER' ? 'bi-shield-lock-fill' : 'bi-person-fill' ?>"></i>
                        </div>
                        <div class="min-w-0">
                            <div class="d-flex flex-wrap align-items-center gap-1">
                                <span class="fw-semibold text-truncate"><span class="text text-muted"><?= $no ?>. </span><?= esc($m['nama'] ?? '') ?></span>
                                <?php if ($isProtected) : ?>
                                    <span class="badge tech-badge-core" title="Member tertua (terlindungi)">
                                        <i class="bi bi-lock-fill"></i> Primary Founder
                                    </span>
                                <?php endif; ?>
                            </div>
                            <div class="small text-muted text-truncate"><?= esc($m['email'] ?? '-') ?></div>
                            <div class="small text-muted">
                                Bergabung: <?= tanggal_indo($m['joined_at'] ?? $m['created_at'] ?? '-') ?>
                            </div>
                        </div>
                    </div>

                    <!-- Opsi tambahan (dropdown) -->
                    <div class="dropdown">
                        <button class="btn btn-sm btn-outline-secondary border-0" type="button" data-bs-toggle="dropdown">
                            <i class="bi bi-three-dots-vertical"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <button type="button" class="dropdown-item small" @click="navigator.clipboard?.writeText('<?= esc((string) $m['email']) ?>')">
                                    <i class="bi bi-clipboard me-1"></i> Salin Email
                                </button>
                            </li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <?php if (!$isProtected) : ?>
                                <li>
                                    <button type="button" class="dropdown-item d-flex align-items-center gap-2 text-danger btn_confirm" hx-delete="<?= base_url($controller . '/member_delete') ?>" data-title="Hapus Member ?" data-text='a.n "<?= $m['nama'] ?>" akan dihapus dari room ini.' hx-vals='{"id":"<?= encrypt_url($memberId) ?>","card_member":"card_member_<?= $no ?>"}' data-confirm="Ya, Hapus" hx-target="#roomMembers_return" hx-swap="innerHTML">
                                        <i class="bi bi-trash"></i> Hapus Member
                                    </button>
                                </li>
                            <?php endif ?>

                        </ul>
                    </div>
                </div>

                <!-- Opsi utama: On/Off Akses & Hak Akses -->
                <div class="row g-2 mt-2 pt-2 border-top border-secondary-subtle align-items-center">
                    <div class="col-12 col-sm-6">

                        <div class="form-check form-switch m-0">
                            <?php if (!$isProtected) : ?>
                                <input class="form-check-input" type="checkbox" role="switch" id="access_<?= $no ?>" <?= $isActive ? 'checked' : '' ?> <?= $isProtected ? 'disabled' : '' ?> hx-put="<?= base_url($controller . '/switch_access') ?>" hx-target="#roomMembers_return" hx-swap="innerHTML" hx-vals='js:{ status_akses: document.getElementById("access_<?= $no ?>").checked ? 1 : 0, id:"<?= encrypt_url($memberId) ?>" }' onchange="const lbl = this.nextElementSibling.querySelector('strong'); lbl.textContent = this.checked ? 'ON' : 'OFF'; lbl.className = this.checked ? 'text-success' : 'text-secondary';">
                            <?php endif ?>

                            <label class="form-check-label small" for="access_<?= $no ?>">
                                Akses: <strong class="<?= $isActive ? 'text-success' : 'text-secondary' ?>"><?= $isActive ? 'ON' : 'OFF' ?></strong>
                            </label>
                        </div>
                    </div>

                    <div class="col-12 col-sm-6 text text-end">
                        <?php if ($isProtected) : ?>
                            <span class="badge-owner-tech">
                                <i class="bi bi-shield-fill-check"></i>
                                <strong>OWNER</strong>
                            </span>
                        <?php else : ?>
                            <select class="form-select form-select-sm tech-input" aria-label="Hak Akses" <?= $isProtected ? 'disabled' : '' ?> hx-put="<?= base_url($controller . "/role_update") ?>" hx-target="#roomMembers_return" hx-swap="innerHTML" hx-trigger="change" hx-vals='js:{id:"<?= encrypt_url($memberId) ?>", nama_user:"<?= $m['nama'] ?>" }' name="role">
                                <option value="EDITOR" <?= $role === 'EDITOR' ? 'selected' : '' ?>>EDITOR</option>
                                <option value="VIEWER" <?= $role === 'VIEWER' ? 'selected' : '' ?>>VIEWER</option>
                            </select>
                        <?php endif ?>

                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<script>
    $(document).ready(function() {
        $(document).on('change', '.form-switch input[type="checkbox"]', function() {
            $(this).next('label').find('strong')
                .text(this.checked ? 'ON' : 'OFF')
                .toggleClass('text-success', this.checked)
                .toggleClass('text-secondary', !this.checked);
        });

        // Daftarkan perlakuan berbeda-beda di halaman/modul terkait
        AutocompleteHandlers.isiFormUser = function(item) {
            document.getElementById("user_id").value = item.id;
            document.getElementById("user_email").value = item.raw?.email ?? "";
            // showToastAndLog(`User ${item.label} dipilih`);
        };

        AutocompleteHandlers.clearFormUser = function(input) {
            document.getElementById("user_id").value = "";
            document.getElementById("user_email").value = "";
        };
    });
</script>