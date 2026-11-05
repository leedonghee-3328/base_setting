<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Poll extends Model
{
    protected $table = 'poll_tbl';

    protected $primaryKey = 'sid';

    public $timestamps = false;

    protected $guarded = [
        'sid',
    ];

    public function signedAt(): string
    {
        if (empty($this->signdate)) {
            return '';
        }

        return date('Y-m-d H:i:s', (int) $this->signdate);
    }
}
