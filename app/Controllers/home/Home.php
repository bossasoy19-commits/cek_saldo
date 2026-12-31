<?php

namespace App\Controllers\home;

use App\Controllers\BaseController;
use App\Controllers\BaseCrudController;
use App\Models\coa\AccountModel;
use App\Models\room\RoomModel;

class Home extends BaseCrudController
{
    protected string $title = 'Dashboard';
    protected string $controller = 'Home';
    protected string $folder_ = 'home';
    protected $HomeModel;
    protected $IndexModel;
    protected $UserModel;
    protected $AccountModel;
    protected $RoomModel;

    public function __construct()
    {
        // Set timezone ke Indonesia
        date_default_timezone_set('Asia/Jakarta');
        // Load model
        $this->AccountModel = new AccountModel();
        $this->RoomModel = new RoomModel();
        $this->breadcrumb = [
            ['href' => $this->controller, 'title' => $this->title]
        ];
    }
    public function index(): string
    {
        $user_id = session()->get('user_id');
        // cari account rekening
        // $room = $this->RoomModel->where('owner_user_id', $user_id)->first();
        $room = session()->get('room');
        $data['title'] = $this->title;
        $dompet = [];
        $hanyaDompet = [];
        if ($room) {
            $room_id = $room['room_id'];
            $this->RoomModel->set_session_room($room);
            $dompet = $this->AccountModel->getWalletBalances($room_id);
            $dompet_pending = $this->AccountModel->getWalletBalances($room_id, 'PENDING');

            // Saring hanya ambil akun yang is_wallet == 1
            $hanyaDompet = array_filter($dompet, function ($item) {
                return isset($item['is_wallet']) && $item['is_wallet'] == 1;
            });

            // Hitung total saldo murni dari dompet saja
            $total_saldo = array_sum(array_column($hanyaDompet, 'saldo'));
            $total_dompet_pending = array_sum(array_column($dompet_pending, 'saldo'));
        }

        $data['dompet_pending'] = $dompet_pending ?? [];
        $data['total_saldo'] = $total_saldo ?? null;
        $data['total_dompet_pending'] = $total_dompet_pending ?? [];

        $data['user'] = session()->get('user') ?? [];
        $data['room'] = $room;
        $data['dompet'] = $dompet;
        $data['hanyaDompet'] = $hanyaDompet;
        // dd($data['dompet']);
        $data2 = [];
        $data['data2'] = $data2;
        $data['file_view'] = $this->controller . '/index';
        return view('layout_lte/section', $data);
    }

    // public function switch_room($room_id_en, $back = true)
    // {
    //     $user_id = (int) session()->get('user_id');
    //     // session()->remove([
    //     //     'room_id',
    //     //     'member_role',
    //     //     'status_akses',
    //     //     'joined_at',
    //     // ]);

    //     // Validasi user berhak atas room ini (owner atau member aktif)
    //     $data_room = session()->get('data_room');

    //     if ($data_room) {

    //         $targetRoomId = decrypt_url($room_id_en);
    //         $index = array_search($targetRoomId, array_column($data_room, 'room_id'), false);
    //         $room = $index !== false ? $data_room[$index] : null;
    //     }

    //     if (!$room) {
    //         return redirect()->back()
    //             ->with('error', format_huruf('Room yang kamu pilih tidak ditemukan, kamu di alihkan ke room ' . session()->get('nama_room')));
    //     }
    //     session()->set('room', $room);
    //     $this->RoomModel->set_session_room($room);
    //     // Kirim pesan sukses
    //     if (!$back) {
    //         return  redirect()->to('');
    //     }
    //     return redirect()->back()
    //         ->with('success', format_huruf('Room telah diganti ke ' . session()->get('nama_room')));
    // }

    public function switch_room($room_id_en, $back = true)
    {
        $user_id = (int) session()->get('user_id');
        if ($user_id <= 0) {
            return redirect()->to(site_url('login'));
        }

        $targetRoomId = decrypt_url($room_id_en);
        if (!is_numeric($targetRoomId) || (int) $targetRoomId <= 0) {
            return redirect()->to(site_url('home'))
                ->with('error', format_huruf('Link room tidak valid.'));
        }
        $targetRoomId = (int) $targetRoomId;

        // $data_room = session()->get('data_room');
        $data_room = $this->RoomModel->room($user_id);

        $room      = null;

        if (is_array($data_room) && $data_room !== []) {
            foreach ($data_room as $item) {
                if ((int) ($item['room_id'] ?? 0) === $targetRoomId) {
                    $room = $item;
                    break;
                }
            }
        }

        if (!$room) {
            $fallbackName = (string) (session()->get('nama_room') ?? 'utama');
            return redirect()->to(site_url('home'))
                ->with('error', format_huruf('Room yang kamu pilih tidak ditemukan, kamu dialihkan ke room ' . $fallbackName));
        }

        // Bersihkan key lama dulu sebelum set ulang agar tidak ada sisa role/room lama
        session()->remove(['room', 'room_id', 'member_role', 'status_akses', 'joined_at']);
        session()->set('room', $room);
        session()->set('data_room', $data_room);
        $this->RoomModel->set_session_room($room);

        $referer = (string) ($this->request->getHeaderLine('Referer') ?? '');
        $isFrom403 = str_contains($referer, '/403');

        $targetRedirect = (!$back || $isFrom403 || $referer === '')
            ? site_url('home')
            : $referer;

        $newRoomName = (string) (session()->get('nama_room') ?? ($room['nama_room'] ?? ''));

        return redirect()->to($targetRedirect)
            ->with('success', format_huruf('Room telah diganti ke ' . $newRoomName));
    }
}
