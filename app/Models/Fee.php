<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Fee extends Model
{
    use HasFactory, SoftDeletes;

    protected $primaryKey = 'sid';

    protected $guarded = [
        'sid',
    ];

    protected $hidden = [

    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
        'payment_date' => 'datetime',
        'deposit_date' => 'datetime',
        'printed_at' => 'datetime',


    ];

//    protected static function booted()
//    {
//        parent::boot();
//    }

    private function feeConfig()
    {
        return config('site.fee');
    }

    private function getEndDate()
    {
        // 입회비, 종신회비의 경우 유지 만료일 필요없음
        if ($this->category == 'A' || $this->category == 'C') {
            return null;
        }

        return $this->makeEDATE();
    }

    private function getDeadline()
    {
        // 셋팅되는 회원자격 만료일이 납부 마감일이지만 없을경우 회원자격 유지일 시작일로 부터 1년 뒤가 납부 마감일
        return $this->eDate ?? $this->makeEDATE();
    }

    public function makeEDATE()
    {
        $settingDate = Carbon::createFromFormat('Y-m-d', $this->sDate);
        return $settingDate->addYear(1)->subDays(1)->format('Y-m-d');
    }

    public function makeSDATE()
    {
        // 현재 날짜를 기반으로, 당해 년도의 1월 1일 반환
        return Carbon::now()->startOfYear()->format('Y-m-d');
    }

    public function setByData($data)
    {
//        if (request()->route()->getName() != 'dbTransfer' /* 데이터 이전 작업아닐때 */) {
//
//        }else{
//            $this->user_sid = $data['user_sid'];
//        }

        if (empty($this->sid)) {
            $this->user_sid = $data['user_sid'];
            $this->level = $this->levelAtCreate($data);
        }

        $this->sDate = empty($data['sDate']) ? $this->makeSDATE() : $data['sDate'];
        $this->eDate = empty($data['eDate']) ? $this->getEndDate() : $data['eDate'];
        $this->deadline = empty($data['deadline']) ? $this->getDeadline() : $data['deadline'];

        $this->year = $data['year'];

        $this->category = $data['category'];
        $this->price = $data['price'] ?? 0;
        $this->payment_method = $data['payment_method'] ?? null;
        $this->payment_status = $data['payment_status'] ?? 'N';
        $this->payment_date = $this->blankDate($data['payment_date'] ?? null);
        $this->depositor = $data['depositor'] ?? null;
        $this->deposit_date = $this->blankDate($data['deposit_date'] ?? null);
        $this->memo = $data['memo'] ?? null;
    }

    private function blankDate($value)
    {
        if ($value === null || trim((string) $value) == '') {
            return null;
        }

        return $value;
    }

    private function levelAtCreate($data): ?string
    {
        if (!empty($data['level'])) {
            return $data['level'];
        }
        if (empty($data['user_sid'])) {
            return null;
        }

        return User::find($data['user_sid'])->level ?? null;
    }

    public function recordPrint(): void
    {
        $dates = $this->printDateList();
        $dates[] = now()->format('Y-m-d');
        $this->printed_dates = implode(',', $dates);
        $this->print_count = ((int) $this->print_count) + 1;
        $this->printed_at = now();
        $this->save();
    }

    public function printHistoryText(): string
    {
        $count = (int) $this->print_count;
        $labels = [];
        foreach ($this->printDateList() as $date) {
            $labels[] = Carbon::parse($date)->format('y.m.d');
        }
        if ($labels == []) {
            return number_format($count);
        }

        return number_format($count).'회<br>('.implode('/<wbr>', $labels).')';
    }

    private function printDateList(): array
    {
        $dates = array_values(array_filter(array_map('trim', explode(',', (string) $this->printed_dates))));
        if ($dates == [] && isValidTimestamp($this->printed_at)) {
            $dates[] = $this->printed_at->format('Y-m-d');
        }

        return $dates;
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_sid')->withTrashed();
    }

    public function getKind()
    {
        return $this->feeConfig()['kind'][$this->kind];
    }

//    public function getPrice()
//    {
//        return $this->feeConfig()['price'][$this->kind];
//    }

    public function getPaymentMethod()
    {
        return $this->feeConfig()['payment_method'][$this->payment_method] ?? '';
    }

    public function getPaymentStatus()
    {
        return $this->feeConfig()['payment_status'][$this->payment_status] ?? '';
    }

    public function getFeeMaintenance() // 회비 자격 유지기간
    {
        $period = '';

        if (!empty($this->sDate)) {
            $period .= $this->sDate . ' ~ ';
        }

        if (!empty($this->eDate)) {
            $period .= $this->eDate;
        }

        return $period;
    }

    public function isDeadline()
    {
        $dateToCheck = $this->deadline;

        // 현재 날짜 가져오기
        $now = Carbon::now();

        // 주어진 날짜를 Carbon 객체로 변환
        $date = Carbon::parse($dateToCheck);

        // 날짜 비교 (같거나 작은지 확인) false => 납부가능, true => 납부 불가
        return !$date->lessThanOrEqualTo($now);
    }
}
