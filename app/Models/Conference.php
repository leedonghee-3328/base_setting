<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Conference extends Model
{
    protected $primaryKey = 'sid';

    protected $guarded = [
        'sid',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'event_start' => 'datetime',
        'event_end' => 'datetime',
        'reg_start' => 'datetime',
        'reg_end' => 'datetime',
        'reg_grace_start' => 'datetime',
        'reg_grace_end' => 'datetime',
        'abs_start' => 'datetime',
        'abs_end' => 'datetime',
        'abs_grace_start' => 'datetime',
        'abs_grace_end' => 'datetime',
    ];

    public function setByData($data)
    {
        $this->code = $data['code'];
        $this->name = $data['name'];
        $this->event_start = $data['event_start'] ?? null;
        $this->event_end = $data['event_end'] ?? null;
        $this->place = $data['place'] ?? null;
        $this->reg_start = $data['reg_start'] ?? null;
        $this->reg_end = $data['reg_end'] ?? null;
        $this->reg_grace_yn = ($data['reg_grace_yn'] ?? 'N') == 'Y' ? 'Y' : 'N';
        $this->reg_grace_start = $this->reg_grace_yn == 'Y' ? ($data['reg_grace_start'] ?? null) : null;
        $this->reg_grace_end = $this->reg_grace_yn == 'Y' ? ($data['reg_grace_end'] ?? null) : null;
        $this->abs_yn = ($data['abs_yn'] ?? 'N') == 'Y' ? 'Y' : 'N';
        $this->abs_start = $this->abs_yn == 'Y' ? ($data['abs_start'] ?? null) : null;
        $this->abs_end = $this->abs_yn == 'Y' ? ($data['abs_end'] ?? null) : null;
        $this->abs_grace_yn = $this->abs_yn == 'Y' && ($data['abs_grace_yn'] ?? 'N') == 'Y' ? 'Y' : 'N';
        $this->abs_grace_start = $this->abs_grace_yn == 'Y' ? ($data['abs_grace_start'] ?? null) : null;
        $this->abs_grace_end = $this->abs_grace_yn == 'Y' ? ($data['abs_grace_end'] ?? null) : null;
        $this->admin_only = ($data['admin_only'] ?? 'N') == 'Y' ? 'Y' : 'N';
    }

    public function entries()
    {
        return $this->hasMany(ConferenceEntry::class, 'conference_sid', 'sid');
    }

    public function nextReceipt(string $kind): string
    {
        $max = $this->entries()->where('kind', $kind)->lockForUpdate()->max('receipt_no');
        $seq = 1;

        if (!empty($max) && preg_match('/_(\d+)$/', $max, $match)) {
            $seq = ((int) $match[1]) + 1;
        }

        return $this->code . '_' . str_pad((string) $seq, 3, '0', STR_PAD_LEFT);
    }
}
