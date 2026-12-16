<div class="row justify-content-center">
    <div class=" col-sm-12">

        <!-- Header Branding -->
        <div class="text-center mb-4">
            <div class="d-inline-flex align-items-center justify-content-center bg-primary text-white rounded-circle mb-2 shadow-sm" style="width: 56px; height: 56px;">
                <i class="bi bi-person-plus-fill fs-3"></i>
            </div>
            <h3 class="fw-bold text-dark mb-1">Tambah Dompet</h3>
            <p class="text-muted small" id="reg_respon">Buat dompet</p>
        </div>

        <!-- Card Form Registrasi -->
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                <?php
                echo form_open(
                    base_url(($controller . '/save')),
                    [
                        'id' => 'form_datas',
                        'class' => 'row g-3 needs-validation',
                        'novalidate' => 'novalidate',
                        'autocomplete' => 'off',
                        'data-title' => 'Simpan Data ' .  ucwords(str_replace('_', ' ', $title)),
                        'data-text' => 'Cek dan pastikan data yang dimasukkan sudah benar !',
                        'data-icon' => 'question',
                        'data-target' => '#reg_respon',
                        'data-confirm' => 'Ya, Simpan 💾',
                        'data-cancel' => 'Cek kembali 🔍',
                        'data-method' => $hx_post ?? 'post',
                    ]
                );



                ?>

                <div class="col-md-12 mb-2">
                    <label for="nama_akun" class="form-label">Pilih Jenis Dompet </label>
                    <div class="input-group has-validation ">
                        <div class="col-sm-12 mt-0">
                            <div class="form-check form-check-inline">
                                <input checked class="form-check-input" type="radio" name="inlineRadioOptions" id="inlineRadio1" value="option1">
                                <label class="form-check-label" for="inlineRadio1">EWALLET</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="inlineRadioOptions" id="inlineRadio2" value="option2">
                                <label class="form-check-label" for="inlineRadio2">BANK</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="inlineRadioOptions" id="inlineRadio3" value="option3">
                                <label class="form-check-label" for="inlineRadio3">CASH</label>
                            </div>
                        </div>
                    </div>
                </div>


                <?php
                echo f_input([
                    'name' => 'nama_akun',
                    'label' => 'Nama Dompet',
                    'value' => $account['nama_akun'] ?? '',
                    'pesan' => 'Nama Akun minimal 3 karakter'
                ], 'required minlength="3" placeholder="Nama dompet"');
                echo f_input([
                    'name' => 'saldo_awal',
                    'label' => 'Saldo Awal',
                    'value' => '',
                ], 'placeholder="0"');

                ?>






                <div class="col-sm-12 mt-4">
                    <button type="submit" class="btn btn-primary btn-lg w-100 py-3 rounded-3 fw-semibold shadow-sm">
                        Simpan
                    </button>
                </div>

                <?php echo form_close(); ?>
            </div>



        </div>

        <!-- Footer Link Login -->
        <div class="text-center mt-4">
            <span class="text-muted small">Kembali ke</span>
            <a href="<?= base_url('') ?>" class="text-primary text-decoration-none fw-semibold small ms-1">
                Dashboard
            </a>
        </div>

    </div>
</div>