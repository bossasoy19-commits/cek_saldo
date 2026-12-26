<?php

namespace App\Controllers\room;

use App\Controllers\BaseController;
use App\Controllers\BaseCrudController;

use App\Models\room\RoomModel;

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
    protected $TransactionDetailModel;
    protected $AuthModel;

    public function __construct()
    {
        // Set timezone ke Indonesia
        date_default_timezone_set('Asia/Jakarta');
        // Load model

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
}
