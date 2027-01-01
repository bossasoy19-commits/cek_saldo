<?php

namespace App\Controllers\auth_saldo;

use App\Controllers\BaseController;
use App\Models\AuthModel;
use App\Models\room\RoomMemberModel;
use App\Models\room\RoomModel;
use App\Models\UserModel;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\ResponseInterface;


class Auth extends BaseController
{
    protected $controller = 'auth';
    protected $folder_ = 'auth_saldo';
    protected $title = 'Login';
    protected $UserModel;
    protected $AuthModel;
    protected $IndexModel;
    protected $RoomModel;
    protected $RoomMemberModel;
    public function __construct()
    {
        // Set timezone ke Indonesia
        $this->UserModel = new UserModel();
        $this->AuthModel = new AuthModel();
        $this->RoomModel = new RoomModel();
        $this->RoomMemberModel = new RoomMemberModel();
        $this->IndexModel = $this->UserModel;
        date_default_timezone_set('Asia/Jakarta');
        // Load model

    }
    public function index($form = "welcome"): string|RedirectResponse
    {
        if (session()->get('isLoggedIn')) {
            return  redirect()->to(base_url(''));
        }
        $data['title'] = $this->title;
        $data2 = [];
        $data['data2'] = $data2;
        $data['controller'] = $this->controller;
        $data['hx_post'] = 'post';
        $data['file_view'] = $this->folder_ . '/' . $this->controller . '/' . $form;
        return view('layout_lte/section_auth', $data);
    }
    public function akses_ditolak(): ResponseInterface
    {
        $data = [
            'title'      => 'Akses Ditolak',
            'data2'      => [],
            'controller' => $this->controller,
            'hx_post'    => 'post',
            'file_view'  => 'layout_lte/partials/403',
        ];

        $html = view('layout_lte/section_auth', $data);

        return $this->response
            ->setStatusCode(403)
            ->setHeader('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0, private')
            ->setHeader('Pragma', 'no-cache')
            ->setHeader('Expires', 'Thu, 01 Jan 1970 00:00:00 GMT')
            ->setBody($html);
    }


    public function login()
    {
        return $this->index('login');
    }
    public function create_guest()
    {
        $nama = 'GUEST-88204';
        $data = [
            'nama' => $nama,
            'password' => '123456',
            'status_akun' => 1,
            'created_at' => time(),
            'created_by' => 'guest',
        ];
        // cek email dan password yang sama
        // ====????
        // save data
        try {
            $result = $this->IndexModel->save($data);
            service('activitylog')->insert(
                'Register ' . $nama .  '-' . ($result ? ' berhasil' : ' gagal'),
                $this->controller . '/' . __FUNCTION__
            );
            if ($result === false) {
                return alert(
                    implode('<br>', $this->IndexModel->errors())
                );
            }
        } catch (\Throwable $th) {
            return th_no_alert($th);
        }

        $user_id = $this->IndexModel->getInsertID();

        // 🔥 redirect ke halaman sebelumnya
        $redirect = session()->get('redirect_url');
        $pesan = '';
        return alert($pesan ?: 'Sukses diproses !',  ['color' => 'alert-success', 'second' => '5']);
    }
    public function setup(): string|\CodeIgniter\HTTP\RedirectResponse
    {
        $user_id = session()->get('user_id');
        $user = $this->UserModel->find($user_id);

        if (!$user) {
            return redirect()->to('logout');
        }
        $room = $this->RoomModel->where('owner_user_id', $user_id)->first();
        if ($room) {
            // hanya boleh sekali setup;
            return redirect()->to('');
        }
        $data['title'] = 'Setup';
        $data2 = [];
        $data['data2'] = $data2;
        $data['add_room'] = 0;
        $data['controller'] = $this->controller;
        $data['file_view'] = $this->folder_ . '/' . $this->controller . '/setup';
        return view('layout_lte/section_auth', $data);
    }

    public function add_room(): string
    {
        $user_id = session()->get('user_id');
        $user = $this->UserModel->find($user_id);

        if (!$user) {
            return redirect()->to('logout');
        }

        $data['title'] = 'Tambah Room';
        $data2 = [];
        $data['add_room'] = 1;
        $data['data2'] = $data2;
        $data['controller'] = $this->controller;
        $data['file_view'] = $this->folder_ . '/' . $this->controller . '/setup';
        return view('layout_lte/section_auth', $data);
    }

    public function registers()
    {
        $data['title'] = 'Pendaftaran';
        $data['hx_post'] = 'post';
        $data['controller'] =  $this->controller;
        return view($this->folder_ . '/' . $this->controller . '/register', $data);
    }

    public function proccess()
    {
        $username = (string)$this->request->getPost('identity');
        $password = (string)$this->request->getPost('password');
        if (empty(trim($username)) || empty(trim($password))) {
            $html = 'Lengkapi No. WhatsApp/Email & Password !';
            return '<div class="alert alert-danger">' . $html . '</div>';
        }
        try {
            $user = $this->UserModel
                ->select('tbl_users.*')
                ->groupStart()
                ->where('tbl_users.email', $username)
                ->orWhere('tbl_users.no_wa', $username)
                ->orWhere('tbl_users.no_wa', hapus_62($username))
                ->groupEnd()
                ->groupStart()
                ->where('tbl_users.deleted_at', '')
                ->orWhere('tbl_users.deleted_at', null)
                ->groupEnd()
                ->first();

            // echo $this->UserModel->getLastQuery();
            // die;
        } catch (\Throwable $th) {
            return th_no_alert($th);
        }


        // ❌ user tidak ada
        if (!$user) {
            return alert('No. WhatsApp/Email : <b>' . $username . '</b> tidak ditemukan');
        }

        // ❌ password salah
        if (!password_verify($password, $user['password'])) {
            return '<div class="alert alert-danger">Password salah</div>';
        }

        // ✅ login sukses
        $user_id = $user['user_id'];
        $status_akun = $user['status_akun'];
        // ❌ status tidak aktif
        if ($status_akun != '1') {
            return '<div class="alert alert-danger"> <i class="fas fa-user-slash"></i> Akun ini tidak aktif !</div>';
        }
        // $room = $this->RoomModel->where('owner_user_id', $user_id)->findAll();


        // dd($room);

        $room = $this->RoomModel->room($user_id);
        session()->set([
            'user_id'    => $user_id,
            'userName'   => $username,
            'nama'   => $user['nama'],
            'user'   => $user,
            'isLoggedIn' => true,
            'room' => isset($room[0]) ? $room[0] : [],
            'data_room' => $room
        ]);

        // 🔥 redirect ke halaman sebelumnya
        $redirect = session()->get('redirect_url');
        service('activitylog')->insert(
            'Login Berhasil, username :' . $username,
            $this->controller . '/' . __FUNCTION__
        );
        if ($redirect) {
            session()->remove('redirect_url');
            return '<script>window.location.href="' . $redirect . '"</script>';
        }

        return '<script>window.location.href="/home"</script>';
    }

    public function logout($ajax = '')
    {
        service('activitylog')->insert(
            __FUNCTION__ . ' nama:' . session()->get('nama'),
            $this->controller . '/' . __FUNCTION__
        );
        session()->destroy();
        return redirect()->to(base_url('login'));
    }



    public function save_first_time($add_room = 0): string
    {
        $userId = session()->get('user_id');
        if (!$add_room) {
            $room = $this->RoomModel->where('owner_user_id', $userId)->first();
            if ($room) {
                return alert('Sepertinya kamu sudah pernah melakukan setup sebelumnya. Yuk, langsung lanjut ke <a href="' . base_url() . '">dashboard</a> !');
            }
        }

        $input = $this->request->getPost();


        // return d($input);

        $wallets = $input['wallets'] ?? null;
        $piutangs = $input['piutang'] ?? [];
        $hutangs = $input['hutang'] ?? [];

        $validPiutangs = array_filter($piutangs, function ($p) {
            return (float)($p['nominal'] ?? 0) > 0 && trim($p['nama'] ?? '') !== '';
        });




        if (!$input) {
            return alert('tidak ada post !',  ['color' => 'alert-danger', 'second' => '5']);
        }
        if (!$wallets) {
            return alert('Tentukan dompet minimal 1 !',  ['color' => 'alert-danger', 'second' => '5']);
        }

        $db = \Config\Database::connect();

        // 1. Mulai Database Transaction
        $db->transBegin();

        try {
            $now = date('Y-m-d H:i:s');
            // STEP 1: SIMPAN ROOM (tbl_room)
            // ============================================================
            // jangan ada nama yang sama
            $nm_room = $input['nama_room'] ?? 'Keuangan Pribadi';
            $dt_room = $this->RoomModel->where('owner_user_id', $userId)->where('nama_room', $nm_room)->countAllResults();
            if ((int) $dt_room > 0) {
                $this->response->setHeader('HX-Trigger', json_encode([
                    'wizard:set-step' => ['step' => 1],
                ], JSON_UNESCAPED_UNICODE));
                return swall('Nama room ' . $nm_room . ' sudah ada', 'Silahkan ganti nama room !', 'warning');
            }
            $db->table('tbl_room')->insert($this->AuthModel->dataRoom($input, $userId, $now));
            $roomId = $db->insertID();
            // STEP 2: SIMPAN MEMBER ROOM AS OWNER (tbl_room_member)
            // ============================================================
            $db->table('tbl_room_member')->insert($this->AuthModel->dataMember($roomId, $userId, $now));

            // STEP 3: GENERATE COA / AKUN DEFAULT LENGKAP (tbl_account)
            // ============================================================
            // 3a. Akun Induk Utama (5 Kelompok Standar Akuntansi)
            $db->table('tbl_account')->insertBatch($this->AuthModel->dataCoaHeader($roomId, $userId, $now));
            // 3b. Ambil ID Akun Induk yang baru dibuat
            $parentAccountId = $this->AuthModel->parentAccountId($roomId);
            // 3c. Buat Sub-Akun Standar Default
            // 1) Akun Penyeimbang Saldo Awal (di bawah Ekuitas)
            $db->table('tbl_account')->insert($this->AuthModel->dataSaldoAwalAccount($roomId, $parentAccountId, $userId, $now));
            $saldoAwalAccountId = $db->insertID();
            // 2) Kategori Pendapatan & Beban Umum (Opsional untuk onboarding)
            $db->table('tbl_account')->insertBatch($this->AuthModel->defaultSubAccounts($roomId, $parentAccountId, $userId, $now));
            // 3) INSERT KHUSUS AKUN PIUTANG & HUTANG GABUNGAN 
            // (Dilakukan secara terpisah agar kita bisa langsung ambil ID-nya via insertID())

            // Insert Piutang Usaha (1-2001)
            $db->table('tbl_account')->insert([
                'room_id'       => $roomId,
                'kode_akun'     => '1-2001',
                'nama_akun'     => 'Piutang',
                'parent_id'     => $parentAccountId['1'],
                'kelompok_akun' => 1,
                'saldo_normal'  => 'DEBIT',
                'is_wallet'     => 0,
                'created_at'    => $now,
                'created_by'    => $userId,
            ]);
            $piutangAccountId = $db->insertID();

            // Insert Hutang Usaha (2-1001)
            $db->table('tbl_account')->insert([
                'room_id'       => $roomId,
                'kode_akun'     => '2-1001',
                'nama_akun'     => 'Hutang',
                'parent_id'     => $parentAccountId['2'],
                'kelompok_akun' => 2,
                'saldo_normal'  => 'KREDIT',
                'is_wallet'     => 0,
                'created_at'    => $now,
                'created_by'    => $userId,
            ]);
            $hutangAccountId = $db->insertID();

            // return ($piutangAccountId . '--' . $hutangAccountId);
            // STEP 4: SIMPAN WALLETS & JURNAL SALDO AWAL
            // ============================================================
            $totalSaldoAwal = 0;
            $walletTxDetails = [];

            $counter = 1;
            foreach ($wallets as $wallet) {
                $saldo = (float)($wallet['saldo'] ?? 0);

                if ($saldo < 0) {
                    return alert('Saldo awal tidak boleh minus, ya 😊 <br>Tenang saja, kalau ada pengeluaran, nanti bisa dicatat melalui menu Transaksi Pengeluaran');
                }

                // Deteksi jenis wallet otomatis dari nama (opsional)
                $jenisWallet = $this->AuthModel->jenisWallet($wallet);

                // Insert ke tbl_account sebagai Wallet
                $db->table('tbl_account')->insert($this->AuthModel->dataWalletAccount(
                    $roomId,
                    '1-100' . $counter,
                    $wallet,
                    $parentAccountId,
                    $userId,
                    $now
                ));
                $walletAccountId = $db->insertID();

                // Jika dompet memiliki saldo awal > 0, buat 1 transaksi mandiri untuk wallet ini
                if ($saldo > 0) {
                    // 1. Buat Header Transaksi khusus untuk wallet ini
                    $db->table('tbl_transaction')->insert($this->AuthModel->dataTxHeader($roomId, $userId, $now));
                    $transactionId = $db->insertID();

                    // 2. Masukkan Detail Transaksi (Debit ke Wallet, Kredit ke Akun Modal/Saldo Awal)
                    $walletTxDetails = [
                        [
                            'transaction_id' => $transactionId,
                            'account_id'     => $walletAccountId,
                            'debet'          => $saldo,
                            'kredit'         => 0,
                            'keterangan'     => 'Saldo Awal ' . $wallet['nama'],
                            'created_at'     => $now,
                            'created_by'     => $userId,
                        ],
                        [
                            'transaction_id' => $transactionId,
                            'account_id'     => $saldoAwalAccountId,
                            'debet'          => 0,
                            'kredit'         => $saldo,
                            'keterangan'     => 'Kontribusi Saldo Awal ' . $wallet['nama'],
                            'created_at'     => $now,
                            'created_by'     => $userId,
                        ]
                    ];

                    $db->table('tbl_transaction_detail')->insertBatch($walletTxDetails);
                }

                $counter++;
            }


            // ============================================================
            // STEP 5: SIMPAN TRANSAKSI SALDO AWAL PIUTANG (JIKA DIISI)
            // ============================================================


            if (!empty($validPiutangs) && $piutangAccountId) {
                $db->table('tbl_transaction')->insert($this->AuthModel->dataTxHeader($roomId, $userId, $now, 'Pencatatan Awal Piutang'));
                $txPiutangId = $db->insertID();

                $piutangTxDetails = [];
                $totalPiutang = 0;

                foreach ($validPiutangs as $p) {
                    $nominal = (float)$p['nominal'];
                    $totalPiutang += $nominal;

                    $piutangTxDetails[] = [
                        'transaction_id' => $txPiutangId,
                        'account_id'     => $piutangAccountId,
                        'debet'          => $nominal,
                        'kredit'         => 0,
                        'keterangan'     => 'Awal Piutang dari: ' . trim($p['nama']),
                        'created_at'     => $now,
                        'created_by'     => $userId,
                    ];
                    $piutangTxDetails[] = [
                        'transaction_id' => $txPiutangId,
                        'account_id'     => $saldoAwalAccountId,
                        'debet'          => 0,
                        'kredit'         => $nominal,
                        'keterangan'     => 'Awal Piutang dari: ' . trim($p['nama']),
                        'created_at'     => $now,
                        'created_by'     => $userId,
                    ];
                }

                $db->table('tbl_transaction_detail')->insertBatch($piutangTxDetails);
            }

            // ============================================================
            // STEP 6: SIMPAN TRANSAKSI SALDO AWAL HUTANG (JIKA DIISI)
            // ============================================================
            $validHutangs = array_filter($hutangs, function ($h) {
                return (float)($h['nominal'] ?? 0) > 0 && trim($h['nama'] ?? '') !== '';
            });

            if (!empty($validHutangs) && $hutangAccountId) {
                $db->table('tbl_transaction')->insert($this->AuthModel->dataTxHeader($roomId, $userId, $now, 'Pencatatan Awal Hutang'));
                $txHutangId = $db->insertID();

                $hutangTxDetails = [];
                $totalHutang = 0;

                foreach ($validHutangs as $h) {
                    $nominal = (float)$h['nominal'];
                    $totalHutang += $nominal;
                }

                // Rincian ke akun hutang gabungan (Kredit)
                foreach ($validHutangs as $h) {
                    $nominal = (float)$h['nominal'];

                    $hutangTxDetails[] = [
                        'transaction_id' => $txHutangId,
                        'account_id'     => $hutangAccountId,
                        'debet'          => 0,
                        'kredit'         => $nominal,
                        'keterangan'     => 'Saldo Awal Hutang kepada: ' . trim($h['nama']),
                        'created_at'     => $now,
                        'created_by'     => $userId,
                    ];
                    $hutangTxDetails[] = [
                        'transaction_id' => $txHutangId,
                        'account_id'     => $saldoAwalAccountId,
                        'debet'          => $nominal,
                        'kredit'         => 0,
                        'keterangan'     => 'Saldo Awal Hutang kepada: ' . trim($h['nama']),
                        'created_at'     => $now,
                        'created_by'     => $userId,
                    ];
                }

                $db->table('tbl_transaction_detail')->insertBatch($hutangTxDetails);
            }

            // Jika status transaksi gagal (terjadi kesalahan query)
            if ($db->transStatus() === false) {
                // 1. Ambil detail error dari database
                $error = $db->error(); // Mengembalikan array ['code' => ..., 'message' => ...]
                $db->transRollback();
                throw new \Exception($error['message'] ?: 'Terjadi kesalahan pada transaksi database.');
            }

            $db->transCommit();

            $data_room = $this->RoomModel->room($userId);
            if ($data_room) {

                $targetRoomId = $roomId;
                $index = array_search($targetRoomId, array_column($data_room, 'room_id'), false);
                $room = $index !== false ? $data_room[$index] : null;
            }
            session()->set('data_room', $data_room);
            session()->set('room', $room);
            $this->RoomModel->set_session_room($room);
            $pesan = '';
            return alert($pesan ?: 'Sukses diproses !',  ['color' => 'alert-success', 'second' => '5']) .
                '<script>window.location.href="' . base_url() . '"</script>';
        } catch (\Throwable $th) {
            $db->transRollback();
            return th_no_alert($th);
        }
    }


    public function save(): string
    {
        helper('whatsapp');
        $input = $this->request->getPost();

        // ============================================================


        $email = $input['email'];
        $nama = $input['nama'];
        $no_wa = hapus_62($input['no_wa']);
        $password = $input['password'];
        $password_match = $input['password_match'];

        if ($password !== $password_match) {
            return alert('Password dan ulangi password tidak sama!');
        }
        // cek email dan nomor wa yang sama
        $cek_email_or_nowa_exist = $this->IndexModel->cek_email_or_nowa_exist($email, $no_wa);
        if ($cek_email_or_nowa_exist != '') {
            return $cek_email_or_nowa_exist;
        }

        // cek wa aktif.
        $not_registered = [$no_wa];
        $wa_aktif = curl_wa([
            'target' => $no_wa,
            'countryCode' => '62'
        ], 'validate');

        if ($wa_aktif) {
            $not_registered = $wa_aktif['not_registered'];
            $registered = $wa_aktif['registered'];
        }

        if ($not_registered) {
            return '<script>document.getElementById("no_wa").focus();</script>' . alert('Nomor : ' . implode(', ', $not_registered) . ' tidak terdaftar di whatsapp, gunakan nomor lain !');
        }
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        $data = [
            'nama' => $nama,
            'email' => $email,
            'no_wa' => ($no_wa),
            'password' => $password_hash,
            'email' => $email,
            'status_akun' => 1,
            'created_at' => time(),
            'created_by' => '159753',
        ];

        // ====????
        // save data
        try {
            $result = $this->IndexModel->save($data);
            if (!$result) {
                throw new \Exception('Gagal menyimpan detail debet: ' . implode(', ', $this->IndexModel->errors()));
            }
            service('activitylog')->insert(
                'Register ' . $nama . ' / ' . $no_wa . ' / ' . $email . '-' . ($result ? ' berhasil' : ' gagal'),
                $this->controller . '/' . __FUNCTION__
            );
            if ($result === false) {
                $errors = $this->IndexModel->errors();
                return alert(
                    implode('<br>', $errors)
                );
            }
        } catch (\Throwable $th) {
            return th_no_alert($th);
        }
        // ambil user id terinsert
        $user_id = $this->IndexModel->getInsertID();

        // 🔥 redirect ke halaman sebelumnya
        $redirect = session()->get('redirect_url');

        $pesanSukses = 'Cek email atau WhatsApp kamu untuk melihat informasi login, ya!';



        $message = $this->IndexModel->pesan_wa(['no_wa' => $no_wa, 'email' => $email, 'password' => $password, 'nama' => $nama]);

        $kirim = curl_wa([
            'target'  => $no_wa,
            'message' => $message,
        ], 'send');

        return "<script>const modal = bootstrap.Modal.getInstance( document.getElementById('globalModal') ); modal?.hide();</script>" .  swall(
            $title ?? 'Akun anda sudah dibuat !',
            $text ?? $pesanSukses,
            $icon ?? 'success',
            [
                'position' => 'center',
                'showConfirmButton' => true,
                'confirmButtonText' => 'Login sekarang',
                'allowOutsideClick' => false,
                'allowEscapeKey' => false,
                'redirect' => base_url('login') #redirect
            ]
        );
    }



    public function send_wa()
    {
        helper('whatsapp');

        $message = 'test message php';

        $kirim = curl_wa([
            'target'  => '085296071772',
            'message' => $message,
        ], 'send');

        if (!$kirim || ($kirim['status'] ?? 0) != 1) {
            return 'Gagal mengirim';
        }

        $db = db_connect();

        foreach ($kirim['id'] as $k => $id) {
            $db->table('tbl_wa_report')->insert([
                'id'      => $id,
                'target'  => $kirim['target'][$k],
                'message' => $message,
                'status'  => $kirim['process'],
            ]);
        }

        return 'Berhasil masuk antrean';
    }
    public function test_momor_wa($nomor)
    {
        $curl = curl_init();
        $token = 'qC3KG8fqWa74AtDGc7hM';

        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://api.fonnte.com/validate',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => array(
                'target' => $nomor,
                'countryCode' => '62'
            ),
            CURLOPT_HTTPHEADER => array(
                "Authorization: $token"
            ),
        ));

        $response = curl_exec($curl);

        curl_close($curl);
        echo $response;
    }



    public function autocomplete(): ResponseInterface
    {
        $q = trim((string) $this->request->getGet('q'));
        if (mb_strlen($q) < 3) {
            return $this->response->setJSON(['data' => []]);
        }

        $model = new UserModel();

        $rows = $model
            ->select('user_id, nama, email, no_wa, status_akun')
            ->where('deleted_at', null)
            ->groupStart()
            ->like('nama', $q)
            ->orLike('email', $q)
            ->orLike('no_wa', $q)
            ->groupEnd()
            ->orderBy('nama', 'ASC')
            ->limit(10)
            ->findAll();

        $data = array_map(static function (array $row): array {
            $statusLabel = (int) $row['status_akun'] === 1 ? 'AKTIF' : 'NONAKTIF';

            return [
                'id'       => encrypt_url($row['user_id']),
                'value'    => $row['nama'] . ' 🆗',
                'label'    => $row['nama'],
                'sublabel' => $row['email'] . ($row['no_wa'] ? ' • ' . $row['no_wa'] : ''),
                'badge'    => $statusLabel,
                'raw'      => $row,
            ];
        }, $rows);

        return $this->response->setJSON(['data' => $data]);
    }
}
