<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OfficerGroup extends Model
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
        $this->kind = $data['kind'];
        $this->name = $data['name'];
        $this->open_yn = ($data['open_yn'] ?? 'Y') == 'N' ? 'N' : 'Y';
        $this->space_yn = ($data['space_yn'] ?? 'N') == 'Y' ? 'Y' : 'N';

        if (array_key_exists('sort', $data)) {
            $this->sort = $data['sort'];
        }
    }

    public function positions()
    {
        return $this->hasMany(OfficerPosition::class, 'group_sid')->orderBy('sort')->orderBy('sid');
    }

    public function members()
    {
        return $this->hasMany(OfficerMember::class, 'group_sid')->orderBy('sort')->orderBy('sid');
    }

    public function levelOf(?string $position): int
    {
        if ($position == '' || $position === null) {
            return 3;
        }

        $found = $this->positions->firstWhere('name', $position);

        return (int) ($found->level ?? 3);
    }
}
