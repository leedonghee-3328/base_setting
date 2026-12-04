<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConferenceRegistration extends Model
{
	protected $primaryKey = 'sid';

	protected $guarded = [
		'sid',
	];

	protected $casts = [
		'created_at' => 'datetime',
		'updated_at' => 'datetime',
		'paid_at' => 'datetime',
		'deposit_due' => 'date',
	];

	public function conference()
	{
		return $this->belongsTo(Conference::class, 'conference_sid', 'sid');
	}

	public function user()
	{
		return $this->belongsTo(User::class, 'user_sid', 'sid')->withTrashed();
	}

	public static function paidForUser($userSid)
	{
		return self::with('conference')
			->where('user_sid', $userSid)
			->where('certified_yn', 'Y')
			->where('submit_status', Conference::code('submitted'))
			->whereIn('payment_status', getConfig('conference')['paid_status'])
			->whereHas('conference')
			->get()
			->sortByDesc(function ($row) {
				return optional($row->conference->event_start)->timestamp ?? 0;
			})
			->values();
	}

	public function setByData($data)
	{
		$dataArr = is_array($data) ? $data : $data->all();

		if (empty($this->sid) && array_key_exists('conference_sid', $dataArr)) {
			$this->conference_sid = $dataArr['conference_sid'];
		}
		if (array_key_exists('submit_status', $dataArr)) {
			$this->submit_status = $dataArr['submit_status'];
		} elseif (empty($this->sid) && empty($this->submit_status)) {
			$this->submit_status = Conference::code('draft');
		}

		foreach ([
			'member_type', 'category', 'user_sid', 'uid', 'name_kr',
			'company', 'email', 'phone', 'lunch',
			'payment_status', 'paid_at', 'receipt_no', 'tid', 'memo',
		] as $column) {
			if (array_key_exists($column, $dataArr)) {
				$this->{$column} = $dataArr[$column];
			}
		}
		if (array_key_exists('certified_yn', $dataArr)) {
			$this->certified_yn = $dataArr['certified_yn'] == 'Y' ? 'Y' : 'N';
		}
		if (array_key_exists('fee_paid_yn', $dataArr)) {
			$fee = $dataArr['fee_paid_yn'];
			$this->fee_paid_yn = $fee == 'Y' ? 'Y' : ($fee == 'N' ? 'N' : null);
		}
		$this->fillLicense($dataArr);
		if (array_key_exists('category', $dataArr) || array_key_exists('fee_paid_yn', $dataArr)) {
			$this->amount = self::registrationPrice((string) $this->category, (string) $this->fee_paid_yn);
		}
		if (array_key_exists('amount', $dataArr)) {
			$this->amount = (int) $dataArr['amount'];
		}
		if (array_key_exists('payment_method', $dataArr)) {
			$this->payment_method = $dataArr['payment_method'] ?: null;
		}
		if (array_key_exists('depositor', $dataArr)) {
			$this->depositor = $dataArr['depositor'] ?: null;
		}
		if (array_key_exists('deposit_due', $dataArr)) {
			$this->deposit_due = $dataArr['deposit_due'] ?: null;
		}
	}

	public function scopeMatchingPhone($query, string $phone)
	{
		$digits = preg_replace('/[^0-9]/', '', $phone);

		return $query->whereRaw("REPLACE(REPLACE(COALESCE(`phone`, ''), '-', ''), ' ', '') = ?", [$digits]);
	}

	public function scopeExceptCancelled($query)
	{
		return $query->where('payment_status', '!=', Conference::code('cancel'));
	}

	public static function registrationPrice(string $category, string $feePaid): int
	{
		return self::priceAt($category, $feePaid, 'pre');
	}

	public static function onsitePrice(string $category, string $feePaid): int
	{
		return self::priceAt($category, $feePaid, 'onsite');
	}

	private static function priceAt(string $category, string $feePaid, string $when): int
	{
		$row = getConfig('conference')['price'][$category] ?? [];
		$key = (!empty($row['fee_split']) && $feePaid != 'Y') ? $when . '_unpaid' : $when;

		return (int) ($row[$key] ?? 0);
	}

	public static function moneyText(int $amount): string
	{
		return $amount == 0 ? '무료' : number_format($amount) . '원';
	}

	public static function formatAmountKo(int $amount): string
	{
		if ($amount <= 0) {
			return '영';
		}

		$num = ['', '일', '이', '삼', '사', '오', '육', '칠', '팔', '구'];
		$unit = ['', '십', '백', '천'];
		$man = ['', '만', '억'];
		$text = '';
		$group = '';
		$str = (string) $amount;
		$len = strlen($str);

		for ($i = 0; $i < $len; $i++) {
			$digit = (int) $str[$i];
			$pos = $len - $i - 1;
			$unitPos = $pos % 4;
			if ($digit > 0) {
				$group .= ($digit == 1 && $unitPos > 0 ? '' : $num[$digit]) . $unit[$unitPos];
			}
			if ($unitPos == 0) {
				$manUnit = (int) floor($pos / 4);
				if ($group != '' && $manUnit > 0) {
					$group .= $man[$manUnit];
				}
				$text .= $group;
				$group = '';
			}
		}

		return $text;
	}

	// 취소 코드를 뺀 결제상태. 조회와 검색에 같은 목록을 쓴다.
	public static function lookupStatuses(): array
	{
		return array_values(array_diff(array_keys(getConfig('conference')['payment_status']), [Conference::code('cancel')]));
	}

	// 무료 코드를 뺀 결제수단. 사용자가 고를 수 있는 카드 & 무통장
	public static function payableMethods(): array
	{
		return array_values(array_diff(array_keys(getConfig('conference')['payment_method']), [Conference::code('free')]));
	}

	public static function guideRows(): array
	{
		$config = getConfig('conference');
		$rows = [];

		foreach ($config['guide'] as $row) {
			$price = $config['price'][$row['category']] ?? [];
			$rows[] = [
				'label' => $row['label'],
				'split' => !empty($price['fee_split']),
				'pre' => self::moneyText((int) ($price['pre'] ?? 0)),
				'onsite' => self::moneyText((int) ($price['onsite'] ?? 0)),
				'pre_unpaid' => self::moneyText((int) ($price['pre_unpaid'] ?? 0)),
				'onsite_unpaid' => self::moneyText((int) ($price['onsite_unpaid'] ?? 0)),
			];
		}

		return $rows;
	}

	// 평생회비 회원은 완납이다. 그 외에는 행사 연도의 입회비·연회비 납부만 완납으로 본다.
	public static function isFeePaid(User $user, ?int $year = null): bool
	{
		if ($user->isLifeMember()) {
			return true;
		}

		$year = $year ?: (int) date('Y');
		$categories = array_values(array_diff(array_keys(getConfig('fee')['category']), ['C']));

		return Fee::where('user_sid', $user->sid)
			->where('del', 'N')
			->where('payment_status', 'Y')
			->whereIn('category', $categories)
			->where('year', $year)
			->exists();
	}

	private function fillLicense(array $data): void
	{
		if (!array_key_exists('license_none', $data) && !array_key_exists('license_number', $data)) {
			return;
		}

		$none = ($data['license_none'] ?? 'N') == 'Y';
		if (array_key_exists('license_none', $data)) {
			$this->license_none = $none ? 'Y' : 'N';
		}
		if ($none) {
			$this->license_number = null;

			return;
		}
		if (array_key_exists('license_number', $data)) {
			$this->license_number = $data['license_number'];
		}
	}
}
