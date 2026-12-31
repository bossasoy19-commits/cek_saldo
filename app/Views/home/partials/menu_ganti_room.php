<!-- Menu Ganti Room (Redirect biasa) -->
<?php
$rooms =  session()->get('data_room') ?? [];
$activeRoomId = (int) (session()->get('room_id') ?? 0);
$activeRoomName = 'Pilih Room';

foreach ($rooms as $r) {
    if ((int) $r['room_id'] === $activeRoomId) {
        $activeRoomName = $r['nama_room'] ?? ('Room #' . $r['room_id']);
        break;
    }
}
?>
<div class="dropdown">
    <?php
    $roomRole  = strtoupper((string) ($r['member_role'] ?? ''));
    $isOwner   = $roomRole === 'OWNER';
    $ownerInit = (!$isOwner && !empty($r['nama_user'])) ? inisial_string($r['nama_user']) : '';

    $parts = [trim((string) $activeRoomName)];
    if ($ownerInit !== '') {
        $parts[] = $ownerInit;
    }
    if ($roomRole !== '' && !$isOwner) {
        $parts[] = $roomRole;
    }
    $labelText = implode(' · ', $parts);
    ?>

    <button class="btn btn-outline-secondary btn-sm dropdown-toggle d-inline-flex align-items-center gap-1 text-start mw-100" type="button" data-bs-toggle="dropdown" aria-expanded="false">
        <i class="bi bi-door-open flex-shrink-0"></i>
        <span class="text-nowrap text-md-truncate" style="max-width: 240px;">
            <?= esc($labelText) ?>
        </span>
    </button>
    <ul class="dropdown-menu dropdown-menu-end shadow-sm">
        <li class="dropdown-header">Ganti Room</li>
        <?php if (empty($rooms)) : ?>
            <li><span class="dropdown-item-text text-muted small"><i class="bi bi-door-closed-fill"></i> Tidak ada room</span></li>
        <?php else : ?>
            <?php foreach ($rooms as $room) : ?>
                <?php
                $isCurrent = (int) $room['room_id'] === $activeRoomId;
                $role      = strtoupper((string) ($room['member_role'] ?? ''));
                $isOwner   = $role === 'OWNER';
                $ownerName = trim((string) ($room['nama_user'] ?? ''));
                $roomName  = trim((string) ($room['nama_room'] ?? ''));
                $href      = $isCurrent ? '#' : site_url('home/switch_room/' . encrypt_url($room['room_id']));

                $badgeClass = match ($role) {
                    'OWNER'  => $isCurrent ? 'bg-light text-dark' : 'bg-primary-subtle text-primary',
                    'EDITOR' => $isCurrent ? 'bg-light text-dark' : 'bg-info-subtle text-info-emphasis',
                    default  => $isCurrent ? 'bg-light text-dark' : 'bg-secondary-subtle text-secondary',
                };
                ?>
                <li>
                    <a class="dropdown-item d-flex align-items-center justify-content-between gap-3 py-2 px-3 <?= $isCurrent ? 'active fw-semibold' : '' ?>" href="<?= $href ?>" <?= $isCurrent ? 'aria-current="true"' : '' ?>>
                        <div class="d-flex flex-column min-w-0">
                            <span class="text-truncate"><?= esc($roomName) ?></span>
                            <?php if (!$isOwner && $ownerName !== '') : ?>
                                <small class="<?= $isCurrent ? 'text-white-50' : 'text-muted' ?> text-truncate">
                                    <i class="bi bi-person me-1"></i><?= esc($ownerName) ?>
                                </small>
                            <?php endif; ?>
                        </div>

                        <div class="d-flex align-items-center gap-2 flex-shrink-0">
                            <span class="badge rounded-pill <?= $badgeClass ?>" style="font-size: 0.68rem;">
                                <?= esc($role ?: 'MEMBER') ?>
                            </span>
                            <?php if ($isCurrent) : ?>
                                <i class="bi bi-check2 fs-6"></i>
                            <?php endif; ?>
                        </div>
                    </a>
                </li>
            <?php endforeach; ?>

        <?php endif; ?>
        <hr style="margin: 0px;">
        <li>
            <a class="dropdown-item d-flex justify-content-between align-items-center text text-primary " target="_blank" href="<?= base_url('add_room') ?>">
                <span class="me-2"><i class="bi bi-plus-circle"></i> Buat Room Baru</span>
            </a>
        </li>
    </ul>
</div>