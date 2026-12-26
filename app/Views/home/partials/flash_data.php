<?php if ($Msg = session()->getFlashdata('error')) : ?>
    <?= alert($Msg, ['color' => 'alert-danger']) ?>
<?php endif; ?>

<?php if ($Msg = session()->getFlashdata('success')) : ?>
    <?= alert($Msg, ['color' => 'alert-info']) ?>
<?php endif; ?>