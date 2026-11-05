<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MailAddressDetail extends Model
{
    use HasFactory;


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
        $ma_sid = $data->ma_sid;

        if (empty($this->sid)) {
            $this->ma_sid = $ma_sid;
        }

        $this->name = trim((string) ($data->name ?? ''));
        $this->email = trim((string) ($data->email ?? ''));
        $this->mobile = trim((string) ($data->mobile ?? ''));
    }

    public function address()
    {
        return $this->belongsTo(MailAddress::class, 'ma_sid');
    }

    public static function existsEmail($maSid, $email, $exceptSid = 0)
    {
        $email = mb_strtolower(trim((string) $email));
        if ($email == '') {
            return false;
        }

        $query = static::where('ma_sid', $maSid)
            ->whereRaw('LOWER(TRIM(email)) = ?', [$email]);

        if (!empty($exceptSid)) {
            $query->where('sid', '!=', $exceptSid);
        }

        return $query->exists();
    }
}
