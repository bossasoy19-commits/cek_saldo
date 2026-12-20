<?php

namespace App\Models\coa;

use CodeIgniter\Model;

class AccountModel extends Model
{
    protected $table            = 'tbl_account';
    protected $primaryKey       = 'account_id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'account_id',
        'room_id',
        'kode_akun',
        'nama_akun',
        'parent_id',
        'kelompok_akun',
        'saldo_normal',
        'is_wallet',
        'jenis_wallet',
        'created_at',
        'created_by',
        'updated_at',
        'updated_by',
        'deleted_at',
        'deleted_by',
    ];

    protected bool $allowEmptyInserts = false;

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules      = [];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = [];
    protected $afterInsert    = [];
    protected $beforeUpdate   = [];
    protected $afterUpdate    = [];
    protected $beforeFind     = [];
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];
    public function getWalletBalances($room_id, $status_transaksi = 'POSTED')
    {
        return $this->select('tbl_account.room_id,tbl_account.account_id, tbl_account.nama_akun,tbl_account.is_wallet, tbl_account.kelompok_akun, tbl_account.kode_akun, tbl_account.jenis_wallet, 
                COALESCE(SUM(td.debet), 0) - COALESCE(SUM(td.kredit), 0) as saldo')
            ->join('tbl_transaction_detail td', 'td.account_id = tbl_account.account_id', 'left')
            ->join('tbl_transaction t', 't.transaction_id = td.transaction_id AND t.deleted_at IS NULL', 'left')
            ->where('tbl_account.room_id', $room_id)
            // ->where('tbl_account.is_wallet', 1)
            ->where('tbl_account.parent_id is not null')
            ->where('tbl_account.deleted_at', null)
            // Filter agar transaksi PENDING (atau selain POSTED) tidak masuk ke perhitungan saldo
            ->groupStart()
            ->where('t.status_transaksi', $status_transaksi)
            ->orWhere('t.transaction_id', null) // Untuk dompet yang belum pernah ada transaksinya sama sekali (agar tidak ikut terhapus karena left join)
            ->groupEnd()
            ->groupBy('tbl_account.account_id')
            ->findAll();
    }

    public function kode_akun(?string $kodeAkun = '1-1000', string $defaultPrefix = '1'): string
    {
        $kodeAkun = trim((string) $kodeAkun);

        if ($kodeAkun === '') {
            return $defaultPrefix . '-1001';
        }

        if (!str_contains($kodeAkun, '-')) {
            return $kodeAkun . '-1001';
        }

        [$prefix, $nomor] = explode('-', $kodeAkun, 2);
        $prefix = trim($prefix) !== '' ? trim($prefix) : $defaultPrefix;

        if ($nomor === '' || !ctype_digit($nomor)) {
            return $prefix . '-1001';
        }

        $nextNomor = str_pad((string) ((int) $nomor + 1), strlen($nomor), '0', STR_PAD_LEFT);

        return $prefix . '-' . $nextNomor;
    }

    public function saldoAwalAccountId(): string
    {
        $room_id = session()->get('room_id');
        $data = $this->select('tbl_account.account_id')
            ->where('room_id', $room_id)
            ->where('kode_akun', '3-9000')
            ->first();

        if ($data) {
            return  $account_id = $data['account_id'] ?? '';
        }

        return '';
    }
}
