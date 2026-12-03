<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\HasApiTokens;
use Carbon\Carbon;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes;

    protected $primaryKey = 'sid';

    protected $guarded = [
        'sid',
    ];

    protected $hidden = [
        'password',
    ];

    protected $casts = [
        'password_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
        'del_request_at' => 'datetime',
        'login_at' => 'datetime',


    ];

    protected static function booted()
    {
        parent::boot();

        static::creating(function ($model) {
            $model->timestamps = false; // updated_at 자동 생성 비활성화
            $model->created_at = date('Y-m-d H:i:s'); // created_at 강제 생성
        });

//        static::created(function ($user) {
//
//        });

        static::deleting(function ($user) {
            $user->del = 'Y';
            $user->deleted_at = date('Y-m-d H:i:s');
            $user->lockUpdatedAt();
            $user->update();

            $user->fees()->update(['del' => 'Y', 'deleted_at'=>date('Y-m-d H:i:s')]); // 회비 삭제 대신 상태 업데이트

            $user->timestamps = true; // timestamps 다시 활성
        });
    }

    public function setByData($data)
    {
        $companyTel = null;

        if (request()->route() && request()->route()->getName() != 'dbTransfer') {

            if(!empty($data->companyTel)){
                $companyTel = implode("-", $data['companyTel']) ?? null;
            }

            if(empty($this->sid)) {
                $this->uid = $data['uid'] ?? $data['id'] ?? null;
                $this->password = Hash::make($data->password);
                $this->password_at = now();
            }

        }else{
///////////////////////DB이관////////////////////////////////////
//            $this->sid = $data['sid'];
////////////////////////DB이관///////////////////////////////////
        }

        $dataArr = is_array($data) ? $data : $data->all();
        $fields = [
            'level', 'name_kr', 'first_name', 'last_name', 'name_han', 'is_national', 'birth_date',
            'phone', 'smsReception', 'email', 'emailReception', 'home_zipcode', 'home_address',
            'home_address2', 'license_number', 'major', 'major_etc', 'special_number', 'bun_number',
            'join_date', 'graduate_date', 'school', 'position', 'company_kr', 'company_en',
            'company_zipcode', 'company_address', 'company_address2', 'memo',
        ];

        foreach ($fields as $field) {
            if (array_key_exists($field, $dataArr)) {
                $this->{$field} = $dataArr[$field] ?? null;
            }
        }

        if (array_key_exists('companyTel', $dataArr)) {
            $this->companyTel = $companyTel ?? ($dataArr['companyTel'] ?? null);
        }
    }

    // 관리자 수정은 updated_at을 그대로 다시 써서 DB ON UPDATE가 최종수정일을 바꾸지 않게 한다.
    public function lockUpdatedAt(): void
    {
        $locked = $this->updated_at;
        $this->timestamps = false;
        $this->syncOriginalAttribute('updated_at', false);
        $this->updated_at = $locked;
    }


    public function fees()
    {
        return $this->hasMany(Fee::class, 'user_sid')->orderByDesc('year')->orderByDesc('sid');
    }
    public function lastFee()
    {
        return $this->hasOne(Fee::class, 'user_sid')->orderByDesc('year')->orderByDesc('sid')->limit('1');
    }
    public function isLifeMember() // 종신회원
    {
        return Fee::where(['user_sid'=>$this->sid, 'level'=>$this->level, 'category'=>'C', 'del'=>'N', 'payment_status'=>'Y'])->exists();
    }

//    public function addCustomData()
//    {
//        $user = $this;
//        $user->getLevel = $this->getLevel();
//        $user->isAge50OrOlder = false;
//        if($this->gubun == 'N'){
//            $user->isAge55OrOlder = self::isAge55OrOlder($this->birth);
//        }
//
//        return $user;
//    }
}
