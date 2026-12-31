<div class="container">
    <?php
    $config = new \Config\Additional();
    $opt_jenis_room = $config->jenis_room;
    echo form_open(
        base_url(($controller . '/update_room')),
        [
            'id' => 'form_datas',
            'class' => 'row g-3 needs-validation',
            'novalidate' => 'novalidate',
            'autocomplete' => 'off',

            'data-title' => 'Simpan Data ' .  ucwords(str_replace('_', ' ', $title)),
            'data-text' => 'Cek dan pastikan data yang dimasukkan sudah benar !',
            'data-icon' => 'question',
            'data-confirm' => 'Ya, Simpan 💾',
            'data-cancel' => 'Cek kembali 🔍',
            'data-method' => 'POST',
        ]
    );
    echo f_input(['name' => 'nama_room', 'label' => 'Nama Room', 'value' => $data_lama['nama_room'] ?? ''], 'required');

    echo f_option([
        'name' => 'jenis_room',
        'label' => 'Jenis Room',
        'opt' => $opt_jenis_room,
        'selected' => $data_lama['jenis_room'] ?? '',
        'awal' => ['--Pilih Jenis', 'disabled '],
        'class_div' => 'col-lg-6'
    ], 'required', true);
    $opt_status_room = ['1' => 'Aktif', '0' => 'Tidak Aktif'];
    echo f_option([
        'name' => 'status_room',
        'label' => 'Status Room',
        'opt' => $opt_status_room,
        'selected' => $data_lama['status_room'] ?? '',
        // 'awal' => ['--Pilih Status', 'disabled '],
        'class_div' => 'col-lg-6'
    ], 'required', true);


    echo f_textarea(['name' => 'keterangan', 'label' => 'Keterangan', 'value' => $data_lama['keterangan'] ?? '']);

    ?>

    <?php if ($id_edit) : ?>
        <input type="hidden" name="id_encrypt" value="<?= encrypt_url($id_edit);  ?>">
    <?php endif ?>

    <!-- TRUE -->


    <hr>
    <div class="col-md-12">
        <button class="btn btn-primary" type="submit"><i class=" bi  <?= $id_edit ? 'bi-bookmark-check' : ' bi-floppy' ?> "></i> <?= $id_edit ? 'Perbaharui' : 'Simpan' ?> </button>
        <button class="btn btn-danger ms-5" type="button" data-bs-dismiss="modal"><i class=" bi bi-door-closed"></i> Close</button>
    </div>
    <div class="col-md-12" id="respon_htmx">

    </div>

    <?= form_close() ?>
</div>