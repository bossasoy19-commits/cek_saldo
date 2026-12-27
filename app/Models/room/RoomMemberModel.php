<?php

namespace App\Models\room;

use CodeIgniter\Model;

class RoomMemberModel extends Model
{
    protected $table            = 'tbl_room_member';
    protected $primaryKey       = 'room_member_id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'room_member_id',
        'room_id',
        'user_id',
        'role',
        'status_akses',
        'joined_at',
        'created_by',
        'created_at',
        'created_by',
        'updated_at',
        'updated_by',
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

    public function getMembersByRoom(int $roomId, bool $onlyActiveAccess = false): array
    {
        $builder = $this->select([

            'tbl_room_member.room_member_id',
            'tbl_room_member.room_id',
            'tbl_room_member.user_id',
            'tbl_room.owner_user_id',
            'tbl_room_member.role',
            'tbl_room_member.status_akses',
            'tbl_room_member.joined_at',
            'tbl_users.nama',      // sesuaikan nama kolom di tbl_users
            'tbl_users.email',     // sesuaikan nama kolom di tbl_users
        ])
            ->join('tbl_room', 'tbl_room.room_id = tbl_room_member.room_id', 'inner')
            ->join('tbl_users', 'tbl_users.user_id = tbl_room_member.user_id', 'inner')
            ->where('tbl_room_member.room_id', $roomId)
            ->where('tbl_room.deleted_at IS NULL', null, false);

        if ($onlyActiveAccess) {
            $builder->where('tbl_room_member.status_akses', 1);
        }

        // OWNER tampil di atas, lalu urutan bergabung
        return $builder
            ->orderBy("FIELD(tbl_room_member.role, 'OWNER', 'EDITOR', 'VIEWER')", '', false)
            ->orderBy('tbl_room_member.joined_at', 'ASC')
            ->findAll();
    }
}
