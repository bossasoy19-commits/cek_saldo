<?php

namespace App\Controllers\room;

use App\Controllers\BaseController;
use App\Controllers\BaseCrudController;
use App\Models\room\RoomMemberModel;
use App\Models\room\RoomModel;
use PHPUnit\Framework\TestStatus\Warning;

class Room extends BaseCrudController
{
    protected string $title = 'Room';
    protected string $controller = 'room';
    protected string $folder_ = 'room';
    protected $HomeModel;
    protected $IndexModel;
    protected $UserModel;
    protected $AccountModel;
    protected $RoomModel;
    protected $RoomMemberModel;
    protected $TransactionDetailModel;
    protected $AuthModel;

    public function __construct()
    {
        // Set timezone ke Indonesia
        date_default_timezone_set('Asia/Jakarta');
        // Load model

        $this->RoomMemberModel = new RoomMemberModel();
        $this->RoomModel = new RoomModel();
        $this->IndexModel = $this->RoomModel;

        $this->breadcrumb = [
            ['href' => $this->controller, 'title' => $this->title]
        ];
    }

    public function index(): string
    {
        $user_id = session()->get('user_id');
        $room_id = session()->get('room_id');

        $data_room = $this->RoomModel->room($user_id);

        if (empty($room_id)) {
            $room = isset($data_room[0]) ? $data_room[0] : [];
        } else {
            $targetRoomId = $room_id;
            $index = array_search($targetRoomId, array_column($data_room, 'room_id'), false);
            $room = $index !== false ? $data_room[$index] : null;
        }
        session()->set('data_room', $data_room);
        session()->set('room', $room);
        $this->RoomModel->set_session_room($room);
        $data2 = [];
        $data['title'] = $this->title;
        $data['data_room'] = $data_room;
        $data['controller'] = $this->controller;
        $data['data2'] = $data2;
        $data['file_view'] = $this->controller . '/index';
        return view('layout_lte/section', $data);
    }
    public function recycle_bin(): string
    {
        $user_id = session()->get('user_id');
        $room_id = session()->get('room_id');

        // $data_room = session()->get('data_room');
        $room_deleted = $this->RoomModel->room_deleted($user_id);
        $data2 = [];
        $data['room_deleted'] = $room_deleted;
        $data['controller'] = $this->controller;
        $data['data2'] = $data2;
        return view($this->controller . '/recycle_bin', $data);
    }

    public function delete(): string
    {
        $hx_vals = $this->request->getRawInput();



        $id = decrypt_url($hx_vals['id']);

        if (!$id || !is_numeric($id)) {
            return view('layout_lte/alert/error.php', ['title' => 'Id tidak ditemukan']);
        }
        try {
            $user_id = session()->get('user_id');
            $room_id = session()->get('room_id');
            // Pastikan record memang milik user ini / valid sebelum soft delete
            $room = $this->IndexModel
                ->where('room_id', $id)
                ->where('owner_user_id', $user_id)
                ->first();

            if (!$room) {
                return $this->view_alert_error();
            }

            // Opsional: catat siapa yang menghapus (pakai query builder/update terpisah)
            $this->IndexModel->update($id, ['deleted_by' => $user_id]);

            $deleted = $this->IndexModel->delete($id, false);
            if (!$deleted || $this->IndexModel->db->affectedRows() < 1) {
                return $this->view_alert_error();
            }
        } catch (\Throwable $th) {
            return th_alert($th, 'Gagal Memproses Data ' . ucwords($this->title)  . ' !');
        }

        service('activitylog')->insert(
            'Delete ' . $this->controller . ' #' . $id,
            $this->controller . '/' . __FUNCTION__
        );

        $pesanSukses = 'Data sudah dipindahkan ke recycle bin !';

        if ($room_id == $id) {
            session()->remove('room_id');
        }

        return  swall(
            $title ?? 'Sukses',
            $text ?? $pesanSukses,
            $icon ?? 'success',
            ['position' => 'top-end', 'showConfirmButton' => false, 'timer' => 1500, 'reload' => true]
        );
    }

    public function hapus_selamanya(): string
    {
        $hx_vals = $this->request->getRawInput();



        $id = decrypt_url($hx_vals['id']);

        if (!$id || !is_numeric($id)) {
            return view('layout_lte/alert/error.php', ['title' => 'Id tidak ditemukan']);
        }
        try {
            $user_id = session()->get('user_id');
            // Pastikan record memang milik user ini / valid sebelum soft delete
            $room = $this->IndexModel
                ->onlyDeleted()
                ->where('room_id', $id)
                ->where('owner_user_id', $user_id)
                ->first();
            if (!$room) {
                return $this->view_alert_error();
            }
            $deleted = $this->IndexModel->delete($id, true);
            if (!$deleted || $this->IndexModel->db->affectedRows() < 1) {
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
    public function restore(): string
    {
        $hx_vals = $this->request->getRawInput();

        $id = decrypt_url($hx_vals['id']);

        if (!$id || !is_numeric($id)) {
            return view('layout_lte/alert/error.php', ['title' => 'Id tidak ditemukan']);
        }
        try {
            $user_id = session()->get('user_id');
            $room = $this->IndexModel
                ->onlyDeleted()
                ->where('room_id', $id)
                ->where('owner_user_id', $user_id)
                ->first();
            if (!$room) {
                return $this->view_alert_error();
            }

            $restored = $this->IndexModel
                ->withDeleted()
                ->update($id, [
                    'deleted_at' => null,
                    'deleted_by' => null,
                    'updated_by' => $user_id,
                ]);

            if (!$restored || $this->IndexModel->db->affectedRows() < 1) {
                return $this->view_alert_error('Tidak ada data direstore. Refresh halaman dan coba lagi !');
            }
        } catch (\Throwable $th) {
            return th_alert($th, 'Gagal Restore Data Room ' . ucwords($this->title)  . ' !');
        }

        service('activitylog')->insert(
            'Delete ' . $this->controller . ' #' . $id,
            $this->controller . '/' . __FUNCTION__
        );

        $pesanSukses = 'Selamat, Room Sudah Direstore !';

        return  swall(
            $title ?? 'Sukses',
            $text ?? $pesanSukses,
            $icon ?? 'success',
            ['position' => 'top-end', 'showConfirmButton' => false, 'timer' => 1500, 'reload' => true]
        );
    }
    public function member_delete(): string
    {
        $hx_vals = $this->request->getRawInput();

        $id = decrypt_url($hx_vals['id']);
        $card_member = ($hx_vals['card_member']);

        if (!$id || !is_numeric($id)) {
            return view('layout_lte/alert/error.php', ['title' => 'Id tidak ditemukan']);
        }
        try {
            $user_id = session()->get('user_id');
            $deleted = $this->RoomMemberModel->delete($id);

            if (!$deleted || $this->IndexModel->db->affectedRows() < 1) {
                return $this->view_alert_error('Tidak ada data terhapus. Refresh halaman dan coba lagi !');
            }
        } catch (\Throwable $th) {
            return th_alert($th, 'Gagal Hapus Data Member ' . ucwords($this->title)  . ' !');
        }

        service('activitylog')->insert(
            'Delete ' . $this->controller . ' #' . $id,
            $this->controller . '/' . __FUNCTION__
        );

        return '<script>$("#' . $card_member . '").slideUp(300); showToastAndLog("✔ Member dihapus.");</script>';
    }

    public function member()
    {
        $param = $this->request->getGet('param');
        $mode  = $this->request->getGet('mode');

        $room_id = decrypt_url((string)$param);
        if (empty($room_id) || !ctype_digit((string) $room_id)) {
            return alert('Room tidak ditemukan.');
        }

        $roomIdInt = (int) $room_id;

        // Opsional: pastikan room ada & belum di-soft-delete
        $room = $this->RoomModel
            ->where('room_id', $roomIdInt)
            ->where('deleted_at IS NULL', null, false)
            ->first();

        if (!$room) {
            return alert('Data Room tidak ditemukan.');
        }

        // Ambil semua member di room tersebut
        $members = $this->RoomMemberModel->getMembersByRoom($roomIdInt);


        $data['title'] = 'Member Room';
        $data['mode'] = $mode;
        $data['room'] = $room;
        $data['members'] = $members;
        $data['room_id'] = $roomIdInt;
        $data['controller'] =  $this->controller;
        return view($this->folder_ . '/' . $this->controller . '/_member', $data);
    }
    public function update_room(): string
    {
        // $input = $this->request->getPost();
        $input = $this->request->getRawInput();

        // ============================================================

        $nama_room   = $input['nama_room'];
        $jenis_room = decrypt_url($input['jenis_room']);
        $status_room = decrypt_url($input['status_room']);
        $keterangan = $input['keterangan'];
        $id_encrypt = $input['id_encrypt'];


        $data = [
            'nama_room' => $nama_room,
            'jenis_room' => $jenis_room,
            'status_room' => ($status_room),
            'keterangan' => $keterangan,
            'updated_at' => time(),
            'updated_by' => session()->get('user_id'),
        ];
        // save data
        try {
            $result = $this->IndexModel->update(decrypt_url($id_encrypt), $data);
            if (!$result) {
                throw new \Exception('Gagal menyimpan room: ' . implode(', ', $this->IndexModel->errors()));
            }
            service('activitylog')->insert(
                'Update Room ' . $nama_room . ($result ? ' berhasil' : ' gagal'),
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

        $pesanSukses = 'Room "' . $nama_room . '" telah diperbaharui !';

        return  swall(
            $title ?? 'Sukses',
            $pesanSukses,
            'success',
            ['position' => 'top-end', 'showConfirmButton' => false, 'timer' => 2000, 'reload' => true]
        );
    }
    public function switch_access(): string
    {
        $input = $this->request->getRawInput();
        // ============================================================

        $status_akses   = $input['status_akses'];
        $room_member_id = decrypt_url($input['id']);


        $data = [
            'status_akses' => $status_akses
        ];
        // save data
        try {
            $result = $this->RoomMemberModel->update(($room_member_id), $data);
            if (!$result) {
                return alert('Gagal switch akses member room: ' . implode(', ', $this->IndexModel->errors()));
            }
            service('activitylog')->insert(
                'Switch Member Room ' . ($result ? ' berhasil' : ' gagal'),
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

        $st = $status_akses ? 'ON' : 'OFF';

        return '<script>showToastAndLog("✔Akses member diperbarui menjadi ' . $st . '");</script>';
    }
    public function role_update(): string
    {
        $input = $this->request->getRawInput();
        // ============================================================

        $role   = $input['role'];
        $nama_user   = $input['nama_user'];
        $room_member_id = decrypt_url($input['id']);


        $data = [
            'role' => $role
        ];
        // save data
        try {
            $result = $this->RoomMemberModel->update(($room_member_id), $data);
            if (!$result) {
                return alert('Gagal perbarui role room: ' . implode(', ', $this->IndexModel->errors()));
            }
            service('activitylog')->insert(
                'Perbarui Role Member Room ' . ($result ? ' berhasil' : ' gagal'),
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

        return '<script>showToastAndLog("✔Role member #' . $nama_user . ' diperbarui");</script>';
    }

    public function add_member(): string
    {
        $input = $this->request->getPost();
        // $input = $this->request->getRawInput();



        // ============================================================

        $cari_anggota_x99   = $input['cari_anggota_x99'];
        if (!str_contains($cari_anggota_x99, '🆗')) {
            return swall($cari_anggota_x99 . ' tidak valid', 'Pilih kembali dan pastikan divalidasi dengan tanda 🆗', 'warning');
        }
        $user_id = decrypt_url($input['user_id']);
        $room_id = decrypt_url($input['room_id']);
        $role = $input['role'] ?? 'VIEWER';

        // validasi
        $data_member1 = $this->RoomMemberModel
            ->where('room_id', $room_id)
            ->where('user_id', $user_id)
            ->countAllResults();
        if ($data_member1) {
            return swall(str_replace('🆗', '', $cari_anggota_x99)  . ' sudah ada', 'Cek lagi ya, satu member nggak boleh ganda di room yang sama.', 'warning');
        }

        $data = [
            'room_id' => $room_id,
            'user_id' => $user_id,
            'role' => ($role),
            'joined_at' => date('Y-m-d H:i:s'),
            'created_at' => time(),
            'created_by' => session()->get('user_id'),
        ];
        // save data
        try {
            $result = $this->RoomMemberModel->insert($data);
            if (!$result) {
                throw new \Exception('Gagal menyimpan member room: ' . implode(', ', $this->IndexModel->errors()));
            }
            service('activitylog')->insert(
                'Tambah member Room ' . $cari_anggota_x99 . ($result ? ' berhasil' : ' gagal'),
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

        $pesanSukses = 'Mantap, ' . $cari_anggota_x99 . ' sekarang udah jadi member.';

        return  swall(
            $title ?? 'Sukses',
            $pesanSukses,
            'success',
            ['position' => 'top-end', 'showConfirmButton' => false, 'timer' => 1000, 'reload' => false]
        ) .
            "<script>
                openHtmxModal({ url: 'http://localhost:8080/room/member',
                                title: 'Member Room ' + 'Keuangan Pribadi' ,
                                static: true,
                                mode : '',
                                id : '" . encrypt_url($room_id) . "',
                                size: 'md' })
            </script>";
    }
}
