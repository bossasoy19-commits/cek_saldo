<div class="row justify-content-center">
    <div class="col-md-12">

        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <!-- Header Branding (Menyatu dengan Card) -->
            <div class="bg-body-tertiary border-bottom px-4 py-3">
                <div class="d-flex align-items-center gap-3">
                    <?php if ($nomor_form == 1) :
                        $form = 'dompet';
                    ?>
                        <div class="d-flex align-items-center justify-content-center rounded-3 bg-primary text-white flex-shrink-0 shadow-sm" style="width: 48px; height: 48px;">
                            <i class="bi bi-wallet2 fs-4"></i>
                        </div>
                        <div class="min-w-0">
                            <h4 class="fw-bold text-body mb-0">Form Dompet</h4>
                            <div class="small text-body-secondary lh-sm mt-1" id="reg_respon">
                                Wadah penyimpanan uang (tunai, bank, atau e-wallet) untuk melacak saldo masuk, keluar, dan transfer.
                            </div>
                        </div>
                    <?php elseif ($nomor_form == 4) :
                        $form = 'akun pendapatan';
                    ?>
                        <div class="d-flex align-items-center justify-content-center rounded-3 bg-success text-white flex-shrink-0 shadow-sm" style="width: 48px; height: 48px;">
                            <i class="bi bi-arrow-down-left-circle fs-4"></i>
                        </div>
                        <div class="min-w-0">
                            <h4 class="fw-bold text-body mb-0">Form Akun Pendapatan</h4>
                            <div class="small text-body-secondary lh-sm mt-1" id="reg_respon">
                                Pos untuk menandai asal pemasukan—misalnya gaji, hasil jualan, atau bonus — biar laporan masuknya rapi.
                            </div>
                        </div>
                    <?php else :
                        $form = 'akun pengeluaran';
                    ?>
                        <div class="d-flex align-items-center justify-content-center rounded-3 bg-danger text-white flex-shrink-0 shadow-sm" style="width: 48px; height: 48px;">
                            <i class="bi bi-arrow-up-right-circle fs-4"></i>
                        </div>
                        <div class="min-w-0">
                            <h4 class="fw-bold text-body mb-0">Form Akun Beban/Pengeluaran</h4>
                            <div class="small text-body-secondary lh-sm mt-1" id="reg_respon">
                                Pos untuk menandai asal pengeluaran—misalnya makan, transport, atau belanja — biar laporan keluarnya rapi.
                            </div>
                        </div>
                    <?php endif ?>

                </div>
            </div>

            <!-- Body Form -->
            <div class="card-body p-4">
                <?php
                echo form_open(
                    base_url($controller . '/save_akun/' . encrypt_url($nomor_form)),
                    [
                        'id'           => 'form_datas',
                        'class'        => 'row g-3 needs-validation',
                        'novalidate'   => 'novalidate',
                        'autocomplete' => 'off',
                        'data-title'   => 'Simpan ' . ucwords(str_replace('_', ' ', $form)),
                        'data-text'    => 'Cek dan pastikan data yang dimasukkan sudah benar !',
                        'data-icon'    => 'question',
                        'data-target'  => '#reg_respon',
                        'data-confirm' => 'Ya, Simpan 💾',
                        'data-cancel'  => 'Cek kembali 🔍',
                        'data-method'  => $hx_post ?? 'post',
                    ]
                );
                ?>

                <?php if ($nomor_form == 1) : ?>
                    <!-- Jenis Dompet (Segmented Buttons ala Mobile) -->
                    <?php
                    $jenis_wallet = strtoupper(trim((string) ($account['jenis_wallet'] ?? '')));
                    $selected_wallet = in_array($jenis_wallet, ['EWALLET', 'BANK', 'CASH'], true)
                        ? $jenis_wallet
                        : 'EWALLET';
                    ?>
                    <div class="col-12">
                        <label class="form-label fw-semibold small text-body-secondary mb-2">
                            Pilih Jenis Dompet
                        </label>
                        <div class="btn-group w-100" role="group" aria-label="Pilih Jenis Dompet">
                            <input type="radio" class="btn-check" name="jenis_dompet" id="jenis_ewallet" value="EWALLET" <?= $selected_wallet === 'EWALLET' ? 'checked' : '' ?> autocomplete="off">
                            <label class="btn btn-outline-primary py-2" for="jenis_ewallet">
                                <i class="bi bi-phone me-1"></i> E-Wallet
                            </label>

                            <input type="radio" class="btn-check" name="jenis_dompet" id="jenis_bank" value="BANK" <?= $selected_wallet === 'BANK' ? 'checked' : '' ?> autocomplete="off">
                            <label class="btn btn-outline-primary py-2" for="jenis_bank">
                                <i class="bi bi-bank me-1"></i> Bank
                            </label>

                            <input type="radio" class="btn-check" name="jenis_dompet" id="jenis_cash" value="CASH" <?= $selected_wallet === 'CASH' ? 'checked' : '' ?> autocomplete="off">
                            <label class="btn btn-outline-primary py-2" for="jenis_cash">
                                <i class="bi bi-cash-stack me-1"></i> Cash
                            </label>
                        </div>
                    </div>
                <?php endif ?>



                <!-- Input Bawaan Helper -->
                <div class="col-12">
                    <?php
                    echo f_input([
                        'name'  => 'nama_akun',
                        'label' => 'Nama Pos',
                        'value' => $account['nama_akun'] ?? '',
                        'pesan' => 'Nama Akun minimal 3 karakter',
                    ], 'required minlength="3" placeholder="Nama pos"');
                    ?>
                </div>
                <?php if ($mode != 'edit') : ?>
                    <div class="col-12">
                        <?php
                        echo f_input([
                            'name'  => 'saldo_awal',
                            'label' => 'Saldo Awal',
                            'value' => $account['saldo_awal'] ?? '',
                            'class' => 'form-control ribuan',
                        ], 'inputmode="numeric" placeholder="0"');
                        ?>
                    </div>
                <?php else :
                    $account_id = $account['account_id'] ?? '';
                ?>
                    <?php if ($account_id > 0) : ?>
                        <input type="hidden" class="" id="account_id" name="account_id" value="<?= encrypt_url($account_id)  ?>">
                        <?php
                        echo  alert('Nama pos akun jangan ada yang sama ya, agar catatannya rapi', ['color' => 'alert-info']);
                        $label_simpan = 'Perbaharui akun';
                        ?>

                    <?php else : ?>
                        <?php
                        $class_hide = 'd-none';
                        echo alert('ERROR <br>Data tidak ditemukan, coba lagi !', ['color' => 'alert-danger']);
                        ?>
                    <?php endif ?>

                <?php endif ?>


                <!-- Aksi -->
                <div class="col-12 pt-2 d-grid gap-2">
                    <button type="submit" id="btn_submit_akun" class="btn btn-primary btn-lg py-3 rounded-3 fw-semibold shadow-sm <?= $class_hide ?? '' ?>">
                        <i class="bi bi-check2-circle me-1"></i> <?= $label_simpan ?? 'Simpan Akun' ?>
                    </button>
                    <!-- <a href="<?= base_url('') ?>" class="btn btn-link text-body-secondary text-decoration-none small">
                        <i class="bi bi-arrow-left me-1"></i> Kembali ke Dashboard
                    </a> -->
                </div>

                <?php echo form_close(); ?>
            </div>
        </div>

    </div>
</div>