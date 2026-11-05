<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OfficerPosition extends Model
{
    protected $primaryKey = 'sid';

    protected $guarded = [
        'sid',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function setByData($data)
    {
        $this->group_sid = $data['group_sid'];
        $this->name = $data['name'];
        $this->level = $data['level'];

        if (array_key_exists('sort', $data)) {
            $this->sort = $data['sort'];
        }
    }

    public function group()
    {
        return $this->belongsTo(OfficerGroup::class, 'group_sid', 'sid');
    }
}
