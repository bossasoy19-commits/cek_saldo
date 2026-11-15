<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table      = 'tbl_users'; // nama tabel di database
    protected $primaryKey = 'user_id';    // primary key tabel

    protected $allowedFields = [
        'nama',
        'email',
        'no_wa',
        'password',
        'status_akun',
        'email_verified_at',
        'wa_verified_at',
        'created_at',
        'created_by',
        'updated_at',
        'updated_by',
        'deleted_at',
        'deleted_by',
    ];

    // Optional: kalo mau aktifin created_at sama updated_at otomatis
    protected $useTimestamps = false; // karena di tabel kamu manual, bukan format datetime
    // AUTO VALIDATION
    protected $validationRules = [
        'nama' => 'required|min_length[5]',
        'email' => 'required|valid_email|min_length[10]',
        'no_wa' => 'required|min_length[10]',
        'password' => 'required|min_length[6]',
    ];

    protected $validationMessages = [
        'nama' => [
            'required' => 'Nama wajib diisi',
            'min_length' => 'Nama minimal 3 karakter'
        ],
        'email' => [
            'required'   => 'Email wajib diisi',
            'valid_email' => 'Format email tidak valid',
            'min_length' => 'Email minimal 10 karakter'
        ],
        'no_wa' => [
            'required' => 'Nomor Whatsapp wajib dipilih',
            'min_length' => 'Nomor Whatsapp minimal 10 digit'
        ],
        'password' => [
            'required' => 'Password gak boleh kosong',
            'min_length' => 'Password minimal 6 karakter',
        ]
    ];

    protected $skipValidation = false; // wajib false agar validasi model aktif


    public function getTableData(): array
    {
        return $this->query_table_data()->findAll();
    }
    public function countTableData(): int
    {
        return $this->query_table_data()->countAllResults();
    }

    public function cek_username_exist($userName): string
    {
        $cek_username = $this->where('userName', $userName)->first();
        if ($cek_username) {
            return  alert('username sudah dipakai, gunakan username yang lain !');
        }
        return '';
    }
    public function cek_email_or_nowa_exist($email, $no_wa): string
    {
        $cek_user = $this
            ->groupStart()
            ->where('email', $email)
            ->orWhere('no_wa', $no_wa)
            ->groupEnd()
            ->first();

        if ($cek_user) {
            if ($cek_user['email'] == $email) {
                return alert('Email sudah digunakan!');
            }

            if ($cek_user['no_wa'] == $no_wa) {
                return alert('Nomor WhatsApp sudah digunakan!');
            }
        }

        return '';
    }

    public function pesan_wa(array $info = []): string
    {
        $nama = $info['nama'] ?? 'Bapak/ibu';
        $no_wa = $info['no_wa'] ?? '';
        $email = $info['email'] ?? '';
        $password = $info['password'] ?? '';

        $pesan = "
📢 *INFORMASI AKUN*

Halo, " . $nama . ".

Kami informasikan bahwa akun Anda telah berhasil dibuat dan sudah dapat digunakan untuk mengakses aplikasi.

Berikut informasi login akun Anda:

🔹 *no. whatsapp:* {$no_wa}
🔹 *email:* {$email}
🔹 *Password:* {$password}

Silakan gunakan username atau email untuk login ke aplikasi.

Catatan:
- Simpan informasi login dengan baik.
- Demi keamanan, segera ubah password setelah login.
- Jangan membagikan informasi login kepada orang lain.

Terima kasih.

Salam,
*Administrator*
";

        return trim($pesan);
    }
}
