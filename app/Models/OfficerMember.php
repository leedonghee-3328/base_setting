<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OfficerMember extends Model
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
        $this->user_sid = $data['user_sid'] ?? null;
        $this->uid = $data['uid'] ?? null;
        $this->license_number = $data['license_number'] ?? null;
        $this->name_kr = $data['name_kr'] ?? null;
        $this->position = $data['position'] ?? null;
        $this->company = $data['company'] ?? null;

        if (array_key_exists('sort', $data)) {
            $this->sort = $data['sort'];
        }
    }

    public static function hasCommitteeSpace(int $userSid): bool
    {
        if (!$userSid) {
            return false;
        }

        return self::where('user_sid', $userSid)
            ->whereHas('group', function ($query) {
                $query->where('kind', config('site.officer.case.committee'))
                    ->where('space_yn', 'Y');
            })
            ->exists();
    }

    public function group()
    {
        return $this->belongsTo(OfficerGroup::class, 'group_sid', 'sid');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_sid', 'sid')->withTrashed();
    }
}
