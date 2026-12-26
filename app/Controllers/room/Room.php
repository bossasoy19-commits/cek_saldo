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

        // $data_room = session()->get('data_room');
        $data_room = $this->RoomModel->room($user_id);
        session()->set('data_room', $data_room);
        $data2 = [];
        $data['data_room'] = $data_room;
        $data['controller'] = $this->controller;
        $data['data2'] = $data2;
        $data['file_view'] = $this->controller . '/index';
        return view('layout_lte/section', $data);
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

            $deleted = $this->IndexModel->delete($id);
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
}
