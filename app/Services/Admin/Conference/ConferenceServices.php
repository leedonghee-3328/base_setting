<?php

namespace App\Services\Admin\Conference;

use App\Exports\ConferenceEntryExcel;
use App\Models\Conference;
use App\Models\ConferenceAbstract;
use App\Models\ConferenceRegistration;
use App\Services\AppServices;
use App\Services\CommonServices;
use App\Services\Conference\AbstractWriteServices;
use App\Services\Conference\RegistrationServices;
use App\Services\Conference\RegistrationWriteServices;
use Illuminate\Http\Request;

class ConferenceServices extends AppServices
{
	// 학술대회 목록
	public function indexService(Request $request)
	{
		$liPage = $this->getPageSize($request, getConfig('conference')['page_size']);
		$query = Conference::withCount(['registrations as reg_count', 'abstracts as abs_count'])->orderByDesc('sid');

		if ($request->filled('name')) {
			$query->where('name', 'like', '%' . trim((string) $request->name) . '%');
		}

		$list = $query->paginate($liPage)->appends($request->query());

		return [
			'list' => setListSeq($list),
			'li_page' => $liPage,
		];
	}

	// 학술대회 등록·수정 화면
	public function upsertService(Request $request)
	{
		$conference = null;

		if (!empty($request->sid)) {
			$conference = Conference::find($request->sid);
			if (!$conference) {
				return notFoundRedirect();
			}
		}

		return [
			'conference' => $conference,
			'suggestCode' => $conference ? $conference->code : $this->suggestCode(),
			'fieldEditor' => conferenceFieldIp(),
			'registrationFields' => $conference ? $conference->registrationFields() : getConfig('conference')['registration_fields'],
			'registrationFieldLabels' => getConfig('conference')['registration_field_label'],
			'paymentMethodLabels' => getConfig('conference')['payment_method'],
			'userPaymentMethods' => $conference ? $conference->userPaymentMethods() : array_values(array_diff(array_keys(getConfig('conference')['payment_method']), [Conference::code('free')])),
		];
	}

	// 접수 목록
	public function entryService(Request $request)
	{
		$conference = $this->conferenceByCode($request->code);
		if (!is_object($conference)) {
			return $conference;
		}

		$kind = $this->kindCode($request->kind);
		if ($kind == '') {
			return notFoundRedirect();
		}

		$query = $this->entryQuery($conference, $kind, $request);

		if ($request->excel) {
			$config = getConfig('conference');
			$prefix = $kind == $this->kindCode('abs') ? 'workshop_abs_' : 'workshop_reg_';

			return (new CommonServices())->excelDownload(new ConferenceEntryExcel([
				'collection' => $query->orderByDesc('sid')->get(),
				'config' => $config,
				'total' => (clone $query)->count(),
				'kind' => $kind,
				'feeYear' => $conference->feeYear(),
			]), $prefix . date('Y-m-d'));
		}

		$liPage = $this->getPageSize($request, getConfig('conference')['page_size']);
		$list = (clone $query)->orderByDesc('sid')->paginate($liPage)->appends($request->query());

		return [
			'conference' => $conference,
			'kind' => $request->kind == 'abs' ? 'abs' : 'reg',
			'list' => setListSeq($list),
			'li_page' => $liPage,
			'stats' => $kind == $this->kindCode('abs') ? [] : $this->buildStats(clone $query),
		];
	}

	public function registrationFormService(Request $request)
	{
		$conference = $this->conferenceByCode($request->code);
		if (!is_object($conference)) {
			return $conference;
		}

		$entry = null;
		if ($request->route('entry')) {
			$entry = ConferenceRegistration::where([
				'sid' => $request->entry,
				'conference_sid' => $conference->sid,
			])->first();
			if (!$entry) {
				return notFoundRedirect();
			}
		}

		return [
			'conference' => $conference,
			'entry' => $entry,
			'prices' => $this->priceRows(),
			'registrationFields' => $conference->registrationFields(),
		];
	}

	public function receiptService(Request $request)
	{
		$conference = $this->conferenceByCode($request->code);
		if (!is_object($conference)) {
			return $conference;
		}

		$entry = ConferenceRegistration::with('conference')->where([
			'sid' => $request->entry,
			'conference_sid' => $conference->sid,
		])->first();
		if (!$entry || !$entry->conference) {
			return notFoundRedirect();
		}

		$payload = (new RegistrationServices())->buildReceipt($entry->conference, $entry);

		return $payload ?: notFoundRedirect();
	}

	// 접수 메모 화면
	public function memoService(Request $request)
	{
		$conference = $this->conferenceByCode($request->code);
		if (!is_object($conference)) {
			return $conference;
		}

		$entry = $this->entry($conference->sid, $request->entry, (string) $request->kind);
		if (!is_object($entry)) {
			return $entry;
		}

		return [
			'conference' => $entry->conference,
			'entry' => $entry,
			'kind' => $request->kind == 'abs' ? 'abs' : 'reg',
		];
	}

	public function dataAction(Request $request)
	{
		return match ($request->case) {
			'save' => $this->save($request),
			'delete' => $this->delete($request),
			'entry-status' => $this->entryStatus($request),
			'entry-method' => $this->entryMethod($request),
			'entry-save' => (new RegistrationWriteServices())->adminSave($request),
			'entry-uid' => (new RegistrationWriteServices())->adminUidCheck($request),
			'entry-delete' => $this->entryDelete($request),
			'entry-memo' => $this->entryMemo($request),
			'entry-remail' => $this->entryRemail($request),
			'abstract-save' => (new AbstractWriteServices())->adminSave($request),
			default => notFoundRedirect(),
		};
	}

	// 학술대회 저장
	private function save(Request $request)
	{
		$code = trim((string) $request->code);
		$name = trim((string) $request->name);

		if ($code == '') {
			return $this->buildAlert('행사코드를 입력해주세요.');
		}

		if ($name == '') {
			return $this->buildAlert('행사명을 입력해주세요.');
		}
		if ($fail = $this->checkDateOrder($request->event_start, $request->event_end, '행사기간')) {
			return $fail;
		}
		if ($fail = $this->checkDateOrder($request->reg_start, $request->reg_end, '사전등록기간')) {
			return $fail;
		}
		if ($fail = $this->checkDateOrder($request->abs_start, $request->abs_end, '초록접수 기간')) {
			return $fail;
		}
		if ($fail = $this->checkGraceRange($request, 'reg_grace_yn', 'reg_grace_start', 'reg_grace_end', '사전등록 유예기간')) {
			return $fail;
		}
		if ($fail = $this->checkGraceRange($request, 'abs_grace_yn', 'abs_grace_start', 'abs_grace_end', '초록접수 유예기간')) {
			return $fail;
		}

		$conference = empty($request->sid) ? new Conference() : Conference::find($request->sid);
		if (!$conference) {
			return $this->buildAlert('정보를 찾을 수 없습니다.');
		}

		$isNew = empty($conference->sid);

		return $this->runTransaction($isNew ? '학술대회 등록' : '학술대회 수정', function () use ($conference, $request, $code, $name, $isNew) {
			$duplicated = Conference::where('code', $code)
				->when(!empty($conference->sid), function ($query) use ($conference) {
					$query->where('sid', '!=', $conference->sid);
				})
				->lockForUpdate()
				->exists();

			if ($duplicated) {
				return $this->buildAlert('이미 사용 중인 행사코드입니다.');
			}

			$data = [
				'code' => $code,
				'name' => $name,
				'event_start' => $this->nullIfBlank($request->event_start),
				'event_end' => $this->nullIfBlank($request->event_end),
				'place' => $this->nullIfBlank($request->place),
				'reg_start' => $this->nullIfBlank($request->reg_start),
				'reg_end' => $this->nullIfBlank($request->reg_end),
				'reg_grace_yn' => $request->reg_grace_yn,
				'reg_grace_start' => $this->normalizeDateTime($request->reg_grace_start),
				'reg_grace_end' => $this->normalizeDateTime($request->reg_grace_end),
				'abs_yn' => $request->abs_yn,
				'abs_start' => $this->nullIfBlank($request->abs_start),
				'abs_end' => $this->nullIfBlank($request->abs_end),
				'abs_grace_yn' => $request->abs_grace_yn,
				'abs_grace_start' => $this->normalizeDateTime($request->abs_grace_start),
				'abs_grace_end' => $this->normalizeDateTime($request->abs_grace_end),
				'admin_only' => $request->admin_only,
			];
			if (conferenceFieldIp() && is_array($request->registration_fields)) {
				$data['registration_fields'] = $request->registration_fields;
			}
			$conference->setByData($data);
			$conference->save();

			$message = $isNew ? '등록이 완료 되었습니다.' : '수정이 완료 되었습니다.';

			return $this->buildAlertClose($message, true);
		});
	}

	private function checkGraceRange(Request $request, string $flag, string $startKey, string $endKey, string $label)
	{
		if ($request->{$flag} != 'Y') {
			return null;
		}

		$start = $this->normalizeDateTime($request->{$startKey});
		$end = $this->normalizeDateTime($request->{$endKey});
		if ($start == null) {
			return $this->buildAlert($label . ' 시작일을 입력해주세요.');
		}
		if ($end == null) {
			return $this->buildAlert($label . ' 종료일을 입력해주세요.');
		}

		return $this->checkDateOrder($start, $end, $label);
	}

	private function checkDateOrder($start, $end, string $label)
	{
		$start = $this->normalizeDateTime($start);
		$end = $this->normalizeDateTime($end);
		if ($start == null || $end == null) {
			return null;
		}
		if ($start > $end) {
			return $this->buildAlert($label . ' 종료일은 시작일 이후여야 합니다.');
		}

		return null;
	}

	private function normalizeDateTime($value): ?string
	{
		$value = trim((string) $value);
		if ($value == '') {
			return null;
		}
		if (preg_match('/^(\d{4}-\d{2}-\d{2} \d{2}:\d{2}:)(\d)$/', $value, $match)) {
			$value = $match[1] . '0' . $match[2];
		}
		$parsed = \DateTime::createFromFormat('Y-m-d H:i:s', $value);
		if (!$parsed || $parsed->format('Y-m-d H:i:s') != $value) {
			return null;
		}

		return $value;
	}

	// 학술대회 삭제
	private function delete(Request $request)
	{
		$conference = Conference::find($request->sid);
		if (!$conference) {
			return $this->buildAlert('정보를 찾을 수 없습니다.');
		}

		return $this->runTransaction('학술대회 삭제', function () use ($conference) {
			$conference->abstracts()->delete();
			$conference->registrations()->delete();
			$conference->delete();

			return $this->buildAlertReload('삭제되었습니다.');
		});
	}

	// 접수 결제상태 변경
	private function entryStatus(Request $request)
	{
		$entry = ConferenceRegistration::find($request->sid);
		$status = (string) $request->value;
		$config = getConfig('conference');

		if (!$entry || !isset($config['payment_status'][$status])) {
			return $this->buildAlert('정보를 찾을 수 없습니다.');
		}

		return $this->runTransaction('학술대회 결제상태 변경', function () use ($entry, $status, $config) {
			$entry->setByData([
				'payment_status' => $status,
				'paid_at' => in_array($status, $config['paid_status'], true) ? now() : null,
			]);
			$entry->save();

			return $this->returnJsonData('location', $this->ajaxActionLocation('reload'));
		});
	}

	// 접수 삭제
	private function entryDelete(Request $request)
	{
		$model = $request->kind == 'abs' ? ConferenceAbstract::class : ConferenceRegistration::class;
		$entry = $model::find($request->sid);
		if (!$entry) {
			return $this->buildAlert('정보를 찾을 수 없습니다.');
		}

		return $this->runTransaction('학술대회 접수 삭제', function () use ($entry) {
			$entry->delete();

			return $this->buildAlertReload('삭제되었습니다.');
		});
	}

	private function entryMethod(Request $request)
	{
		$entry = ConferenceRegistration::find($request->sid);
		$method = (string) $request->value;
		$config = getConfig('conference');

		if (!$entry || $entry->submit_status != Conference::code('submitted') || !isset($config['payment_method'][$method])) {
			return $this->buildAlert('정보를 찾을 수 없습니다.');
		}

		return $this->runTransaction('학술대회 결제수단 변경', function () use ($entry, $method) {
			$data = ['payment_method' => $method];
			if ($method == Conference::code('free')) {
				$data['amount'] = 0;
				$data['payment_status'] = Conference::code('free');
				$data['paid_at'] = now();
			}
			if ($method != Conference::code('bank')) {
				$data['depositor'] = null;
				$data['deposit_due'] = null;
			}
			$entry->setByData($data);
			$entry->save();

			return $this->returnJsonData('location', $this->ajaxActionLocation('reload'));
		});
	}

	public function remailService(Request $request)
	{
		$conference = $this->conferenceByCode($request->code);
		if (!is_object($conference)) {
			return $conference;
		}

		$entry = $this->entry($conference->sid, $request->entry, (string) $request->kind);
		if (!($entry instanceof ConferenceAbstract) && !($entry instanceof ConferenceRegistration)) {
			return $entry;
		}
		if ($entry->submit_status != Conference::code('submitted')) {
			return notFoundRedirect();
		}

		$preview = $request->kind == 'abs'
			? (new AbstractWriteServices())->mailPreview($entry)
			: (new RegistrationWriteServices())->mailPreview($entry->conference, $entry);

		return [
			'conference' => $entry->conference,
			'entry' => $entry,
			'kind' => $request->kind == 'abs' ? 'abs' : 'reg',
			'template' => $preview['template'],
			'mailData' => $preview['data'],
		];
	}

	private function entryRemail(Request $request)
	{
		$kind = $request->kind == 'abs' ? 'abs' : 'reg';
		$entry = $this->entry($request->sid, $request->entry, $kind);
		if (!($entry instanceof ConferenceAbstract) && !($entry instanceof ConferenceRegistration)) {
			return $entry;
		}
		if ($entry->submit_status != Conference::code('submitted')) {
			return $this->buildAlert('발송할 수 없는 접수입니다.');
		}

		$typed = trim((string) $request->email);
		if ($typed != '' && !filter_var($typed, FILTER_VALIDATE_EMAIL)) {
			return $this->buildAlert('이메일 주소를 확인해주세요.', ['focus' => '#send-email']);
		}

		$applicant = $kind == 'abs' ? trim((string) $entry->presenter_email) : trim((string) $entry->email);
		if ($typed == '' && ($applicant == '' || !filter_var($applicant, FILTER_VALIDATE_EMAIL))) {
			return $this->buildAlert('접수자 이메일이 없습니다.');
		}

		$sent = $kind == 'abs'
			? (new AbstractWriteServices())->resend($entry, $typed == '' ? null : $typed)
			: (new RegistrationWriteServices())->sendMail($entry->conference, $entry, $typed == '' ? null : $typed);
		if (!$sent) {
			return $this->buildAlert('메일 발송에 실패했습니다.');
		}

		return $this->buildAlert('메일을 발송했습니다.');
	}

	private function entryMemo(Request $request)
	{
		$model = $request->kind == 'abs' ? ConferenceAbstract::class : ConferenceRegistration::class;
		$entry = $model::where([
			'sid' => $request->entry,
			'conference_sid' => $request->sid,
		])->first();

		if (!$entry) {
			return $this->buildAlert('정보를 찾을 수 없습니다.');
		}

		return $this->runTransaction('학술대회 메모 저장', function () use ($entry, $request) {
			$entry->setByData(['memo' => $this->nullIfBlank($request->memo)]);
			$entry->save();

			return $this->buildAlert('저장되었습니다.', ['parentsReload' => true]);
		});
	}

	// 접수 검색
	private function entryQuery(Conference $conference, string $kind, Request $request)
	{
		if ($kind == $this->kindCode('abs')) {
			return $this->abstractQuery($conference, $request);
		}

		$query = $conference->registrations();

		if ($request->filled('name')) {
			$query->where('name_kr', 'like', '%' . trim((string) $request->name) . '%');
		}

		if ($request->filled('uid')) {
			$query->where('uid', 'like', '%' . trim((string) $request->uid) . '%');
		}

		if ($request->filled('payment_status')) {
			$query->where('payment_status', $request->payment_status);
		}

		if ($request->filled('member_type')) {
			$query->where('member_type', $request->member_type);
		}

		if ($request->filled('category')) {
			$query->where('category', $request->category);
		}

		if ($request->filled('payment_method')) {
			$query->where('payment_method', $request->payment_method);
		}

		return $query;
	}

	private function abstractQuery(Conference $conference, Request $request)
	{
		$query = $conference->abstracts();
		$this->like($query, 'presenter_name', $request->applicant);
		$this->like($query, 'receipt_no', $request->receipt_no);
		$this->like($query, 'subject', $request->subject);
		if ($request->filled('presenter')) {
			$word = '%' . trim((string) $request->presenter) . '%';
			$query->where(function ($inner) use ($word) {
				$inner->whereRaw('CAST(`authors` AS CHAR) LIKE ?', [$word])->orWhere('presenter_name', 'like', $word);
			});
		}
		if ($request->filled('presenter_org')) {
			$word = '%' . trim((string) $request->presenter_org) . '%';
			$query->where(function ($inner) use ($word) {
				$inner->where('presenter_org', 'like', $word)->orWhereRaw('CAST(`affiliations` AS CHAR) LIKE ?', [$word]);
			});
		}

		return $query;
	}

	private function like($query, string $column, $value): void
	{
		if (trim((string) $value) == '') {
			return;
		}

		$query->where($column, 'like', '%' . trim((string) $value) . '%');
	}

	private function buildStats($query): array
	{
		$config = getConfig('conference');
		$rows = $query->where('submit_status', Conference::code('submitted'))->get(['category', 'payment_status', 'amount']);
		$lines = [];
		foreach ($config['stat_detail'] as $group) {
			$details = [];
			foreach ($group['categories'] as $code) {
				$details[] = [
					'label' => $config['category'][$code] ?? $code,
					'count' => $rows->where('category', $code)->count(),
				];
			}
			$parts = [];
			foreach ($details as $detail) {
				$parts[] = $detail['label'] . ': ' . number_format($detail['count']) . '명';
			}
			$lines[] = [
				'label' => $group['label'],
				'total' => array_sum(array_column($details, 'count')),
				'text' => implode(' | ', $parts),
			];
		}

		return [
			'paid' => (int) $rows->whereIn('payment_status', $config['paid_status'])->sum('amount'),
			'unpaid' => (int) $rows->where('payment_status', Conference::code('unpaid'))->sum('amount'),
			'cancel' => (int) $rows->where('payment_status', Conference::code('cancel'))->sum('amount'),
			'lines' => $lines,
		];
	}

	private function priceRows(): array
	{
		$config = getConfig('conference');
		$rows = [];
		foreach ($config['price'] as $code => $price) {
			$rows[] = [
				'code' => $code,
				'group' => $price['group'] ?? '',
				'label' => $config['category'][$code] ?? $code,
				'pre' => (int) ($price['pre'] ?? 0),
				'unpaid' => (int) ($price['pre_unpaid'] ?? $price['pre'] ?? 0),
				'split' => !empty($price['fee_split']),
			];
		}

		return $rows;
	}

	// 행사코드 제안
	private function suggestCode(): string
	{
		$prefix = date('y');
		$seq = Conference::where('code', 'like', $prefix . '%')->pluck('code')
			->filter(function ($code) use ($prefix) {
				return preg_match('/^' . $prefix . '\d{2}$/', (string) $code);
			})
			->map(function ($code) {
				return (int) substr($code, 2, 2);
			})
			->max();

		return $prefix . str_pad((string) (((int) $seq) + 1), 2, '0', STR_PAD_LEFT);
	}

	// 행사코드로 학술대회 조회
	private function conferenceByCode($code)
	{
		$code = trim((string) $code);
		$conference = $code == '' ? null : Conference::where('code', $code)->first();

		return $conference ?: notFoundRedirect();
	}

	// 접수 조회
	private function entry($conferenceSid, $entrySid, string $kind = 'reg')
	{
		$model = $kind == 'abs' ? ConferenceAbstract::class : ConferenceRegistration::class;
		$entry = $model::with('conference')->where([
			'sid' => $entrySid,
			'conference_sid' => $conferenceSid,
		])->first();

		return $entry ?: notFoundRedirect();
	}

	// 접수 구분
	private function kindCode(?string $kind): string
	{
		return getConfig('conference')['kind'][$kind] ?? '';
	}

}
