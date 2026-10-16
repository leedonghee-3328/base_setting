<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserOut extends Model
{
    public $table = 'user_out';

    protected $primaryKey = 'sid';

    protected $guarded = [
        'sid',
    ];

    protected $casts = [
        'requested_at' => 'datetime',
        'completed_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public static function requestFrom(User $user): void
    {
        $exists = self::where('user_sid', $user->sid)->whereNull('completed_at')->exists();
        if ($exists) {
            return;
        }

        $row = self::fillFrom($user);
        $row->requested_at = $user->out_at ?? now();
        $row->by_admin = 'N';
        $row->save();
    }

    public static function completeFrom(User $user, bool $immediateAdmin): self
    {
        $row = self::where('user_sid', $user->sid)->whereNull('completed_at')->first();
        if (empty($row)) {
            $row = self::fillFrom($user);
            $row->requested_at = $immediateAdmin ? now() : ($user->out_at ?? now());
            $row->by_admin = $immediateAdmin ? 'Y' : 'N';
        }

        $row->completed_at = now();
        $row->save();

        return $row;
    }

    public function qualificationLabel(): string
    {
        $code = (string) ($this->gubun ?? '');
        $parent = substr($code, 0, 1);
        $child = substr($code, 1);
        $text = getConfig('user')['gubun'][$parent][$child] ?? '';
        $names = ['A' => '정회원', 'B' => '준회원'];
        $name = $names[$parent] ?? '';

        if ($name == '' || $text == '') {
            return $name.$text;
        }

        return $name.' ('.$text.')';
    }

    private static function fillFrom(User $user): self
    {
        $row = new self();
        $row->user_sid = $user->sid;
        $row->uid = $user->uid;
        $row->name_kr = $user->name_kr;
        $row->name_eng = $user->name_eng;
        $row->gubun = $user->gubun;
        $row->company_name = $user->company_name;
        $row->email = $user->email;

        return $row;
    }
}
