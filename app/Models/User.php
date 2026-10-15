<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes;

    public $table = 'user_binfo';

    protected $primaryKey = 'sid';

    protected $guarded = [
        'sid',
    ];

    protected $hidden = [
        'password',
    ];

    protected $casts = [
        'birthday' => 'date',
        'password_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
        'out_at' => 'datetime',
    ];

    protected static function booted()
    {
        static::creating(function ($model) {
            $model->timestamps = false;
            if (empty($model->created_at)) {
                $model->created_at = date('Y-m-d H:i:s');
            }
        });

        static::deleting(function ($user) {
            $user->fees()->update(['del' => 'Y', 'deleted_at' => date('Y-m-d H:i:s')]);
        });
    }

    public function setByData($data)
    {
        $dataArr = is_array($data) ? $data : $data->all();

        if (array_key_exists('confirm', $dataArr) && !array_key_exists('confirm_yn', $dataArr)) {
            $dataArr['confirm_yn'] = $dataArr['confirm'];
        }

        if (empty($this->sid)) {
            $this->uid = $dataArr['uid'] ?? ($dataArr['id'] ?? null);
            if (!empty($dataArr['password'])) {
                $this->password = Hash::make($dataArr['password']);
                $this->password_at = now();
                $this->imsi_password = 'N';
            }
            $this->level = $dataArr['level'] ?? 'W';
            $this->confirm_yn = $dataArr['confirm_yn'] ?? 'N';
            $this->is_admin = $dataArr['is_admin'] ?? 'N';
        }

        if (checkUrl() == 'admin') {
            $this->applyAdminFields($dataArr);
        }

        $this->applyProfileFields($dataArr);
    }

    public function scopeSignedUp($query)
    {
        return $query;
    }

    public function scopeActiveMember($query)
    {
        return $query->whereNull('out_at');
    }

    public function fees()
    {
        return $this->hasMany(Fee::class, 'user_sid')->orderByDesc('year')->orderByDesc('sid');
    }

    public function lastFee()
    {
        return $this->hasOne(Fee::class, 'user_sid')->orderByDesc('year')->orderByDesc('sid')->limit('1');
    }

    public function isLifeMember()
    {
        return Fee::where(['user_sid' => $this->sid, 'level' => $this->level, 'category' => 'C', 'del' => 'N', 'payment_status' => 'Y'])->exists();
    }

    private function applyAdminFields(array $data): void
    {
        foreach (['level', 'gubun', 'confirm_yn', 'is_admin'] as $column) {
            if (array_key_exists($column, $data)) {
                $this->{$column} = $data[$column] == '' ? null : $data[$column];
            }
        }
    }

    private function applyProfileFields(array $data): void
    {
        foreach ($this->profileColumns() as $column) {
            if (!array_key_exists($column, $data)) {
                continue;
            }
            $this->{$column} = $data[$column] == '' ? null : $data[$column];
        }

        $this->applyRequestAliases($data);
        $this->normalizeIntegerColumns();
    }

    private function normalizeIntegerColumns(): void
    {
        $columns = ['license_year', 'special_year'];

        foreach (array_keys(getConfig('user')['education'] ?? []) as $code) {
            $columns[] = $code.'_year';
        }

        foreach ($columns as $column) {
            if ($this->{$column} == '' || $this->{$column} === null) {
                continue;
            }
            $digits = preg_replace('/\D/', '', (string) $this->{$column});
            $this->{$column} = $digits == '' ? null : $digits;
        }
    }

    private function applyRequestAliases(array $data): void
    {
        if (!array_key_exists('name_eng', $data)) {
            $eng = trim(($data['first_name'] ?? '') . ' ' . ($data['last_name'] ?? ''));
            if ($eng != '') {
                $this->name_eng = $eng;
            }
        }

        if (array_key_exists('birthday', $data) || array_key_exists('birth_date', $data)) {
            $this->birthday = self::normalizeDate($data['birthday'] ?? $data['birth_date']);
        }

        if (array_key_exists('smsReception', $data) && !array_key_exists('sms_yn', $data)) {
            $this->sms_yn = $data['smsReception'] == '' ? null : $data['smsReception'];
        }
        if (array_key_exists('emailReception', $data) && !array_key_exists('mail_yn', $data)) {
            $this->mail_yn = $data['emailReception'] == '' ? null : $data['emailReception'];
        }
        if (array_key_exists('company_kr', $data) && !array_key_exists('company_name', $data)) {
            $this->company_name = $data['company_kr'] == '' ? null : $data['company_kr'];
        }
        if (!empty($data['companyTel']) && is_array($data['companyTel'])) {
            $this->company_tel = implode('-', $data['companyTel']);
        }
        if (!empty($data['phone']) && is_array($data['phone'])) {
            $this->phone = implode('-', $data['phone']);
        }
    }

    private function profileColumns(): array
    {
        return array_merge([
            'gubun', 'email', 'name_kr', 'name_eng', 'license_number', 'license_year',
            'special_number', 'special_year', 'sex', 'phone', 'position', 'position_etc',
            'company', 'company_name', 'company_zipcode', 'company_address', 'company_tel',
            'company_fax', 'home_zipcode', 'home_address', 'home_tel', 'mail_pickup',
        ], $this->educationColumns(), [
            'origin_school', 'final_degree', 'major', 'experience', 'interest',
            'sms_yn', 'mail_yn', 'unique_yn', 'search_yn',
        ]);
    }

    private function educationColumns(): array
    {
        $columns = [];

        foreach (array_keys(getConfig('user')['education'] ?? []) as $code) {
            foreach (['university', 'depart', 'status', 'year'] as $field) {
                $columns[] = $code.'_'.$field;
            }
        }

        return $columns;
    }

    public static function normalizeDate($value): ?string
    {
        $value = trim((string) $value);
        if ($value == '') {
            return null;
        }
        if (preg_match('/^\d{8}$/', $value)) {
            return substr($value, 0, 4) . '-' . substr($value, 4, 2) . '-' . substr($value, 6, 2);
        }
        if (preg_match('/^\d{4}-\d{2}-\d{2}/', $value)) {
            return substr($value, 0, 10);
        }

        return null;
    }
}
