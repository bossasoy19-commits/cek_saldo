<?php

namespace App\Controllers;

class Webhook extends BaseController
{
    public function fonnteStatus()
    {
        $data = $this->request->getJSON(true);

        if (!$data) {
            return $this->response->setStatusCode(400)
                ->setJSON(['status' => false]);
        }

        $db = db_connect();

        $id      = $data['id'] ?? null;
        $stateid = $data['stateid'] ?? null;
        $status  = $data['status'] ?? null;
        $state   = $data['state'] ?? null;

        // Update status dan state
        if ($id && $stateid) {

            $db->table('tbl_wa_report')
                ->where('id', $id)
                ->update([
                    'status'  => $status,
                    'state'   => $state,
                    'stateid' => $stateid,
                    'updated_at' => date('Y-m-d H:i:s')
                ]);
        } elseif ($id) {

            $db->table('tbl_wa_report')
                ->where('id', $id)
                ->update([
                    'status' => $status,
                    'updated_at' => date('Y-m-d H:i:s')
                ]);
        } elseif ($stateid) {

            $db->table('tbl_wa_report')
                ->where('stateid', $stateid)
                ->update([
                    'state' => $state,
                    'updated_at' => date('Y-m-d H:i:s')
                ]);
        }

        return $this->response->setJSON([
            'status' => true
        ]);
    }
    public function XfonnteStatus()
    {
        $data = $this->request->getJSON(true)
            ?? $this->request->getPost();

        if (!$data) {
            return $this->response->setJSON([
                'message' => 'Webhook endpoint aktif'
            ]);
        }

        log_message('info', 'FONNTE: ' . json_encode($data));

        return $this->response->setJSON([
            'status' => true
        ]);
    }
}
