<?php

namespace App\Models\room;

use CodeIgniter\Model;

class RoomModel extends Model
{
    protected $table            = 'tbl_room';
    protected $primaryKey       = 'room_id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'room_id',
        'nama_room',
        'jenis_room',
        'owner_user_id',
        'status_room',
        'keterangan',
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

    private function base_room_query(int $userId)
    {
        return $this
            ->select([
                'tbl_room.*',
                'rm.role AS member_role',
                'rm.status_akses',
                'rm.joined_at',
                'u.nama as nama_user'
            ])
            ->join(
                'tbl_room_member rm',
                'rm.room_id = tbl_room.room_id AND rm.user_id = ' . $userId,
                'left'
            )
            ->join(
                'tbl_users u',
                'u.user_id = tbl_room.owner_user_id',
                'left'
            )
            ->groupStart()
            ->where('tbl_room.owner_user_id', $userId)
            ->orWhere('rm.user_id', $userId)
            ->groupEnd()
            ->groupBy('tbl_room.room_id');
    }

    public function room(int $userId): array
    {
        return $this->base_room_query($userId)
            ->orderBy("FIELD(COALESCE(rm.role, 'OWNER'), 'OWNER', 'EDITOR', 'VIEWER')", 'ASC', false)
            ->orderBy('tbl_room.nama_room', 'ASC')
            ->findAll();
    }

    public function room_deleted(int $userId): array
    {
        return $this->base_room_query($userId)
            ->onlyDeleted()
            ->orderBy('tbl_room.deleted_at', 'DESC')
            ->findAll();
    }

    public function set_session_room(array $room_terpilih)
    {
        session()->remove([
            'room_id',
            'nama_room',
            'member_role',
            'status_akses',
            'joined_at',
            'status_room'
        ]);
        if (empty($room_terpilih)) {
            return;
        }


        $room_terpilih_id = $room_terpilih['room_id'];
        session()->set('room_id', $room_terpilih_id);
        session()->set('nama_room',  $room_terpilih['nama_room'] . '-' . $room_terpilih['nama_user']);
        session()->set('member_role', $room_terpilih['member_role']);
        session()->set('status_akses', $room_terpilih['status_akses']);
        session()->set('joined_at', $room_terpilih['joined_at']);
        session()->set('status_room', $room_terpilih['status_room']);
    }
}
