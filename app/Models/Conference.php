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
        'registration_fields' => 'array',
    ];

	public function setByData($data)
	{
		$dataArr = is_array($data) ? $data : $data->all();

		$this->code = $dataArr['code'];
		$this->name = $dataArr['name'];
		$this->event_start = $dataArr['event_start'] ?? null;
		$this->event_end = $dataArr['event_end'] ?? null;
		$this->place = $dataArr['place'] ?? null;
		$this->reg_start = $dataArr['reg_start'] ?? null;
		$this->reg_end = $dataArr['reg_end'] ?? null;
		$this->reg_grace_yn = ($dataArr['reg_grace_yn'] ?? 'N') == 'Y' ? 'Y' : 'N';
		$this->reg_grace_start = $this->reg_grace_yn == 'Y' ? ($dataArr['reg_grace_start'] ?? null) : null;
		$this->reg_grace_end = $this->reg_grace_yn == 'Y' ? ($dataArr['reg_grace_end'] ?? null) : null;
		$this->abs_yn = ($dataArr['abs_yn'] ?? 'N') == 'Y' ? 'Y' : 'N';
		$this->abs_start = $this->abs_yn == 'Y' ? ($dataArr['abs_start'] ?? null) : null;
		$this->abs_end = $this->abs_yn == 'Y' ? ($dataArr['abs_end'] ?? null) : null;
		$this->abs_grace_yn = $this->abs_yn == 'Y' && ($dataArr['abs_grace_yn'] ?? 'N') == 'Y' ? 'Y' : 'N';
		$this->abs_grace_start = $this->abs_grace_yn == 'Y' ? ($dataArr['abs_grace_start'] ?? null) : null;
		$this->abs_grace_end = $this->abs_grace_yn == 'Y' ? ($dataArr['abs_grace_end'] ?? null) : null;
		$this->admin_only = ($dataArr['admin_only'] ?? 'N') == 'Y' ? 'Y' : 'N';
		if (array_key_exists('registration_fields', $dataArr)) {
			$this->registration_fields = $this->fieldFlags($dataArr['registration_fields']);
		}
	}

	// 저장된 항목이 없으면 config 기본값을 쓴다.
	public function registrationFields(): array
	{
		$defaults = getConfig('conference')['registration_fields'];
		$saved = is_array($this->registration_fields) ? $this->registration_fields : [];
		$fields = [];

		foreach ($defaults as $key => $on) {
			$fields[$key] = array_key_exists($key, $saved) ? !empty($saved[$key]) : !empty($on);
		}

		return $fields;
	}

	private function fieldFlags($posted): array
	{
		$posted = is_array($posted) ? $posted : [];
		$flags = [];

		foreach (array_keys(getConfig('conference')['registration_fields']) as $key) {
			$value = $posted[$key] ?? null;
			$flags[$key] = $value == 'Y' || $value === true || $value === 1 || $value === '1';
		}
		if (isset($posted['payment_methods']) && is_array($posted['payment_methods'])) {
			$methods = [];
			$any = false;
			foreach (array_keys(getConfig('conference')['payment_method']) as $key) {
				$value = $posted['payment_methods'][$key] ?? null;
				$on = $value == 'Y' || $value === true || $value === 1 || $value === '1';
				$methods[$key] = $on;
				if ($on) {
					$any = true;
				}
			}
			$flags['payment_methods'] = $methods;
			$flags['payment'] = $any;
		}

		return $flags;
	}

	// 사용자 화면에 보여줄 결제수단. 저장 전이면 무료를 뺀 기본 수단이다.
	public function userPaymentMethods(): array
	{
		$config = getConfig('conference')['payment_method'];
		$saved = is_array($this->registration_fields) ? $this->registration_fields : [];
		$picked = $saved['payment_methods'] ?? null;
		$methods = [];

		foreach (array_keys($config) as $key) {
			if (is_array($picked)) {
				if (!empty($picked[$key])) {
					$methods[] = $key;
				}
				continue;
			}
			if ($key != self::code('free') && !empty($this->registrationFields()['payment'])) {
				$methods[] = $key;
			}
		}

		return $methods;
	}

	public function registrations()
	{
		return $this->hasMany(ConferenceRegistration::class, 'conference_sid', 'sid');
	}

	public function abstracts()
	{
		return $this->hasMany(ConferenceAbstract::class, 'conference_sid', 'sid');
	}

	public function deadlineText($at, string $style = 'paren'): string
	{
		if (empty($at)) {
			return '';
		}

		$at = $at instanceof \Carbon\Carbon ? $at : \Carbon\Carbon::parse($at);
		$week = ['일', '월', '화', '수', '목', '금', '토'];
		$day = $week[(int) $at->format('w')];
		$date = $at->format('Y') . '년 ' . $at->format('m') . '월 ' . $at->format('d') . '일';

		return $style == 'full' ? $date . ' ' . $day . '요일' : $date . ' (' . $day . ')';
	}

	public function feeYear(): int
	{
		if (empty($this->event_start)) {
			return (int) date('Y');
		}

		return (int) $this->event_start->format('Y');
	}

	public function deadlineParts($at): array
	{
		if (empty($at)) {
			return ['year' => '', 'month' => '', 'day' => '', 'week' => ''];
		}

		$at = $at instanceof \Carbon\Carbon ? $at : \Carbon\Carbon::parse($at);
		$week = ['일', '월', '화', '수', '목', '금', '토'];

		return [
			'year' => $at->format('Y'),
			'month' => $at->format('m'),
			'day' => $at->format('d'),
			'week' => $week[(int) $at->format('w')],
		];
	}

	public function inRange($start, $end): bool
	{
		if (empty($start) || empty($end)) {
			return false;
		}

		$now = now();

		return $now->gte($start) && $now->lte($end);
	}

	public function abstractPhase(): string
	{
		if ($this->abs_yn != 'Y') {
			return 'off';
		}
		if ($this->inRange($this->abs_start, $this->abs_end)) {
			return 'open';
		}
		if ($this->abs_grace_yn == 'Y' && $this->inRange($this->abs_grace_start, $this->abs_grace_end)) {
			return 'grace';
		}

		return 'closed';
	}

	public function registrationOpen(): bool
	{
		if ($this->inRange($this->reg_start, $this->reg_end)) {
			return true;
		}

		return $this->reg_grace_yn == 'Y' && $this->inRange($this->reg_grace_start, $this->reg_grace_end);
	}

	public function adminOnly(): bool
	{
		return $this->admin_only == 'Y';
	}

	public function dayOffset($at): ?int
	{
		if (empty($at)) {
			return null;
		}

		$target = $at->copy()->startOfDay()->timestamp;
		$today = now()->startOfDay()->timestamp;

		return (int) round(($target - $today) / 86400);
	}

	public function ddayLabel($at): string
	{
		$days = $this->dayOffset($at);
		if ($days === null) {
			return '';
		}
		if ($days > 0) {
			return 'D-' . $days;
		}
		if ($days == 0) {
			return 'D-Day';
		}

		return 'D+' . abs($days);
	}

	public function untilText($at): string
	{
		if (empty($at)) {
			return '';
		}

		$week = ['일', '월', '화', '수', '목', '금', '토'];

		return $at->format('Y') . '년 ' . $at->format('n') . '월 ' . $at->format('j') . '일(' . $week[(int) $at->format('w')] . ')까지';
	}

	public function scopePublicList($query)
	{
		return $query->where('admin_only', '!=', 'Y');
	}

	public function scopePast($query)
	{
		return $query->whereNotNull('event_end')->where('event_end', '<', now());
	}

	public function scopeCurrent($query)
	{
		return $query->where(function ($q) {
			$q->whereNull('event_end')->orWhere('event_end', '>=', now());
		});
	}

	public static function code(string $key): string
	{
		return (string) (getConfig('conference')['code'][$key] ?? '');
	}

	public function nextReceipt(string $kind): string
	{
		$abstract = (string) (getConfig('conference')['kind']['abs'] ?? '');
		$relation = $kind != '' && $kind == $abstract ? 'abstracts' : 'registrations';
		$rows = $this->{$relation}()->lockForUpdate()->pluck('receipt_no');
		$seq = 0;

		foreach ($rows as $no) {
			if (!empty($no) && preg_match('/_(\d+)$/', (string) $no, $match)) {
				$seq = max($seq, (int) $match[1]);
			}
		}

		return $this->code . '_' . str_pad((string) ($seq + 1), 3, '0', STR_PAD_LEFT);
	}
}
