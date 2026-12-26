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
    <button class="btn btn-outline-secondary btn-sm dropdown-toggle d-flex align-items-center gap-1" type="button" data-bs-toggle="dropdown" aria-expanded="false">
        <i class="bi bi-door-open"></i>
        <span class="text-truncate" style="max-width: 130px;"><?= esc($activeRoomName) ?></span>
    </button>
    <ul class="dropdown-menu dropdown-menu-end shadow-sm">
        <li class="dropdown-header">Ganti Room</li>
        <?php if (empty($rooms)) : ?>
            <li><span class="dropdown-item-text text-muted small"><i class="bi bi-door-closed-fill"></i> Tidak ada room</span></li>
        <?php else : ?>
            <?php foreach ($rooms as $room) : ?>
                <?php $isCurrent = (int) $room['room_id'] === $activeRoomId; ?>
                <li>
                    <a class="dropdown-item d-flex justify-content-between align-items-center <?= $isCurrent ? 'active fw-semibold' : '' ?>" href="<?= $isCurrent ? '#' : site_url('home/switch_room/' . encrypt_url($room['room_id'])) ?>">
                        <span class="me-2"><i class="bi bi-dot fs-5"></i><?= esc($room['nama_room'] ?? ('Room #' . $room['room_id'])) ?></span>
                        <?php if ($isCurrent) : ?>
                            <i class="bi bi-check2"></i>
                        <?php endif; ?>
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