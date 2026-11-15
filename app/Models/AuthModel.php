<?php

namespace App\Models;

use CodeIgniter\Model;

class AuthModel extends Model
{

    public function dataRoom($input, $userId, $now = null): array
    {
        $now = $now ?? date('Y-m-d H:i:s');
        return [
            'nama_room'     => $input['nama_room'] ?? 'Keuangan Pribadi',
            'jenis_room'    => $input['jenis_room'] ?? 1,
            'owner_user_id' => $userId,
            'status_room'   => 1,
            'created_at'    => $now,
            'created_by'    => $userId,
        ];
    }
    public function dataMember($roomId, $userId, $now = null): array
    {
        $now = $now ?? date('Y-m-d H:i:s');
        return [
            'room_id'      => $roomId,
            'user_id'      => $userId,
            'role'         => 'OWNER',
            'status_akses' => 1,
            'joined_at'    => $now,
            'created_at'   => $now,
            'created_by'   => $userId,
        ];
    }
    public function dataSaldoAwalAccount($roomId, $parentAccountId, $userId, $now = null): array
    {
        $now = $now ?? date('Y-m-d H:i:s');
        return [
            'room_id'       => $roomId,
            'kode_akun'     => '3-9000',
            'nama_akun'     => 'Modal / Saldo Awal',
            'parent_id'     => $parentAccountId['3'],
            'kelompok_akun' => 3,
            'saldo_normal'  => 'KREDIT',
            'is_wallet'     => 0,
            'created_at'    => $now,
            'created_by'    => $userId,
        ];
    }
    public function dataWalletAccount($roomId, $kode_akun, $wallet, $parentAccountId, $userId, $now = null): array
    {
        $now = $now ?? date('Y-m-d H:i:s');
        return [
            'room_id'       => $roomId,
            'kode_akun'     => $kode_akun,
            'nama_akun'     => $wallet['nama'],
            'parent_id'     => $parentAccountId['1'],
            'kelompok_akun' => 1,
            'saldo_normal'  => 'DEBIT',
            'is_wallet'     => 1,
            'jenis_wallet'  => $this->jenisWallet($wallet),
            'created_at'    => $now,
            'created_by'    => $userId,
        ];
    }
    public function dataTxHeader($roomId, $userId, $now = null, $deskripsi = 'Pencatatan Saldo Awal Dompet'): array
    {
        $now = $now ?? date('Y-m-d H:i:s');
        return [
            'room_id'           => $roomId,
            'no_referensi'      => 'INIT-' . date('YmdHis'),
            'tanggal_transaksi' => date('Y-m-d'),
            'deskripsi'         => $deskripsi,
            'status_transaksi'  => 'POSTED',
            'created_at'        => $now,
            'created_by'        => $userId,
        ];
    }
    public function defaultSubAccounts($roomId, $parentAccountId, $userId, $now = null): array
    {
        $now = $now ?? date('Y-m-d H:i:s');
        return [
            // ==========================================
            // KELOMPOK 1: ASET LANCAR (Tambah Akun Piutang Default)
            // ==========================================
            // [
            //     'room_id'       => $roomId,
            //     'kode_akun'     => '1-2001',
            //     'nama_akun'     => 'Piutang',
            //     'parent_id'     => $parentAccountId['1'], // Induk Aset Lancar (1-1000)
            //     'kelompok_akun' => 1,
            //     'saldo_normal'  => 'DEBIT',
            //     'is_wallet'     => 0,
            //     'created_at'    => $now,
            //     'created_by'    => $userId,
            // ],

            // ==========================================
            // KELOMPOK 2: KEWAJIBAN / UTANG (Tambah Akun Hutang Default)
            // ==========================================
            // [
            //     'room_id'       => $roomId,
            //     'kode_akun'     => '2-1001',
            //     'nama_akun'     => 'Hutang',
            //     'parent_id'     => $parentAccountId['2'], // Induk Kewajiban (2-1000)
            //     'kelompok_akun' => 2,
            //     'saldo_normal'  => 'KREDIT',
            //     'is_wallet'     => 0,
            //     'created_at'    => $now,
            //     'created_by'    => $userId,
            // ],
            // ==========================================
            // KELOMPOK 4: PENDAPATAN
            // ==========================================
            [
                'room_id'       => $roomId,
                'kode_akun'     => '4-1001',
                'nama_akun'     => 'Uang Saku / Kiriman',
                'parent_id'     => $parentAccountId['4'],
                'kelompok_akun' => 4,
                'saldo_normal'  => 'KREDIT',
                'is_wallet'     => 0,
                'created_at'    => $now,
                'created_by'    => $userId,
            ],
            [
                'room_id'       => $roomId,
                'kode_akun'     => '4-1002',
                'nama_akun'     => 'Gaji / Upah Utama',
                'parent_id'     => $parentAccountId['4'],
                'kelompok_akun' => 4,
                'saldo_normal'  => 'KREDIT',
                'is_wallet'     => 0,
                'created_at'    => $now,
                'created_by'    => $userId,
            ],
            [
                'room_id'       => $roomId,
                'kode_akun'     => '4-1003',
                'nama_akun'     => 'Pendapatan Sampingan / Freelance',
                'parent_id'     => $parentAccountId['4'],
                'kelompok_akun' => 4,
                'saldo_normal'  => 'KREDIT',
                'is_wallet'     => 0,
                'created_at'    => $now,
                'created_by'    => $userId,
            ],
            [
                'room_id'       => $roomId,
                'kode_akun'     => '4-1004',
                'nama_akun'     => 'Pendapatan Keluarga / Usaha Bersama',
                'parent_id'     => $parentAccountId['4'],
                'kelompok_akun' => 4,
                'saldo_normal'  => 'KREDIT',
                'is_wallet'     => 0,
                'created_at'    => $now,
                'created_by'    => $userId,
            ],
            [
                'room_id'       => $roomId,
                'kode_akun'     => '4-1005',
                'nama_akun'     => 'Hasil Penjualan / Bisnis Online',
                'parent_id'     => $parentAccountId['4'],
                'kelompok_akun' => 4,
                'saldo_normal'  => 'KREDIT',
                'is_wallet'     => 0,
                'created_at'    => $now,
                'created_by'    => $userId,
            ],
            [
                'room_id'       => $roomId,
                'kode_akun'     => '4-1006',
                'nama_akun'     => 'Investasi / Dividen / Bunga',
                'parent_id'     => $parentAccountId['4'],
                'kelompok_akun' => 4,
                'saldo_normal'  => 'KREDIT',
                'is_wallet'     => 0,
                'created_at'    => $now,
                'created_by'    => $userId,
            ],
            [
                'room_id'       => $roomId,
                'kode_akun'     => '4-1007',
                'nama_akun'     => 'Bonus / Insentif / THR',
                'parent_id'     => $parentAccountId['4'],
                'kelompok_akun' => 4,
                'saldo_normal'  => 'KREDIT',
                'is_wallet'     => 0,
                'created_at'    => $now,
                'created_by'    => $userId,
            ],
            [
                'room_id'       => $roomId,
                'kode_akun'     => '4-1008',
                'nama_akun'     => 'Hadiah / Cashback / Refund',
                'parent_id'     => $parentAccountId['4'],
                'kelompok_akun' => 4,
                'saldo_normal'  => 'KREDIT',
                'is_wallet'     => 0,
                'created_at'    => $now,
                'created_by'    => $userId,
            ],
            [
                'room_id'       => $roomId,
                'kode_akun'     => '4-1099',
                'nama_akun'     => 'Pendapatan Lain-lain',
                'parent_id'     => $parentAccountId['4'],
                'kelompok_akun' => 4,
                'saldo_normal'  => 'KREDIT',
                'is_wallet'     => 0,
                'created_at'    => $now,
                'created_by'    => $userId,
            ],
            // ==========================================
            // KELOMPOK 5: BEBAN / PENGELUARAN
            // ==========================================
            [
                'room_id'       => $roomId,
                'kode_akun'     => '5-1001',
                'nama_akun'     => 'Makan & Minum',
                'parent_id'     => $parentAccountId['5'],
                'kelompok_akun' => 5,
                'saldo_normal'  => 'DEBIT',
                'is_wallet'     => 0,
                'created_at'    => $now,
                'created_by'    => $userId,
            ],
            [
                'room_id'       => $roomId,
                'kode_akun'     => '5-1002',
                'nama_akun'     => 'Transportasi & Bensin',
                'parent_id'     => $parentAccountId['5'],
                'kelompok_akun' => 5,
                'saldo_normal'  => 'DEBIT',
                'is_wallet'     => 0,
                'created_at'    => $now,
                'created_by'    => $userId,
            ],
            [
                'room_id'       => $roomId,
                'kode_akun'     => '5-1003',
                'nama_akun'     => 'Belanja Bulanan / Rumah Tangga',
                'parent_id'     => $parentAccountId['5'],
                'kelompok_akun' => 5,
                'saldo_normal'  => 'DEBIT',
                'is_wallet'     => 0,
                'created_at'    => $now,
                'created_by'    => $userId,
            ],
            [
                'room_id'       => $roomId,
                'kode_akun'     => '5-1004',
                'nama_akun'     => 'Pulsa, Paket Data & Internet',
                'parent_id'     => $parentAccountId['5'],
                'kelompok_akun' => 5,
                'saldo_normal'  => 'DEBIT',
                'is_wallet'     => 0,
                'created_at'    => $now,
                'created_by'    => $userId,
            ],
            [
                'room_id'       => $roomId,
                'kode_akun'     => '5-1005',
                'nama_akun'     => 'Kost / Tempat Tinggal & Utilitas',
                'parent_id'     => $parentAccountId['5'],
                'kelompok_akun' => 5,
                'saldo_normal'  => 'DEBIT',
                'is_wallet'     => 0,
                'created_at'    => $now,
                'created_by'    => $userId,
            ],
            [
                'room_id'       => $roomId,
                'kode_akun'     => '5-1006',
                'nama_akun'     => 'Pendidikan / Kuliah',
                'parent_id'     => $parentAccountId['5'],
                'kelompok_akun' => 5,
                'saldo_normal'  => 'DEBIT',
                'is_wallet'     => 0,
                'created_at'    => $now,
                'created_by'    => $userId,
            ],
            [
                'room_id'       => $roomId,
                'kode_akun'     => '5-1007',
                'nama_akun'     => 'Hiburan & Gaya Hidup',
                'parent_id'     => $parentAccountId['5'],
                'kelompok_akun' => 5,
                'saldo_normal'  => 'DEBIT',
                'is_wallet'     => 0,
                'created_at'    => $now,
                'created_by'    => $userId,
            ],
            [
                'room_id'       => $roomId,
                'kode_akun'     => '5-1008',
                'nama_akun'     => 'Cicilan / Utang & Paylater',
                'parent_id'     => $parentAccountId['5'],
                'kelompok_akun' => 5,
                'saldo_normal'  => 'DEBIT',
                'is_wallet'     => 0,
                'created_at'    => $now,
                'created_by'    => $userId,
            ],
            [
                'room_id'       => $roomId,
                'kode_akun'     => '5-1009',
                'nama_akun'     => 'Kesehatan & Obat-obatan',
                'parent_id'     => $parentAccountId['5'],
                'kelompok_akun' => 5,
                'saldo_normal'  => 'DEBIT',
                'is_wallet'     => 0,
                'created_at'    => $now,
                'created_by'    => $userId,
            ],
            [
                'room_id'       => $roomId,
                'kode_akun'     => '5-1010',
                'nama_akun'     => 'Sedekah & Sosial',
                'parent_id'     => $parentAccountId['5'],
                'kelompok_akun' => 5,
                'saldo_normal'  => 'DEBIT',
                'is_wallet'     => 0,
                'created_at'    => $now,
                'created_by'    => $userId,
            ],
            [
                'room_id'       => $roomId,
                'kode_akun'     => '5-1099',
                'nama_akun'     => 'Beban Lain-lain',
                'parent_id'     => $parentAccountId['5'],
                'kelompok_akun' => 5,
                'saldo_normal'  => 'DEBIT',
                'is_wallet'     => 0,
                'created_at'    => $now,
                'created_by'    => $userId,
            ],
        ];
    }
    public function dataCoaHeader($roomId, $userId, $now = null): array
    {
        $now = $now ?? date('Y-m-d H:i:s');
        return [
            [
                'room_id'       => $roomId,
                'kode_akun'     => '1-1000',
                'nama_akun'     => 'Aset Lancar',
                'parent_id'     => null,
                'kelompok_akun' => 1, // Aset
                'saldo_normal'  => 'DEBIT',
                'is_wallet'     => 0,
                'created_at'    => $now,
                'created_by'    => $userId,
            ],
            [
                'room_id'       => $roomId,
                'kode_akun'     => '2-1000',
                'nama_akun'     => 'Kewajiban / Utang',
                'parent_id'     => null,
                'kelompok_akun' => 2, // Liabilitas/Utang
                'saldo_normal'  => 'KREDIT',
                'is_wallet'     => 0,
                'created_at'    => $now,
                'created_by'    => $userId,
            ],
            [
                'room_id'       => $roomId,
                'kode_akun'     => '3-1000',
                'nama_akun'     => 'Ekuitas / Modal',
                'parent_id'     => null,
                'kelompok_akun' => 3, // Ekuitas
                'saldo_normal'  => 'KREDIT',
                'is_wallet'     => 0,
                'created_at'    => $now,
                'created_by'    => $userId,
            ],
            [
                'room_id'       => $roomId,
                'kode_akun'     => '4-1000',
                'nama_akun'     => 'Pendapatan',
                'parent_id'     => null,
                'kelompok_akun' => 4, // Pendapatan
                'saldo_normal'  => 'KREDIT',
                'is_wallet'     => 0,
                'created_at'    => $now,
                'created_by'    => $userId,
            ],
            [
                'room_id'       => $roomId,
                'kode_akun'     => '5-1000',
                'nama_akun'     => 'Beban / Pengeluaran',
                'parent_id'     => null,
                'kelompok_akun' => 5, // Beban
                'saldo_normal'  => 'DEBIT',
                'is_wallet'     => 0,
                'created_at'    => $now,
                'created_by'    => $userId,
            ],
        ];
    }

    public function parentAccountId($roomId): array
    {
        $db = \Config\Database::connect();
        $parentAset = $db->table('tbl_account')
            ->where(['room_id' => $roomId, 'kode_akun' => '1-1000'])
            ->get()->getRowArray();

        $parentLiabilitas = $db->table('tbl_account')
            ->where(['room_id' => $roomId, 'kode_akun' => '2-1000'])
            ->get()->getRowArray();
        $parentEkuitas = $db->table('tbl_account')
            ->where(['room_id' => $roomId, 'kode_akun' => '3-1000'])
            ->get()->getRowArray();

        $parentPendapatan = $db->table('tbl_account')
            ->where(['room_id' => $roomId, 'kode_akun' => '4-1000'])
            ->get()->getRowArray();
        $parentBeban = $db->table('tbl_account')
            ->where(['room_id' => $roomId, 'kode_akun' => '5-1000'])
            ->get()->getRowArray();

        $data = [
            '1' => $parentAset['account_id'],
            '2' => $parentLiabilitas['account_id'],
            '3' => $parentEkuitas['account_id'],
            '4' => $parentPendapatan['account_id'],
            '5' => $parentBeban['account_id']
        ];
        return $data;
    }

    public function jenisWallet($wallet): string
    {
        $namaLower = strtolower($wallet['nama']);
        $jenisWallet = 'CASH';
        if (str_contains($namaLower, 'ovo') || str_contains($namaLower, 'gopay') || str_contains($namaLower, 'dana') || str_contains($namaLower, 'shopee')) {
            $jenisWallet = 'EWALLET';
        } elseif (str_contains($namaLower, 'bri') || str_contains($namaLower, 'bca') || str_contains($namaLower, 'mandiri') || str_contains($namaLower, 'bank')) {
            $jenisWallet = 'BANK';
        }
        return $jenisWallet;
    }
}
