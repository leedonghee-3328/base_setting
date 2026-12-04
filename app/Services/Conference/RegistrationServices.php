<?php

namespace App\Services\Conference;

use App\Models\Conference;
use App\Models\ConferenceRegistration;
use App\Services\CommonServices;
use Illuminate\Http\Request;

class RegistrationServices extends EventServices
{
	public function guideService(Request $request)
	{
		$conference = $this->conference((string) $request->code);
		if (!is_object($conference)) {
			return $conference;
		}

		$data = $this->base($conference, '사전등록 안내');
		$data['guideRows'] = ConferenceRegistration::guideRows();

		return $data;
	}

	public function formService(Request $request)
	{
		$conference = $this->conference((string) $request->code);
		if (!is_object($conference)) {
			return $conference;
		}
		if ($fail = $this->blockWrite($conference)) {
			return $fail;
		}
		if (!$this->registrationAllowed($conference)) {
			setFlashData(['msg' => '사전 등록 기간이 아닙니다.']);

			return redirect()->route('event.registration', ['code' => $conference->code]);
		}

		$entry = $this->formEntry($request, $conference) ?: new ConferenceRegistration();
		$memberLevel = '';
		if ($entry->certified_yn == 'Y') {
			$entry->load('user');
			$memberLevel = getConfig('user')['level'][$entry->user->level ?? ''] ?? '';
		}
		$lookup = $request->edit == 'lookup' || ($entry->sid && $entry->submit_status == Conference::code('submitted'));
		$data = $this->base(
			$conference,
			$lookup ? '사전등록 조회' : '사전등록',
			$lookup ? 'search' : 'registration',
			$lookup ? 'search' : 'form'
		);
		$data['entry'] = $entry;
		$data['memberLevel'] = $memberLevel;
		$data['feeYear'] = $conference->feeYear();
		$data['lookup'] = $lookup;
		$data['captcha'] = (new CommonServices())->captchaMakeService();

		return $data;
	}

	public function previewService(Request $request)
	{
		$conference = $this->conference((string) $request->code);
		if (!is_object($conference)) {
			return $conference;
		}
		if ($fail = $this->blockWrite($conference)) {
			return $fail;
		}

		$entry = $this->draft($conference);
		if (!$entry) {
			setFlashData(['msg' => '저장된 사전등록이 없습니다.']);

			return redirect()->route('event.registration', ['code' => $conference->code]);
		}

		$lookup = $entry->submit_status == Conference::code('submitted');
		$data = $this->base(
			$conference,
			$lookup ? '사전등록 조회' : '사전등록',
			$lookup ? 'search' : 'registration',
			$lookup ? 'search' : 'form'
		);
		$data['entry'] = $entry;
		$data['captcha'] = (new CommonServices())->captchaMakeService();
		$data = array_merge($data, $this->buildResultView($entry));
		$data['kcpMobile'] = (new \Jenssegers\Agent\Agent())->isMobile();
		$data['kcpOrder'] = null;
		if ((int) $entry->amount > 0 && $entry->payment_method == Conference::code('card') && $entry->payment_status != Conference::code('paid')) {
			$data['kcpOrder'] = (new RegistrationPayServices())->orderReady($entry);
		}

		return $data;
	}

	public function searchService(Request $request)
	{
		$conference = $this->conference((string) $request->code);
		if (!is_object($conference)) {
			return $conference;
		}

		return $this->base($conference, '사전등록 조회', 'search', 'search');
	}

	public function resultService(Request $request)
	{
		$conference = $this->conference((string) $request->code);
		if (!is_object($conference)) {
			return $conference;
		}

		$entry = $this->lookup($conference);
		if (!$this->searchable($entry)) {
			setFlashData(['msg' => "입력하신 정보로 접수 된 내역이 없습니다.\n사전등록 시 입력하신 신청자 정보를 다시 확인해 주세요."]);

			return redirect()->route('event.registration.search', ['code' => $conference->code]);
		}

		$data = $this->base($conference, '사전등록 조회', 'search', 'search');
		$data['entry'] = $entry;
		$data['canEdit'] = $this->registrationAllowed($conference) && $entry->payment_status == Conference::code('unpaid');
		$data['canReceipt'] = in_array($entry->payment_status, $data['config']['paid_status'], true);

		return array_merge($data, $this->buildResultView($entry));
	}

	public function completeService(Request $request)
	{
		$conference = $this->conference((string) $request->code);
		if (!is_object($conference)) {
			return $conference;
		}

		$entry = $this->draft($conference);
		if (!$this->searchable($entry)) {
			return redirect()->route('event.registration', ['code' => $conference->code]);
		}

		$data = $this->base($conference, '사전등록', 'registration', 'form');
		$data['entry'] = $entry;

		return $data;
	}

	public function receiptService(Request $request)
	{
		$conference = $this->conference((string) $request->code);
		if (!is_object($conference)) {
			return $conference;
		}

		$entry = $this->lookup($conference);
		$payload = $entry ? $this->buildReceipt($conference, $entry) : null;

		return $payload ?: notFoundRedirect();
	}

	public function buildReceipt(Conference $conference, ConferenceRegistration $entry): ?array
	{
		$paid = getConfig('conference')['paid_status'];
		if (!in_array($entry->payment_status, $paid, true)) {
			return null;
		}

		$amount = (int) $entry->amount;
		$issued = $entry->paid_at ?: now();

		return [
			'conference' => $conference,
			'entry' => $entry,
			'amountText' => number_format($amount),
			'amountKo' => ConferenceRegistration::formatAmountKo($amount),
			'receiptDate' => $issued->format('Y년 m월 d일'),
			'detailText' => $conference->name . ' 사전등록비',
		];
	}

	public function dataAction(Request $request)
	{
		$conference = $this->conference((string) $request->code);
		if (!is_object($conference)) {
			return $conference;
		}

		$write = new RegistrationWriteServices();

		return match ($request->case) {
			'preview' => $write->preview($request, $conference, $this->postedRow($request, $conference)),
			'update' => $write->update($request, $conference, $this->postedRow($request, $conference)),
			'finish' => $write->finish($request, $conference, $this->draft($conference)),
			'auth' => $write->auth($request, $conference),
			'dup-email' => $write->duplicate($conference, $this->postedRow($request, $conference), 'email', (string) $request->email),
			'dup-phone' => $write->duplicate($conference, $this->postedRow($request, $conference), 'phone', (string) $request->phone),
			'search' => $write->search($request, $conference),
			default => notFoundRedirect(),
		};
	}

	private function buildResultView(ConferenceRegistration $entry): array
	{
		$config = getConfig('conference');
		$group = $config['price'][$entry->category]['group'] ?? '';
		$memberLevel = '';
		if ($entry->certified_yn == 'Y') {
			$entry->loadMissing('user');
			$memberLevel = getConfig('user')['level'][$entry->user->level ?? ''] ?? '';
		}
		$amountText = ConferenceRegistration::moneyText((int) $entry->amount);
		$category = $config['category'][$entry->category] ?? '';

		return [
			'amountText' => $amountText,
			'groupLabel' => $config['group'][$group] ?? '',
			'showMember' => $group == Conference::code('member'),
			'memberUid' => $entry->certified_yn == 'Y' ? (string) $entry->uid : '',
			'memberLevel' => $memberLevel,
			'feeYear' => $entry->conference ? $entry->conference->feeYear() : (int) date('Y'),
			'feeText' => $entry->fee_paid_yn == 'Y' ? '완납' : ($entry->fee_paid_yn == 'N' ? '미납' : ''),
			'feeClass' => $entry->fee_paid_yn == 'Y' ? 'text-blue' : ($entry->fee_paid_yn == 'N' ? 'text-red' : ''),
			'categoryText' => $category == '' ? '' : $category . ' - ' . $amountText,
			'licenseText' => $entry->license_none == 'Y' ? '해당 없음' : (string) $entry->license_number,
			'depositDue' => optional($entry->deposit_due)->format('Y-m-d'),
			'showBank' => $entry->payment_method == Conference::code('bank'),
		];
	}

	private function formEntry(Request $request, Conference $conference): ?ConferenceRegistration
	{
		if ($request->edit == 'lookup') {
			$entry = $this->lookup($conference);

			return $entry && $this->writable($conference, $entry) ? $entry : null;
		}
		if ($request->edit != 'draft') {
			return null;
		}

		return $this->draft($conference);
	}

	private function postedRow(Request $request, Conference $conference): ?ConferenceRegistration
	{
		$posted = (int) $request->entry;
		if ($posted < 1) {
			return null;
		}
		foreach ([$this->draft($conference), $this->lookup($conference)] as $row) {
			if ($row && (int) $row->sid == $posted && $this->writable($conference, $row)) {
				return $row;
			}
		}

		return null;
	}

	private function writable(Conference $conference, ConferenceRegistration $row): bool
	{
		if ($row->submit_status != Conference::code('submitted')) {
			return true;
		}

		return $row->payment_status == Conference::code('unpaid') && $this->registrationAllowed($conference);
	}

	private function draft(Conference $conference): ?ConferenceRegistration
	{
		return $this->slotRegistration($conference, $this->slot('reg', 'draft'));
	}

	private function lookup(Conference $conference): ?ConferenceRegistration
	{
		return $this->slotRegistration($conference, $this->slot('reg', 'lookup'));
	}

	private function slotRegistration(Conference $conference, string $slot): ?ConferenceRegistration
	{
		$sid = $this->slotSid($conference, $slot);
		if ($sid < 1) {
			return null;
		}

		return ConferenceRegistration::where([
			'sid' => $sid,
			'conference_sid' => $conference->sid,
		])->first();
	}

	private function searchable(?ConferenceRegistration $entry): bool
	{
		if (!$entry || $entry->submit_status != Conference::code('submitted')) {
			return false;
		}

		return in_array($entry->payment_status, ConferenceRegistration::lookupStatuses(), true);
	}

	private function base(Conference $conference, string $title, string $active = 'registration', string $sub = 'guide'): array
	{
		$data = $this->shell($conference, $title, $active, $sub);
		$data['config'] = getConfig('conference');
		$data['open'] = $this->registrationAllowed($conference);
		$data['deadline'] = $conference->deadlineText($conference->reg_end);
		$data['deadlineParts'] = $conference->deadlineParts($conference->reg_end);
		$data['deadlineLabel'] = '사전등록 마감일';
		$data['deadlineFull'] = $conference->deadlineText($conference->reg_end, 'full');
		$data['fields'] = $conference->registrationFields();

		return $data;
	}
}
