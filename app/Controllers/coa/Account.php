<?php

namespace App\Controllers\coa;

use App\Controllers\BaseController;
use App\Controllers\BaseCrudController;
use App\Models\AuthModel;
use App\Models\coa\AccountModel;
use App\Models\room\RoomModel;
use App\Models\transaction\transactionDetailModel;

class Account extends BaseCrudController
{
    protected string $title = 'Account';
    protected string $controller = 'account';
    protected string $folder_ = 'coa';
    protected $HomeModel;
    protected $IndexModel;
    protected $UserModel;
    protected $AccountModel;
    protected $RoomModel;
    protected $TransactionDetailModel;
    protected $AuthModel;

    public function __construct()
    {
        // Set timezone ke Indonesia
        date_default_timezone_set('Asia/Jakarta');
        // Load model
        $this->AccountModel = new AccountModel();
        $this->IndexModel = $this->AccountModel;
        $this->RoomModel = new RoomModel();
        $this->AuthModel = new AuthModel();
        $this->TransactionDetailModel = new transactionDetailModel();
        $this->breadcrumb = [
            ['href' => $this->controller, 'title' => $this->title]
        ];
    }

    public function index(): string
    {
        $user_id = session()->get('user_id');
        $room_id = session()->get('room_id');
        $data['title'] = $this->title;
        $balances = $this->AccountModel->getWalletBalances($room_id);
        helper('text');

        // Pisahkan berdasarkan kategori untuk accordion
        $data['dompet']     = array_filter($balances, fn ($a) => $a['kelompok_akun'] == 1 && $a['is_wallet'] == 1);
        $data['pendapatan'] = array_filter($balances, fn ($a) => $a['kelompok_akun'] == 4);
        $data['pengeluaran'] = array_filter($balances, fn ($a) => $a['kelompok_akun'] == 5);
        $data2 = [];
        $data['controller'] = $this->controller;
        $data['data2'] = $data2;
        $data['file_view'] = $this->folder_ . '/' . $this->controller . '/index';
        return view('layout_lte/section', $data);
    }


    public function formulir($nomor_form = 1)
    {
        $param = $this->request->getGet('param');
        $mode  = $this->request->getGet('mode');
        $account = [];
        if ($mode == 'edit') {
            $id = $param;
            $account = $this->AccountModel->find(decrypt_url((string)$id));
        }
        $data['title'] = 'Pos Akun';
        $data['hx_post'] = 'post';
        $data['nomor_form'] = $nomor_form;
        $data['account'] = $account;
        $data['mode'] = $mode;
        $data['controller'] =  $this->controller;
        return view($this->folder_ . '/' . $this->controller . '/formulir', $data);
    }

    public function delete(): string
    {
        $hx_vals = $this->request->getRawInput();

        $id = decrypt_url($hx_vals['id']);
        if (!$id || !is_numeric($id)) {
            return view('layout_lte/alert/error.php', ['title' => 'Id tidak ditemukan']);
        }
        try {
            // cek dahulu apakah sudah dipakai ditransaksi
            $room_id = session()->get('room_id');
            $transaksi = $this->TransactionDetailModel
                ->select('tbl_transaction_detail.*, t.room_id')
                ->join('tbl_transaction t', 't.transaction_id = tbl_transaction_detail.transaction_id', 'inner')
                ->where('account_id', $id)->where('t.room_id', $room_id)->first();
            if ($transaksi) {
                return  swall('Ups, akun ini nggak bisa dihapus ya..', 'karena sudah pernah dipakai buat transaksi.', 'warning');
            }
            $this->IndexModel->delete($id);

            $jumlah = $this->IndexModel->db->affectedRows();
            if ($jumlah < 1) {
                return $this->view_alert_error();
            }
        } catch (\Throwable $th) {
            return th_alert($th, 'Gagal Menghapus Data ' . ucwords($this->title)  . ' !');
        }

        service('activitylog')->insert(
            'Delete ' . $this->controller . ' #' . $id,
            $this->controller . '/' . __FUNCTION__
        );

        $pesanSukses = 'Data sudah dihapus !';

        return  swall(
            $title ?? 'Sukses',
            $text ?? $pesanSukses,
            $icon ?? 'success',
            ['position' => 'top-end', 'showConfirmButton' => false, 'timer' => 1500, 'reload' => true]
        );
    }

    private function parent_id($data_akun, $data_where): string
    {
        if ($data_akun) {
            return $data_akun['parent_id'];
        } else {
            // jika belum ada anak akun.
            $data_akun2 = $this->AccountModel
                // ->where('parent_id IS NULL', null, false)
                ->where($data_where)
                ->orderBy('kode_akun', 'desc')
                ->first();
            if ($data_akun2) {
                return $data_akun2['account_id'] ?? '';
            }
        }
        return '';
    }

    public function save_akun(string $kelompok_akun_en): string
    {
        $input = $this->request->getPost();

        // ============================================================
        $kelompok_akun = decrypt_url($kelompok_akun_en);
        $room_id = session()->get('room_id');
        $data_where = [
            'room_id' => $room_id,
            'kelompok_akun' => $kelompok_akun
        ];
        if ((int)$kelompok_akun == 1) {
            $data_where['is_wallet'] = '1';
        }
        $data_akun = $this->AccountModel
            ->where('parent_id IS NOT NULL', null, false) // atau ->isNotNull('parent_id')
            ->where($data_where)
            ->whereNotIn('kode_akun', [$kelompok_akun . '-1099'])
            ->orderBy('kode_akun', 'desc')
            ->first();
        $data_kode_akun = $data_akun['kode_akun'] ?? '';
        $kode_akun = ($this->AccountModel->kode_akun($data_kode_akun, $kelompok_akun));
        $parent_id = $this->parent_id($data_akun, $data_where);
        if (empty(trim($parent_id))) {
            // $kode_akun = $kelompok_akun . '-1000';
            return swall('Parent ID tidak ditemukan', 'Harap hubungi administrator !', 'error');
        }
        if ((int)$kelompok_akun == 1 || (int)$kelompok_akun == 5) {
            $saldo_normal = 'DEBIT';
        } else {
            $saldo_normal = 'KREDIT';
        }
        // validasi_kodeakun dan nama_akun
        $nama_akun = trim($input['nama_akun'] ?? '');
        if (empty($nama_akun)) {
            return swall('Nama akun tidak boleh kosong !', 'Harap isi nama akun dengan benar', 'warning');
        }
        $account_id = $input['account_id'] ?? ''; //mode_edit
        $exists_account = [];
        if (empty($account_id)) {
            $exists_account = $this->AccountModel
                ->where('room_id', $room_id)
                ->groupStart()
                ->where('kode_akun', $kode_akun)
                ->orWhere('nama_akun', $nama_akun)
                ->groupEnd()
                ->first();
        }


        if ($exists_account) {
            $e_nama_akun = $exists_account['nama_akun'];
            $e_kode_akun = $exists_account['kode_akun'];
            if (mb_strtolower(trim($e_nama_akun)) === mb_strtolower(trim($nama_akun))) {
                return swall($e_nama_akun . ' Sudah Ada !', 'Nama akun tidak boleh sama dengan yang lain.', 'warning');
            }

            if ($e_kode_akun == $kode_akun) {
                $kode_akun = ($this->AccountModel->kode_akun($kode_akun, $kelompok_akun));
            }
        }
        $data_account = [
            'room_id' => $room_id,
            'kode_akun' => $kode_akun,
            'nama_akun' => $nama_akun,
            'parent_id' => $parent_id ?? null,
            'kelompok_akun' => $kelompok_akun,
            'saldo_normal' => $saldo_normal,
            'is_wallet' => (int)$kelompok_akun == 1 ? '1' : 0,
            'jenis_wallet' => $input['jenis_dompet'] ?? null
        ];




        $db = \Config\Database::connect();
        // 1. Mulai Database Transaction
        $db->transBegin();
        try {
            $title = 'Sukses';
            $pesanSukses = 'Berhasil simpan akun ' . $nama_akun . ' !';
            if (empty($account_id)) {
                $data_account['created_at'] = date('Y-m-d H:i:s');
                $data_account['created_by'] = session()->get('user_id');
                // Data baru=================
                $insert_account = $db->table('tbl_account')->insert($data_account);

                if (!$insert_account) {
                    $dbError = $db->error();
                    throw new \RuntimeException(
                        'Gagal insert account: ' . ($dbError['message'] ?? 'Unknown DB error')
                    );
                }

                $insert_account_id = $db->insertID();
                // saldo awal
                $saldo_awal = format_rupiah_to_number($input['saldo_awal']);
                if ($saldo_awal > 0) {
                    $saldoAwalAccountId = $this->AccountModel->saldoAwalAccountId();
                    if (empty($saldoAwalAccountId)) {
                        return swall('Akun Saldo Awal Tidak Ada', 'Harap Hubunngi Operator !', 'error');
                    }
                    // 1. Buat Header Transaksi khusus untuk wallet ini
                    $insert_trx_header = $db->table('tbl_transaction')->insert($this->AuthModel->dataTxHeader(session()->get('room_id'), session()->get('user_id'), date('Y-m-d H:i:s'), 'Pencatatan Saldo Awal ' . $nama_akun));
                    if (!$insert_trx_header) {
                        $dbError = $db->error();
                        throw new \RuntimeException(
                            'Gagal insert transaksi header: ' . ($dbError['message'] ?? 'Unknown DB error')
                        );
                    }


                    $transactionId = $db->insertID();

                    // 2. Masukkan Detail Transaksi (Debit ke Wallet, Kredit ke Akun Modal/Saldo Awal)
                    $walletTxDetails = [
                        [
                            'transaction_id' => $transactionId,
                            'account_id'     => $insert_account_id,
                            'debet'          => $saldo_awal,
                            'kredit'         => 0,
                            'keterangan'     => 'Saldo Awal ' . $nama_akun,
                            'created_at'     => date('Y-m-d H:i:s'),
                            'created_by'     => session()->get('user_id'),
                        ],
                        [
                            'transaction_id' => $transactionId,
                            'account_id'     => $saldoAwalAccountId,
                            'debet'          => 0,
                            'kredit'         => $saldo_awal,
                            'keterangan'     => 'Kontribusi Saldo Awal ' . $nama_akun,
                            'created_at'     => date('Y-m-d H:i:s'),
                            'created_by'     => session()->get('user_id'),
                        ]
                    ];

                    $db->table('tbl_transaction_detail')->insertBatch($walletTxDetails);
                }
                // ================
            } else {
                $data_account['updated_by'] = session()->get('user_id');
                $data_account['updated_at'] = date('Y-m-d H:i:s');
                $builder = $db->table('tbl_account');
                // MODE UPDATE
                $ok = $builder
                    ->where('account_id', decrypt_url($account_id))
                    ->where('room_id', $room_id)
                    ->update($data_account);

                if (!$ok) {
                    $dbError = $db->error();
                    throw new \RuntimeException(
                        'Gagal update account: ' . ($dbError['message'] ?? 'Unknown DB error')
                    );
                }
                $pesanSukses = 'Berhasil perbaharui akun ' . $nama_akun . ' !';
                $insert_account_id = $account_id;
                $title = 'Perbaharui Akun';
            }

            if ($db->transStatus() === false) {
                throw new \RuntimeException('Status transaksi DB gagal.');
            }
            $db->transComplete();
            return  swall(
                $title ?? 'Sukses',
                $pesanSukses,
                'success',
                ['position' => 'top-end', 'showConfirmButton' => false, 'timer' => 2000, 'reload' => true]
            );
        } catch (\Throwable $th) {
            $db->transRollback();
            return th_no_alert($th);
        }
    }
}
