<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KcpLog extends Model
{
    protected $primaryKey = 'sid';

    protected $guarded = [
        'sid',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'response' => 'array',
    ];

    public function setByData($data)
    {
        $this->user_sid = empty($data['user_sid']) ? null : $data['user_sid'];
        $this->ordr_idxx = ($data['ordr_idxx'] ?? '') == '' ? null : $data['ordr_idxx'];
        $this->fee_sids = ($data['fee_sids'] ?? '') == '' ? null : $data['fee_sids'];
        $this->amount = ($data['amount'] ?? '') == '' ? null : (int) $data['amount'];
        $this->step = $data['step'];
        $this->res_cd = ($data['res_cd'] ?? '') == '' ? null : mb_substr((string) $data['res_cd'], 0, 20);
        $this->res_msg = ($data['res_msg'] ?? '') == '' ? null : mb_substr((string) $data['res_msg'], 0, 255);
        $this->tno = ($data['tno'] ?? '') == '' ? null : mb_substr((string) $data['tno'], 0, 100);
        $this->message = ($data['message'] ?? '') == '' ? null : $data['message'];
        $this->response = empty($data['response']) ? null : $data['response'];
    }
}
