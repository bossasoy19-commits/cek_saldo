<?php

namespace App\Controllers\coa;

use App\Controllers\BaseController;
use App\Controllers\BaseCrudController;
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

    public function __construct()
    {
        // Set timezone ke Indonesia
        date_default_timezone_set('Asia/Jakarta');
        // Load model
        $this->AccountModel = new AccountModel();
        $this->IndexModel = $this->AccountModel;
        $this->RoomModel = new RoomModel();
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


    public function formulir()
    {
        $data['title'] = 'Pendaftaran';
        $data['hx_post'] = 'post';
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
                return  swall('Ups, dompet ini nggak bisa dihapus ya..', 'soalnya sudah pernah dipakai buat transaksi.', 'warning');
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
            ['position' => 'top-end', 'showConfirmButton' => false, 'timer' => 2000, 'reload' => true]
        );
    }
}
