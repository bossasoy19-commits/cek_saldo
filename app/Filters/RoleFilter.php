<?php

namespace App\Filters;

use App\Models\room\RoomMemberModel;
use App\Models\room\RoomModel;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RedirectResponse;

class RoleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $message = null;
        $room_id = strtoupper((string) (session()->get('room_id') ?? ''));
        $user_id = strtoupper((string) (session()->get('user_id') ?? ''));
        $roomModel = new RoomModel();
        $roomMemberModel = new RoomMemberModel();
        $room = $roomMemberModel
            ->select('tbl_room_member.*, tbl_room_member.role as member_role, r.nama_room, r.status_room, u.nama as nama_user')
            ->where('tbl_room_member.room_id', $room_id)
            ->where('tbl_room_member.user_id', $user_id)
            ->join('tbl_room r', 'r.room_id = tbl_room_member.room_id')
            ->join('tbl_users u', 'u.user_id = r.owner_user_id')
            ->first();
        if (!$room || !is_array($room)) {
            return  redirect()->back()->with('error', 'room tidak ditemukan');
        }
        // dd($room);
        session()->set('room', $room);
        $roomModel->set_session_room($room);
        $currentRole = strtoupper((string) ($room['role'] ?? ''));

        $allowedRoles = array_map(
            static fn ($r) => strtoupper(trim((string) $r)),
            is_array($arguments) ? $arguments : []
        ); //jadikan array


        // jika ada di araay $alloweRoles
        $isAjax = ($request instanceof IncomingRequest && $request->isAJAX())
            || strtolower($request->getHeaderLine('X-Requested-With')) === 'xmlhttprequest'
            || $request->getHeaderLine('HX-Request') === 'true';

        $cacheHeaders = 'no-store, no-cache, must-revalidate, max-age=0';
        if ($allowedRoles !== [] && !in_array($currentRole, $allowedRoles, true)) {


            if ($isAjax) {
                $html = view('layout_lte/partials/403', [
                    'title'      => 'Akses Ditolak',
                    'data2'      => [],
                    'controller' => 'RoleFilter',
                    'hx_post'    => 'post',
                ]);

                return service('response')
                    ->setStatusCode(403)
                    ->setHeader('Cache-Control', $cacheHeaders)
                    ->setHeader('Pragma', 'no-cache')
                    ->setHeader('Expires', '0')
                    ->setBody($html);
            }

            /** @var RedirectResponse $redirect */
            $redirect = redirect()->to(base_url('403'));

            return $redirect
                ->setStatusCode(302)
                ->setHeader('Cache-Control', $cacheHeaders)
                ->setHeader('Pragma', 'no-cache')
                ->setHeader('Expires', '0');
        }



        $status_room = $room['status_room'];

        // dd($status_room);
        if (!$status_room) {
            $message =  '⛔Room "' . $room['nama_room'] . ' - ' . $room['nama_user'] . '" tidak aktif  !';
        }

        if (!$room['status_akses']) {
            $message =  '❌Akses anda tidak aktif !';
        }

        if ($message) {
            if ($isAjax) {
                $html = view('layout_lte/partials/403', [
                    'title'      => 'Room tidak aktif',
                    'message' => $message,
                    'data2'      => [],
                    'controller' => 'RoleFilter',
                    'hx_post'    => 'post',
                ]);

                return service('response')
                    ->setStatusCode(403)
                    ->setHeader('Cache-Control', $cacheHeaders)
                    ->setHeader('Pragma', 'no-cache')
                    ->setHeader('Expires', '0')
                    ->setBody($html);
            }


            return  redirect()->back()->with('warning', $message);
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Kosongkan jika tidak dipakai
    }
}
