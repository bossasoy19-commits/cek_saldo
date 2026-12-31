<?php
// Default jenis transaksi jika tidak dilempar dari controller: 'pemasukan', 'pengeluaran', atau 'transfer'
$trx_type = $type ?? 'pemasukan';
function option_wallet($wallets): string
{
    if (empty($wallets)) {
        return '';
    }

    $html = '';

    foreach ($wallets as $w) {
        $value = encrypt_url($w['account_id']);
        $nama = htmlspecialchars($w['nama_akun'], ENT_QUOTES, 'UTF-8');
        $jenis = htmlspecialchars($w['jenis_wallet'], ENT_QUOTES, 'UTF-8');

        $saldoRaw = (float)($w['saldo'] ?? 0);

        // Format saldo menggunakan logika desimal otomatis
        $decimals = ($saldoRaw == floor($saldoRaw)) ? 0 : 2;
        $saldoFormatted = number_format($saldoRaw, $decimals, ',', '.');

        // Indikator visual profesional jika saldo minus / kurang dari 0
        if ($saldoRaw < 0) {
            // Gunakan format kurung siku atau label khusus untuk minus agar menonjol
            $saldoText =  $saldoFormatted . " (Minus)";
        } else {
            $saldoText =  $saldoFormatted;
        }

        // Susun layout teks agar rapi: Nama Akun | Jenis (Saldo)
        $html .= "<option value=\"{$value}\">{$nama} — [{$jenis}] Rp. {$saldoText}</option>";
    }

    return $html;
}
?>

<div class="container-fluid py-3 px-3" x-data="transactionForm('<?= $trx_type ?>')">

    <!-- HEADER NAVIGATION & TIPE SWITCHER -->
    <div class="d-flex align-items-center justify-content-between mb-3">
        <div class="d-flex align-items-center gap-2">
            <a href="<?= base_url('home') ?>" class="btn btn-light rounded-circle p-2 shadow-sm border d-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                <i class="bi bi-arrow-left fs-5 text-dark"></i>
            </a>
            <h6 class="fw-bold text-dark mb-0" x-text="headerTitle()"></h6>
        </div>

        <!-- Badge Status Tipe -->
        <span class="badge px-3 py-2 rounded-pill fw-semibold" :class="badgeClass()">
            <i class="bi me-1" :class="badgeIcon()"></i>
            <span x-text="typeLabel()"></span>
            #<?= session()->get('nama_room') ?>
        </span>

    </div>

    <!-- MAIN FORM CARD -->

    <div class="card border-0 shadow-sm rounded-4 mb-3 pb-4">
        <div class="card-body p-4">

            <?php
            echo form_open(
                base_url(($controller ?? 'transaction') . '/save/' . ($type ?? 'pemasukan')),
                [
                    'id' => 'form_datas',
                    'class' => 'needs-validation',
                    'novalidate' => 'novalidate',
                    'autocomplete' => 'off',
                    'enctype' => 'multipart/form-data',
                    'data-title' => 'Simpan Transaksi',
                    'data-text' => 'Pastikan nominal dan detail transaksi sudah sesuai!',
                    'data-icon' => 'question',
                    'data-confirm' => 'Ya, Simpan 🚀',
                    'data-cancel' => 'Batal',
                    'data-method' => $hx_post ?? 'post',
                    'data-target' => '#respon_htmx',
                ]
            );
            ?>

            <!-- Hidden Field untuk Tipe Transaksi -->
            <input type="hidden" name="type" x-model="type">

            <!-- 1. INPUT NOMINAL DYNAMICAL COLOR -->
            <div class="mb-4 text-center p-3 rounded-4 border" :class="nominalCardClass()">
                <label class="form-label fw-semibold small mb-1" :class="nominalTextClass()" x-text="'Nominal ' + typeLabel()"></label>
                <div class="input-group input-group-lg justify-content-center">
                    <span class="input-group-text bg-transparent border-0 fw-bold fs-3" :class="nominalTextClass()">Rp</span>
                    <!-- Gunakan type="text" & inputmode="numeric" agar format titik bisa jalan -->
                    <input type="text" inputmode="numeric" x-model="formattedNominal" @input="formatInputNominal($event)" class="form-control border-0 bg-transparent fw-bold fs-2 text-start p-0 shadow-none" :class="nominalTextClass()" placeholder="0" required style="max-width: 220px;">

                    <!-- Hidden input asli yang dikirim ke backend/database (berisi angka murni tanpa titik) -->
                    <input type="hidden" name="nominal" x-model="rawNominal">
                </div>
            </div>

            <div class="row g-3">

                <!-- 2. TANGGAL & WAKTU -->
                <?php
                echo f_input([
                    'name' => 'tanggal',
                    'type' => 'datetime-local',
                    'label' => 'Tanggal & Waktu',
                    'value' => date('Y-m-d\TH:i'),
                    'class_div' => 'col-12'
                ], 'required');

                ?>

                <!-- 3A. DOMPET ASAL (Muncul pada Pengeluaran & Transfer) -->
                <div class="col-12" x-show="type === 'pengeluaran' || type === 'transfer'">
                    <label class="form-label fw-semibold text-dark small mb-1">
                        <span x-text="type === 'transfer' ? 'Dari Dompet (Sumber)' : 'Pilih Dompet'"></span>
                        <span class="text-danger">*</span>
                    </label>
                    <select name="from_wallet_id" class="form-select form-select-lg rounded-3 fs-6" :required="type === 'pengeluaran' || type === 'transfer'">
                        <option value="" disabled selected>-- Pilih Dompet --</option>
                        <?= option_wallet($wallets) ?>
                    </select>
                </div>

                <!-- 3B. DOMPET TUJUAN (Muncul pada Pemasukan & Transfer) -->
                <div class="col-12" x-show="type === 'pemasukan' || type === 'transfer'">
                    <label class="form-label fw-semibold text-dark small mb-1">
                        <span x-text="type === 'transfer' ? 'Ke Dompet (Tujuan)' : 'Masuk ke Dompet'"></span>
                        <span class="text-danger">*</span>
                    </label>
                    <select name="to_wallet_id" class="form-select form-select-lg rounded-3 fs-6" :required="type === 'pemasukan' || type === 'transfer'">
                        <option value="" disabled selected>-- Pilih Dompet --</option>
                        <?= option_wallet($wallets) ?>
                    </select>
                </div>

                <!-- 4. KATEGORI (Hanya Pemasukan & Pengeluaran) -->
                <div class="col-12" x-show="type !== 'transfer'">
                    <!-- LABEL KATEGORI PENGELUARAN -->
                    <label class="form-label fw-semibold text-dark small mb-1" x-show="type == 'pengeluaran'">
                        Kategori Pengeluaran <span class="text-danger">*</span>
                    </label>

                    <!-- LABEL PEMASUKAN YANG LEBIH NATURAL -->
                    <label class="form-label fw-semibold text-dark small mb-1" x-show="type == 'pemasukan'">
                        Sumber Pendapatan <span class="text-danger">*</span>
                    </label>
                    <select name="category_id" class="form-select form-select-lg rounded-3 fs-6" :required="type !== 'transfer'">
                        <option value="" disabled selected>-- Pilih --</option>

                        <!-- Optgroup Pemasukan -->
                        <template x-if="type === 'pemasukan'">
                            <g>
                                <?php
                                $no = 1;
                                if ($akun_pemasukan) : ?>
                                    <?php foreach ($akun_pemasukan as $akun) : ?>
                                        <option value="<?= encrypt_url($akun['account_id']) ?>"><?= $no++ . '. ' . $akun['nama_akun'] ?></option>
                                    <?php endforeach ?>
                                <?php endif ?>
                            </g>
                        </template>

                        <!-- Optgroup Pengeluaran -->
                        <template x-if="type === 'pengeluaran'">
                            <g>
                                <?php
                                $no = 1;
                                if ($akun_pengeluaran) : ?>
                                    <?php foreach ($akun_pengeluaran as $akun) : ?>
                                        <option value="<?= encrypt_url($akun['account_id']) ?>"><?= $no++ . '. ' .  $akun['nama_akun'] ?></option>
                                    <?php endforeach ?>
                                <?php endif ?>
                            </g>
                        </template>
                    </select>
                </div>

                <!-- 5. KETERANGAN / CATATAN -->
                <?php
                echo f_input([
                    'name' => 'keterangan',
                    'label' => 'Catatan / Keterangan',
                    'class_div' => 'col-12'
                ], 'placeholder="Contoh: Beli bensin, Gaji bulanan, Pindah saldo"');
                ?>

                <!-- 6. KAS GANTUNG & BUKTI / KUITANSI -->
                <div class="col-12">
                    <div class="p-3 border rounded-3 bg-light">
                        <div class="form-check form-switch mb-2" x-show="type != 'transfer'">
                            <input class="form-check-input" type="checkbox" role="switch" id="switchPending" x-model="isPending" name="is_pending" value="1">
                            <label class="form-check-label fw-semibold text-dark small" for="switchPending">
                                Simpan sebagai Transaksi Gantung (Pending)
                            </label>
                        </div>
                        <p class="text-muted fs-7 mb-2" x-show="isPending">
                            <i class="bi bi-info-circle text-warning me-1"></i> Transaksi pending tidak akan mempengaruhi saldo dompet sampai disetujui / dikonfirmasi.
                        </p>

                        <div class="mt-2" x-show="!isPending">
                            <label class="form-label fw-semibold text-dark small mb-1">Bukti / Nota (Opsional)</label>
                            <input type="file" name="attachment[]" class="form-control form-control-sm" accept="image/*,.pdf" multiple>
                        </div>
                    </div>
                </div>

            </div>

            <!-- ACTION BUTTONS -->
            <div class="row">
                <div class="col-md-12">
                    <p class="text-muted small mb-4" id="respon_htmx"></p>
                </div>
            </div>
            <div class="d-flex gap-2 mt-4">
                <a href="<?= base_url('dashboard') ?>" class="btn btn-light py-2 px-4 rounded-3 fw-semibold border">
                    Batal
                </a>
                <button type="submit" class="btn btn-primary py-2 px-4 rounded-3 fw-semibold w-100 shadow-sm text-white">
                    <i class="bi bi-check-circle me-1"></i> Simpan Transaksi
                </button>
            </div>

            <?php echo form_close(); ?>

        </div>
    </div>




</div>
<script>
    function transactionForm(initialType) {
        return {
            type: initialType || 'pemasukan', // pemasukan, pengeluaran, transfer
            nominal: '',
            rawNominal: '', // Angka murni untuk database (contoh: 1000000)
            formattedNominal: '', // Tampilan berformat (contoh: 1.000.000)
            isPending: false,

            // Fungsi untuk memformat angka secara otomatis saat diketik
            formatInputNominal(event) {
                // 1. Ambil hanya angka saja, buang karakter lain
                let value = event.target.value.replace(/[^0-9]/g, '');

                this.rawNominal = value; // Simpan angka murni

                // 2. Format dengan pemisah titik ribuan
                if (value !== '') {
                    this.formattedNominal = new Intl.NumberFormat('id-ID').format(value);
                } else {
                    this.formattedNominal = '';
                }
            },

            headerTitle() {
                if (this.type === 'pemasukan') return 'Tambah Pemasukan';
                if (this.type === 'pengeluaran') return 'Tambah Pengeluaran';
                return 'Transfer Antar Dompet';
            },
            typeLabel() {
                if (this.type === 'pemasukan') return 'Pemasukan';
                if (this.type === 'pengeluaran') return 'Pengeluaran';
                return 'Transfer';
            },
            badgeClass() {
                if (this.type === 'pemasukan') return 'bg-success-subtle text-success';
                if (this.type === 'pengeluaran') return 'bg-danger-subtle text-danger';
                return 'bg-primary-subtle text-primary';
            },
            badgeIcon() {
                if (this.type === 'pemasukan') return 'bi-plus-circle';
                if (this.type === 'pengeluaran') return 'bi-dash-circle';
                return 'bi-arrow-left-right';
            },
            nominalCardClass() {
                if (this.type === 'pemasukan') return 'bg-success-subtle border-success-subtle';
                if (this.type === 'pengeluaran') return 'bg-danger-subtle border-danger-subtle';
                return 'bg-primary-subtle border-primary-subtle';
            },
            nominalTextClass() {
                if (this.type === 'pemasukan') return 'text-success';
                if (this.type === 'pengeluaran') return 'text-danger';
                return 'text-primary';
            },
            submitBtnClass() {
                if (this.type === 'pemasukan') return 'btn-success';
                if (this.type === 'pengeluaran') return 'btn-danger';
                return 'btn-primary';
            }
        }
    }
</script>