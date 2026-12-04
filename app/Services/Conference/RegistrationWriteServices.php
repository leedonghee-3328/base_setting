<?php

namespace App\Services\Conference;

use App\Models\Conference;
use App\Models\ConferenceRegistration;
use App\Models\User;
use App\Services\MailRealSendServices;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class RegistrationWriteServices extends EventServices
{
	public function preview(Request $request, Conference $conference, ?ConferenceRegistration $entry)
	{
		if (!$this->registrationAllowed($conference) || $this->frontBlocked($conference)) {
			return $this->buildAlert('사전 등록 기간이 아닙니다.');
		}
		if ($fail = $this->check($request, $conference, $entry)) {
			return $fail;
		}

		$saved = $this->store($request, $conference, $entry);
		if (!($saved instanceof ConferenceRegistration)) {
			return $saved;
		}

		$this->rememberSlot($conference, $this->slot('reg', 'draft'), $saved->sid);

		return $this->returnJsonData('location', $this->ajaxActionLocation(
			'replace',
			route('event.registration.preview', ['code' => $conference->code])
		));
	}

	public function update(Request $request, Conference $conference, ?ConferenceRegistration $entry)
	{
		if (!$entry || $entry->submit_status != Conference::code('submitted') || $entry->payment_status != Conference::code('unpaid')) {
			return $this->buildAlert('수정할 수 없는 접수입니다.');
		}
		if (!$this->registrationAllowed($conference) || $this->frontBlocked($conference)) {
			return $this->buildAlert('사전 등록 기간이 아닙니다.');
		}
		if ($fail = $this->check($request, $conference, $entry, true)) {
			return $fail;
		}

		$saved = $this->store($request, $conference, $entry);
		if (!($saved instanceof ConferenceRegistration)) {
			return $saved;
		}

		$this->rememberSlot($conference, $this->slot('reg', 'lookup'), $saved->sid);

		return $this->buildAlertReplace(
			'수정 되었습니다.',
			route('event.registration.result', ['code' => $conference->code])
		);
	}

	public function finish(Request $request, Conference $conference, ?ConferenceRegistration $entry)
	{
		if (!$entry) {
			return $this->buildAlert('저장된 사전등록이 없습니다.');
		}
		if (!$this->registrationAllowed($conference) || $this->frontBlocked($conference)) {
			return $this->buildAlert('사전 등록 기간이 아닙니다.');
		}
		if ($fail = $this->checkCaptcha($request->captcha_input)) {
			return $fail;
		}
		if ((int) $entry->amount > 0 && $entry->payment_method == Conference::code('card') && $entry->payment_status != Conference::code('paid')) {
			return $this->returnJsonData('trigger', [
				$this->ajaxActionTrigger('#kcp-go', 'click'),
			]);
		}
		if ($entry->submit_status == Conference::code('submitted') && $entry->payment_status != Conference::code('unpaid')) {
			return $this->buildAlert('수정할 수 없는 접수입니다.');
		}

		$wasSubmitted = $entry->submit_status == Conference::code('submitted');
		$saved = $this->runTransaction('사용자 - 사전등록 최종접수', function () use ($conference, $entry) {
			$locked = ConferenceRegistration::where('sid', $entry->sid)->lockForUpdate()->first();
			if (!$locked) {
				return $this->buildAlert('저장된 사전등록이 없습니다.');
			}
			$this->markFinished($conference, $locked);

			return $locked;
		});
		if (!($saved instanceof ConferenceRegistration)) {
			return $saved;
		}
		if (!$wasSubmitted) {
			$this->sendMail($conference, $saved);
		}

		return $this->buildAlertReplace(
			'사전등록이 완료 되었습니다.',
			route('event.registration.complete', ['code' => $conference->code])
		);
	}

	public function auth(Request $request, Conference $conference)
	{
		$uid = trim((string) $request->uid);
		$user = $uid == '' ? null : User::activeMember()->where('uid', $uid)->first();
		if (!$user) {
			return $this->buildAlert("회원 인증에 실패 하였습니다.\n아이디를 다시 확인해 주세요.");
		}
		if ($this->taken($conference, null, 'uid', $user->uid)) {
			return $this->buildAlert('동일한 정보로 등록 된 내역이 있습니다.');
		}

		$paid = ConferenceRegistration::isFeePaid($user, $conference->feeYear());
		$level = getConfig('user')['level'][$user->level] ?? '';

		return $this->buildAlert('회원으로 인증 되었습니다.', [
			'input' => [
				$this->ajaxActionInput('#member_uid', $user->uid),
				$this->ajaxActionInput('#user_sid', (string) $user->sid),
				$this->ajaxActionInput('#certified_yn', 'Y'),
				$this->ajaxActionInput('#fee_paid_yn', $paid ? 'Y' : 'N'),
				$this->ajaxActionInput('#name_kr', (string) $user->name_kr),
				$this->ajaxActionInput('#license_number', (string) $user->license_number),
				$this->ajaxActionInput('#company', (string) $user->company_name),
				$this->ajaxActionInput('#email', (string) $user->email),
				$this->ajaxActionInput('#phone', (string) $user->phone),
			],
			'text' => [
				$this->ajaxActionText('#member-level', $level),
				$this->ajaxActionText('#fee-status', $paid ? '완납' : '미납'),
			],
			'prop' => [
				$this->ajaxActionProp('#member_uid', 'readonly', true),
			],
			'trigger' => [
				$this->ajaxActionTrigger('#auth-done', 'click'),
			],
		]);
	}

	public function duplicate(Conference $conference, ?ConferenceRegistration $entry, string $column, string $value)
	{
		$value = trim($value);
		$focus = $column == 'email' ? '#email' : '#phone';
		if ($value == '') {
			$empty = $column == 'email' ? '이메일을 입력해주세요.' : '휴대폰번호를 입력해주세요.';

			return $this->buildAlert($empty, ['focus' => $focus]);
		}
		if ($column == 'email' && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
			return $this->buildAlert('이메일을 확인해주세요.', ['focus' => $focus]);
		}
		if ($this->taken($conference, $entry, $column, $value)) {
			return $this->buildAlert("동일한 정보로 등록된 내역이 있습니다.\n입력 정보를 다시 확인해 주세요.", ['focus' => $focus]);
		}

		$flag = $column == 'email' ? '#email-dup-ok' : '#phone-dup-ok';

		return $this->buildAlert('입력하신 정보로 등록 가능 합니다.', [
			'trigger' => [$this->ajaxActionTrigger($flag, 'click')],
		]);
	}

	public function search(Request $request, Conference $conference)
	{
		$name = trim((string) $request->name_kr);
		$phone = trim((string) $request->phone);
		$miss = "입력하신 정보로 접수 된 내역이 없습니다.\n사전등록 시 입력하신 신청자 정보를 다시 확인해 주세요.";

		if ($name == '' || $phone == '' || preg_match('/\s/', $name . $phone)) {
			return $this->buildAlert($miss);
		}

		$matched = ConferenceRegistration::where([
			'conference_sid' => $conference->sid,
			'name_kr' => $name,
		])->matchingPhone($phone);
		$entry = (clone $matched)
			->where('submit_status', Conference::code('submitted'))
			->whereIn('payment_status', ConferenceRegistration::lookupStatuses())
			->orderByDesc('sid')
			->first();
		$draft = false;
		if (!$entry) {
			$entry = (clone $matched)
				->where('submit_status', Conference::code('draft'))
				->orderByDesc('sid')
				->first();
			$draft = (bool) $entry;
		}

		if (!$entry) {
			return $this->buildAlert($miss);
		}

		if ($draft) {
			$this->rememberSlot($conference, $this->slot('reg', 'draft'), $entry->sid);
			$url = route('event.registration.preview', ['code' => $conference->code]);
		} else {
			$this->rememberSlot($conference, $this->slot('reg', 'lookup'), $entry->sid);
			$url = route('event.registration.result', ['code' => $conference->code]);
		}

		return $this->returnJsonData('location', $this->ajaxActionLocation('replace', $url));
	}

	public function adminUidCheck(Request $request)
	{
		$conference = Conference::find($request->sid);
		if (!$conference) {
			return $this->buildAlert('정보를 찾을 수 없습니다.');
		}

		$uid = trim((string) $request->uid);
		if ($uid == '') {
			return $this->buildAlert('회원 아이디를 입력해주세요.', ['focus' => '#uid']);
		}
		if (!User::where('uid', $uid)->exists()) {
			return $this->buildAlert('회원 아이디를 확인해주세요.', ['focus' => '#uid']);
		}

		$entry = null;
		if ($request->filled('entry')) {
			$entry = ConferenceRegistration::where([
				'sid' => $request->entry,
				'conference_sid' => $conference->sid,
			])->first();
		}
		if ($this->taken($conference, $entry, 'uid', $uid)) {
			return $this->buildAlert('동일한 정보로 등록 된 내역이 있습니다.', ['focus' => '#uid']);
		}

		return $this->buildAlert('입력하신 정보로 등록 가능 합니다.', [
			'trigger' => [$this->ajaxActionTrigger('#uid-dup-ok', 'click')],
		]);
	}

	public function adminSave(Request $request)
	{
		$conference = Conference::find($request->sid);
		if (!$conference) {
			return $this->buildAlert('정보를 찾을 수 없습니다.');
		}

		$entry = null;
		if ($request->filled('entry')) {
			$entry = ConferenceRegistration::where([
				'sid' => $request->entry,
				'conference_sid' => $conference->sid,
			])->first();
			if (!$entry) {
				return $this->buildAlert('정보를 찾을 수 없습니다.');
			}
		}

		if ($fail = $this->checkAdmin($request, $conference, $entry)) {
			return $fail;
		}

		if ($this->field($conference, 'member_auth')) {
			$this->applyMember($request);
		}

		return $this->runTransaction($entry ? '관리자 - 사전등록 수정' : '관리자 - 사전등록 임의등록', function () use ($conference, $entry, $request) {
			$row = $entry ?: new ConferenceRegistration();
			$data = array_merge($this->payload($conference, $request), [
				'conference_sid' => $conference->sid,
				'submit_status' => Conference::code('submitted'),
			], $this->adminPayData($request));
			if (empty($row->receipt_no)) {
				$data['receipt_no'] = $conference->nextReceipt($this->kind('reg'));
			}
			$row->setByData($data);
			$row->save();

			return $this->buildAlertClose($entry ? '수정이 완료 되었습니다.' : '등록이 완료 되었습니다.');
		});
	}

	public function markFinished(Conference $conference, ConferenceRegistration $entry): void
	{
		$data = ['submit_status' => Conference::code('submitted')];
		if (empty($entry->receipt_no)) {
			$data['receipt_no'] = $conference->nextReceipt($this->kind('reg'));
		}
		if ((int) $entry->amount == 0 || $entry->payment_method == Conference::code('free')) {
			$data['amount'] = 0;
			$data['payment_method'] = Conference::code('free');
			$data['payment_status'] = Conference::code('free');
			$data['paid_at'] = now();
			$data['depositor'] = null;
			$data['deposit_due'] = null;
		} else {
			$data['payment_method'] = Conference::code('bank');
			$data['payment_status'] = Conference::code('unpaid');
			$data['paid_at'] = null;
		}
		$entry->setByData($data);
		$entry->save();
	}

	public function sendMail(Conference $conference, ConferenceRegistration $entry, ?string $email = null): bool
	{
		$paid = in_array($entry->payment_status, getConfig('conference')['paid_status'], true);
		$to = trim((string) ($email ?? $entry->email));
		$result = (new MailRealSendServices())->sendTemplateMail(
			$entry->name_kr ?? '',
			$to,
			$paid ? 'template.mail-registration-credit' : 'template.mail-registration-wire',
			$this->mailPayload($conference, $entry),
			'registration-ok',
			[
				'subject' => $paid
					? '[' . getConfig('conference')['mail_sender_name'] . '] 등록 최종 완료 안내 드립니다.'
					: '[' . getConfig('conference')['mail_sender_name'] . '] 사전등록 접수 완료 안내 드립니다.(등록비 입금 요청)',
				'sender_name' => getConfig('conference')['mail_sender_name'],
				'sender_email' => getConfig('conference')['mail_sender_email'],
			]
		);

		if ($result != 'suc') {
			Log::error('사전등록 메일 발송 실패', ['sid' => $entry->sid]);

			return false;
		}

		return true;
	}

	public function mailPreview(Conference $conference, ConferenceRegistration $entry): array
	{
		$paid = in_array($entry->payment_status, getConfig('conference')['paid_status'], true);

		return [
			'template' => $paid ? 'template.mail-registration-credit' : 'template.mail-registration-wire',
			'data' => $this->mailPayload($conference, $entry),
		];
	}

	private function mailPayload(Conference $conference, ConferenceRegistration $entry): array
	{
		$memberLevel = '';
		if ($entry->certified_yn == 'Y') {
			$entry->loadMissing('user');
			$memberLevel = getConfig('user')['level'][$entry->user->level ?? ''] ?? '';
		}

		return [
			'conference' => $conference,
			'entry' => $entry,
			'amountText' => ConferenceRegistration::moneyText((int) $entry->amount),
			'memberLevel' => $memberLevel,
		];
	}

	private function store(Request $request, Conference $conference, ?ConferenceRegistration $entry)
	{
		$payload = $this->payload($conference, $request);
		$subject = ($entry && $entry->submit_status == Conference::code('submitted')) ? '사용자 - 사전등록 수정' : '사용자 - 사전등록 임시저장';

		return $this->runTransaction($subject, function () use ($conference, $entry, $payload) {
			$row = $entry ?: new ConferenceRegistration();
			$data = array_merge($payload, [
				'conference_sid' => $conference->sid,
			]);
			if (!$entry || $entry->submit_status != Conference::code('submitted')) {
				$data['submit_status'] = Conference::code('draft');
				$data['receipt_no'] = null;
				$data['payment_status'] = null;
				$data['paid_at'] = null;
			}
			$row->setByData($data);
			if ((int) $row->amount == 0) {
				$row->setByData([
					'payment_method' => null,
					'depositor' => null,
					'deposit_due' => null,
				]);
			}
			$row->save();

			return $row;
		});
	}

	private function check(Request $request, Conference $conference, ?ConferenceRegistration $entry, bool $revise = false): ?array
	{
		if ($fail = $this->checkFields($conference, $request, $revise)) {
			return $fail;
		}
		if ($this->field($conference, 'email') && $this->taken($conference, $entry, 'email', trim((string) $request->email))) {
			return $this->buildAlert("동일한 정보로 등록된 내역이 있습니다.\n입력 정보를 다시 확인해 주세요.", ['focus' => '#email']);
		}
		if ($this->field($conference, 'phone') && $this->taken($conference, $entry, 'phone', $this->phone($request))) {
			return $this->buildAlert("동일한 정보로 등록된 내역이 있습니다.\n입력 정보를 다시 확인해 주세요.", ['focus' => '#phone']);
		}
		if ($fail = $this->checkCaptcha($request->captcha_input)) {
			return $fail;
		}

		return null;
	}

	private function checkFields(Conference $conference, Request $request, bool $revise = false): ?array
	{
		$config = getConfig('conference');
		if (!$revise && $this->field($conference, 'privacy') && $request->privacy != 'Y') {
			return $this->buildAlert('개인정보 수집 및 활용에 동의해주세요.', ['focus' => '#privacy']);
		}
		if ($this->field($conference, 'member_auth') && $request->group == Conference::code('member') && $request->certified_yn != 'Y') {
			return $this->buildAlert('회원인증을 진행해주세요.', ['focus' => '#member_uid']);
		}
		$category = (string) $request->category;
		$price = $config['price'][$category] ?? null;
		if ($this->field($conference, 'group') && (!$price || ($price['group'] ?? '') != $request->group)) {
			$focus = trim((string) $request->group) == '' ? 'input[name="group"]' : 'input[name="category"]:visible';

			return $this->buildAlert('등록 구분을 선택해주세요.', ['focus' => $focus]);
		}
		if (trim((string) $request->name_kr) == '') {
			return $this->buildAlert('이름을 입력해주세요.', ['focus' => '#name_kr']);
		}
		if ($this->field($conference, 'license') && $request->license_none != 'Y' && trim((string) $request->license_number) == '') {
			return $this->buildAlert('의사면허번호를 입력해주세요.', ['focus' => '#license_number']);
		}
		if ($this->field($conference, 'company') && trim((string) $request->company) == '') {
			return $this->buildAlert('소속을 입력해주세요.', ['focus' => '#company']);
		}
		if ($this->field($conference, 'email')) {
			if (!filter_var((string) $request->email, FILTER_VALIDATE_EMAIL)) {
				return $this->buildAlert('이메일을 확인해주세요.', ['focus' => '#email']);
			}
			if ($request->cert_email != 'Y') {
				return $this->buildAlert('이메일 중복확인을 해주세요.', ['focus' => '#email']);
			}
		}
		if ($this->field($conference, 'phone')) {
			if ($this->phone($request) == '') {
				return $this->buildAlert('휴대폰 번호를 입력해주세요.', ['focus' => '#phone']);
			}
			if ($request->cert_phone != 'Y') {
				return $this->buildAlert('휴대폰 번호 중복확인을 해주세요.', ['focus' => '#phone']);
			}
		}
		if ($this->field($conference, 'lunch') && !isset($config['lunch'][$request->lunch])) {
			return $this->buildAlert('점심식사 참석 여부를 선택해주세요.', ['focus' => 'input[name="lunch"]']);
		}

		$amount = ConferenceRegistration::registrationPrice($category, (string) $request->fee_paid_yn);
		if ($amount > 0 && $conference->userPaymentMethods()) {
			if (!in_array($request->payment_method, $conference->userPaymentMethods(), true)) {
				return $this->buildAlert('결제 방법을 선택해주세요.', ['focus' => 'input[name="payment_method"]']);
			}
			if ($request->payment_method == Conference::code('bank') && trim((string) $request->depositor) == '') {
				return $this->buildAlert('입금자명을 입력해주세요.', ['focus' => '#depositor']);
			}
			if ($request->payment_method == Conference::code('bank') && !preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) $request->deposit_due)) {
				return $this->buildAlert('입금 예정일을 입력해주세요.', ['focus' => '#deposit_due']);
			}
		}

		return null;
	}

	private function payload(Conference $conference, Request $request): array
	{
		$config = getConfig('conference');
		$category = (string) $request->category;
		$memberType = (string) ($config['price'][$category]['member_type'] ?? '');
		$amount = ConferenceRegistration::registrationPrice($category, (string) $request->fee_paid_yn);
		$chosen = (string) $request->payment_method;
		$method = ($amount > 0 && in_array($chosen, $conference->userPaymentMethods(), true)) ? $chosen : null;
		$bank = Conference::code('bank');
		$data = [
			'member_type' => $memberType,
			'category' => $category,
			'fee_paid_yn' => $request->fee_paid_yn == 'Y' ? 'Y' : ($request->fee_paid_yn == 'N' ? 'N' : null),
			'name_kr' => trim((string) $request->name_kr),
		];
		if ($this->field($conference, 'member_auth')) {
			$certified = $request->group == Conference::code('member') && $request->certified_yn == 'Y';
			$data['certified_yn'] = $certified ? 'Y' : 'N';
			$data['user_sid'] = $certified ? $request->user_sid : null;
			$data['uid'] = $certified ? $request->uid : null;
		}
		if ($this->field($conference, 'license')) {
			$data['license_none'] = $request->license_none == 'Y' ? 'Y' : 'N';
			$data['license_number'] = trim((string) $request->license_number);
		}
		if ($this->field($conference, 'company')) {
			$data['company'] = trim((string) $request->company);
		}
		if ($this->field($conference, 'email')) {
			$data['email'] = trim((string) $request->email);
		}
		if ($this->field($conference, 'phone')) {
			$data['phone'] = $this->phone($request);
		}
		if ($this->field($conference, 'lunch')) {
			$data['lunch'] = $request->lunch;
		}
		if ($this->field($conference, 'payment')) {
			$data['payment_method'] = $method;
			$data['depositor'] = $method == $bank ? trim((string) $request->depositor) : null;
			$data['deposit_due'] = $method == $bank ? $request->deposit_due : null;
		}

		return $data;
	}

	private function checkAdmin(Request $request, Conference $conference, ?ConferenceRegistration $entry): ?array
	{
		if ($fail = $this->checkAdminFields($conference, $request, $entry)) {
			return $fail;
		}

		return $this->checkAdminPay($request);
	}

	private function checkAdminFields(Conference $conference, Request $request, ?ConferenceRegistration $entry): ?array
	{
		$config = getConfig('conference');
		if ($fail = $this->checkAdminGroup($conference, $request, $config)) {
			return $fail;
		}
		if ($fail = $this->checkAdminUid($conference, $request, $entry)) {
			return $fail;
		}
		if (trim((string) $request->name_kr) == '') {
			return $this->buildAlert('이름을 입력해주세요.', ['focus' => '#name_kr']);
		}
		if ($this->field($conference, 'license') && $request->license_none != 'Y' && trim((string) $request->license_number) == '') {
			return $this->buildAlert('의사면허번호를 입력해주세요.', ['focus' => '#license_number']);
		}
		if ($this->field($conference, 'company') && trim((string) $request->company) == '') {
			return $this->buildAlert('소속을 입력해주세요.', ['focus' => '#company']);
		}
		if ($fail = $this->checkAdminContact($conference, $request, $entry)) {
			return $fail;
		}
		if ($this->field($conference, 'lunch') && !isset($config['lunch'][$request->lunch])) {
			return $this->buildAlert('점심식사 참석 여부를 선택해주세요.', ['focus' => 'input[name="lunch"]']);
		}

		return null;
	}

	private function checkAdminGroup(Conference $conference, Request $request, array $config): ?array
	{
		if (!$this->field($conference, 'group')) {
			return null;
		}
		if (trim((string) $request->group) == '') {
			return $this->buildAlert('구분을 선택해주세요.', ['focus' => 'input[name="group"]']);
		}

		$price = $config['price'][(string) $request->category] ?? null;
		if (!$price || ($price['group'] ?? '') != $request->group) {
			return $this->buildAlert('등록 구분을 선택해주세요.', ['focus' => 'input[name="category"]']);
		}

		return null;
	}

	private function checkAdminUid(Conference $conference, Request $request, ?ConferenceRegistration $entry): ?array
	{
		if (!$this->field($conference, 'member_auth') || $request->group != Conference::code('member')) {
			return null;
		}

		$uid = trim((string) $request->uid);
		if ($uid == '') {
			return $this->buildAlert('회원 아이디를 입력해주세요.', ['focus' => '#uid']);
		}
		if ($request->uid_checked != 'Y') {
			return $this->buildAlert('회원 아이디 중복확인을 해주세요.', ['focus' => '#uid']);
		}
		if (!User::where('uid', $uid)->exists()) {
			return $this->buildAlert('회원 아이디를 확인해주세요.', ['focus' => '#uid']);
		}
		if ($this->taken($conference, $entry, 'uid', $uid)) {
			return $this->buildAlert('동일한 정보로 등록 된 내역이 있습니다.', ['focus' => '#uid']);
		}

		return null;
	}

	private function checkAdminContact(Conference $conference, Request $request, ?ConferenceRegistration $entry): ?array
	{
		if ($this->field($conference, 'email')) {
			if (!filter_var((string) $request->email, FILTER_VALIDATE_EMAIL)) {
				return $this->buildAlert('이메일을 확인해주세요.', ['focus' => '#email']);
			}
			if ($this->taken($conference, $entry, 'email', trim((string) $request->email))) {
				return $this->buildAlert("동일한 정보로 등록된 내역이 있습니다.\n입력 정보를 다시 확인해 주세요.", ['focus' => '#email']);
			}
		}
		if ($this->field($conference, 'phone')) {
			if ($this->phone($request) == '') {
				return $this->buildAlert('휴대폰 번호를 확인해주세요.', ['focus' => '#phone']);
			}
			if ($this->taken($conference, $entry, 'phone', $this->phone($request))) {
				return $this->buildAlert("동일한 정보로 등록된 내역이 있습니다.\n입력 정보를 다시 확인해 주세요.", ['focus' => '#phone']);
			}
		}

		return null;
	}

	private function checkAdminPay(Request $request): ?array
	{
		$config = getConfig('conference');
		if ($request->payment_method == Conference::code('free')) {
			return null;
		}
		$amount = max(0, (int) preg_replace('/[^0-9]/', '', (string) $request->amount));
		if ($amount < 1) {
			if (!isset($config['payment_status'][$request->payment_status])) {
				return $this->buildAlert('결제상태를 선택해주세요.', ['focus' => '#payment_status']);
			}

			return null;
		}
		if (!in_array($request->payment_method, ConferenceRegistration::payableMethods(), true)) {
			return $this->buildAlert('결제 방법을 선택해주세요.', ['focus' => 'input[name="payment_method"]']);
		}
		if ($request->payment_method == Conference::code('bank') && trim((string) $request->depositor) == '') {
			return $this->buildAlert('입금자명을 입력해주세요.', ['focus' => '#depositor']);
		}
		if ($request->payment_method == Conference::code('bank') && !preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) $request->deposit_due)) {
			return $this->buildAlert('입금 예정일을 입력해주세요.', ['focus' => '#deposit_due']);
		}
		if (!isset($config['payment_status'][$request->payment_status])) {
			return $this->buildAlert('결제상태를 선택해주세요.', ['focus' => '#payment_status']);
		}

		return null;
	}

	private function applyMember(Request $request): void
	{
		$uid = trim((string) $request->uid);
		$user = $request->group == Conference::code('member') && $uid != '' ? User::where('uid', $uid)->first() : null;
		$request->merge([
			'certified_yn' => $user ? 'Y' : 'N',
			'user_sid' => $user ? $user->sid : null,
			'uid' => $user ? $user->uid : null,
		]);
	}

	private function adminPayData(Request $request): array
	{
		$paid = getConfig('conference')['paid_status'];
		if ($request->payment_method == Conference::code('free')) {
			return [
				'amount' => 0,
				'payment_method' => Conference::code('free'),
				'payment_status' => Conference::code('free'),
				'paid_at' => now(),
				'depositor' => null,
				'deposit_due' => null,
			];
		}

		$data = [
			'amount' => max(0, (int) preg_replace('/[^0-9]/', '', (string) $request->amount)),
			'payment_method' => $request->payment_method,
			'payment_status' => $request->payment_status,
			'paid_at' => in_array($request->payment_status, $paid, true) ? now() : null,
		];
		if ($request->payment_method != Conference::code('bank')) {
			$data['depositor'] = null;
			$data['deposit_due'] = null;
		}

		return $data;
	}

	private function taken(Conference $conference, ?ConferenceRegistration $entry, string $column, string $value): bool
	{
		$query = ConferenceRegistration::where([
			'conference_sid' => $conference->sid,
			'submit_status' => Conference::code('submitted'),
		])->exceptCancelled();

		if ($entry && $entry->sid) {
			$query->where('sid', '!=', $entry->sid);
		}
		if ($column == 'phone') {
			return $query->matchingPhone($value)->exists();
		}

		return $query->where($column, $value)->exists();
	}

	private function phone(Request $request): string
	{
		$phone = trim((string) $request->phone);
		if (!preg_match('/^[0-9]{2,4}-[0-9]{3,4}-[0-9]{4}$/', $phone)) {
			return '';
		}

		return $phone;
	}

	private function field(Conference $conference, string $key): bool
	{
		return !empty($conference->registrationFields()[$key]);
	}
}
