<?php

namespace App\Services\Conference;

use App\Models\Conference;
use App\Models\ConferenceAbstract;
use App\Services\MailRealSendServices;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class AbstractWriteServices extends EventServices
{
	public function preview(Request $request, Conference $conference, ?ConferenceAbstract $entry)
	{
		if ($fail = $this->guard($conference, $entry)) {
			return $fail;
		}
		if ($fail = $this->check($request, false)) {
			return $fail;
		}

		$saved = $this->store($request, $conference, $entry, false);
		if (!($saved instanceof ConferenceAbstract)) {
			return $saved;
		}

		$this->rememberSlot($conference, $this->slot('abs', 'draft'), $saved->sid);

		return $this->returnJsonData('location', $this->ajaxActionLocation(
			'replace',
			route('event.abstract.preview', ['code' => $conference->code])
		));
	}

	public function finish(Request $request, Conference $conference, ?ConferenceAbstract $entry)
	{
		if (!$entry) {
			return $this->buildAlert('저장된 초록이 없습니다.');
		}
		if ($fail = $this->guard($conference, $entry)) {
			return $fail;
		}

		$wasSubmitted = $entry->submit_status == Conference::code('submitted');
		$saved = $this->runTransaction('사용자 - 초록 최종접수', function () use ($conference, $entry) {
			$locked = ConferenceAbstract::where('sid', $entry->sid)->lockForUpdate()->first();
			if (!$locked) {
				return $this->buildAlert('저장된 초록이 없습니다.');
			}
			if (empty($locked->receipt_no)) {
				$locked->receipt_no = $conference->nextReceipt($this->kind('abs'));
			}
			$locked->submit_status = Conference::code('submitted');
			$locked->save();

			return $locked;
		});

		if (!($saved instanceof ConferenceAbstract)) {
			return $saved;
		}
		if (!$wasSubmitted) {
			$this->sendMail($conference, $saved);
		}

		$url = $wasSubmitted
			? route('event.abstract.preview', ['code' => $conference->code])
			: route('event.abstract.complete', ['code' => $conference->code]);

		return $this->buildAlertReplace(
			$wasSubmitted ? '수정이 완료 되었습니다.' : '초록 접수가 완료 되었습니다.',
			$url
		);
	}

	public function update(Request $request, Conference $conference, ?ConferenceAbstract $entry)
	{
		if (!$entry || $entry->submit_status != Conference::code('submitted')) {
			return $this->buildAlert('저장된 초록이 없습니다.');
		}
		if ($fail = $this->guard($conference, $entry)) {
			return $fail;
		}
		if ($fail = $this->check($request, false, true)) {
			return $fail;
		}

		$saved = $this->store($request, $conference, $entry, false);
		if (!($saved instanceof ConferenceAbstract)) {
			return $saved;
		}

		return $this->buildAlertReplace(
			'수정 되었습니다.',
			route('event.abstract.search', ['code' => $conference->code])
		);
	}

	public function adminSave(Request $request)
	{
		$entry = ConferenceAbstract::where([
			'sid' => $request->entry,
			'conference_sid' => $request->sid,
		])->first();
		if (!$entry) {
			return $this->buildAlert('정보를 찾을 수 없습니다.');
		}
		if ($fail = $this->check($request, true)) {
			return $fail;
		}

		$conference = $entry->conference;
		$saved = $this->store($request, $conference, $entry, true);
		if (!($saved instanceof ConferenceAbstract)) {
			return $saved;
		}

		return $this->buildAlertClose('저장되었습니다.');
	}

	private function guard(Conference $conference, ?ConferenceAbstract $entry)
	{
		if ($this->frontBlocked($conference)) {
			return $this->buildAlert('관리자만 접근할 수 있습니다.');
		}
		if ($this->staffPreview($conference)) {
			return null;
		}
		if ($conference->abstractPhase() == 'off' || !$this->canEdit($conference, $entry)) {
			return $this->buildAlert('초록 접수 기간이 아닙니다.');
		}

		return null;
	}

	private function store(Request $request, Conference $conference, ?ConferenceAbstract $entry, bool $admin)
	{
		$payload = $this->payload($request);
		$subject = '사용자 - 초록 임시저장';
		if ($admin) {
			$subject = '관리자 - 초록 수정';
		} elseif ($entry && $entry->submit_status == Conference::code('submitted')) {
			$subject = '사용자 - 초록 수정';
		}

		return $this->runTransaction($subject, function () use ($conference, $entry, $payload, $admin) {
			$row = $entry
				? ConferenceAbstract::where('sid', $entry->sid)->lockForUpdate()->first()
				: new ConferenceAbstract();
			if (!$row) {
				return $this->buildAlert('저장된 초록이 없습니다.');
			}
			$row->setByData(array_merge($payload, [
				'conference_sid' => $conference->sid,
			]));
			if ($row->submit_status != Conference::code('submitted')) {
				$row->submit_status = Conference::code('draft');
				if (empty($row->receipt_no) && !$admin) {
					$row->receipt_no = $conference->nextReceipt($this->kind('abs'));
				}
			}
			$row->save();

			return $row;
		});
	}

	private function check(Request $request, bool $admin, bool $revise = false): ?array
	{
		if ($fail = $this->checkPresent($request)) {
			return $fail;
		}
		if ($fail = $this->checkPassword($request, $admin)) {
			return $fail;
		}
		if ($fail = $this->checkPerson($request, 'presenter', '발표자')) {
			return $fail;
		}
		if ($fail = $this->checkPerson($request, 'corresponding', '교신저자')) {
			return $fail;
		}
		if ($fail = $this->checkAffiliations($request)) {
			return $fail;
		}
		if ($fail = $this->checkAuthors($request)) {
			return $fail;
		}
		if ($fail = $this->checkSubject($request)) {
			return $fail;
		}
		if ($fail = $this->checkBody($request)) {
			return $fail;
		}
		if (!$admin && !$revise && $request->privacy != 'Y') {
			return $this->deny('개인정보 수집 및 활용에 동의해주세요.', '#privacy');
		}
		if (!$admin && !$revise && ($fail = $this->checkCaptcha($request->captcha_input))) {
			return $fail;
		}

		return null;
	}

	private function deny(string $msg, string $focus): array
	{
		return $this->buildAlert($msg, ['focus' => $focus]);
	}

	private function checkPresent(Request $request): ?array
	{
		if (!isset(getConfig('conference')['present_type'][$request->present_type])) {
			return $this->deny('발표구분을 선택해주세요.', 'input[name="present_type"]');
		}

		return null;
	}

	// 사용자는 접수와 수정 모두 비밀번호를 다시 입력한다. 관리자가 비우면 기존 비밀번호를 유지한다.
	private function checkPassword(Request $request, bool $admin): ?array
	{
		$password = (string) $request->password;
		if ($admin && $password == '') {
			return null;
		}
		if (!ConferenceAbstract::validPassword($password)) {
			return $this->deny(getConfig('conference')['password']['message'], '#password');
		}

		return null;
	}

	private function checkSubject(Request $request): ?array
	{
		if (trim((string) $request->subject) == '') {
			return $this->deny('초록제목을 입력해주세요.', '#subject');
		}

		return null;
	}

	private function checkPerson(Request $request, string $key, string $label): ?array
	{
		if (trim((string) $request->input($key . '_name')) == '') {
			return $this->deny($label . ' 성명을 입력해주세요.', '#' . $key . '_name');
		}
		if (trim((string) $request->input($key . '_org')) == '') {
			return $this->deny($label . ' 소속을 입력해주세요.', '#' . $key . '_org');
		}
		if (!filter_var((string) $request->input($key . '_email'), FILTER_VALIDATE_EMAIL)) {
			return $this->deny($label . ' 이메일을 확인해주세요.', '#' . $key . '_email');
		}
		$phone = trim((string) $request->input($key . '_phone'));
		if ($phone == '') {
			return $this->deny($label . ' 휴대폰 번호를 입력해주세요.', '#' . $key . '_phone');
		}
		if ($this->phone($request, $key) == '') {
			return $this->deny($label . ' 휴대폰 번호를 확인해주세요.', '#' . $key . '_phone');
		}

		return null;
	}

	private function checkAffiliations(Request $request): ?array
	{
		$rows = $this->rows($request->input('affiliations'));
		$max = (int) getConfig('conference')['person_max'];
		if (count($rows) < 1 || count($rows) > $max) {
			return $this->deny('소속은 1개 이상 ' . $max . '개 이하로 입력해주세요.', '#aff-count');
		}
		foreach ($rows as $index => $row) {
			$base = '#aff-body tr:eq(' . $index . ') ';
			if ($row['affiliation'] == '') {
				return $this->deny('소속을 입력해주세요.', $base . '.aff');
			}
			if ($row['department'] == '') {
				return $this->deny('소속을 입력해주세요.', $base . '.dept');
			}
		}

		return null;
	}

	private function checkAuthors(Request $request): ?array
	{
		$rows = $this->rows($request->input('authors'));
		$max = (int) getConfig('conference')['person_max'];
		if (count($rows) < 1 || count($rows) > $max) {
			return $this->deny('저자는 1명 이상 ' . $max . '명 이하로 입력해주세요.', '#author-count');
		}

		$presenter = 0;
		foreach ($rows as $index => $row) {
			if ($fail = $this->checkAuthorName($row, $index)) {
				return $fail;
			}
			if ($row['presenter'] == 'Y') {
				$presenter++;
			}
		}
		if ($presenter != 1) {
			return $this->deny('Presenter는 1명 선택해주세요.', '#author-body input[name="presenter_pick"]');
		}

		$limit = count($this->rows($request->input('affiliations')));
		foreach ($rows as $index => $row) {
			if ($fail = $this->checkAuthorAff($row, $index, $limit)) {
				return $fail;
			}
		}

		return null;
	}

	private function checkAuthorName(array $row, int $index): ?array
	{
		$base = '#author-body tr:eq(' . $index . ') ';
		if ($row['first'] == '') {
			return $this->deny('저자 이름을 입력해주세요.', $base . '.first');
		}
		if ($row['last'] == '') {
			return $this->deny('저자 이름을 입력해주세요.', $base . '.last');
		}

		return null;
	}

	private function checkAuthorAff(array $row, int $index, int $limit): ?array
	{
		$base = '#author-body tr:eq(' . $index . ') ';
		if (!$this->validAff($row['aff1'], $limit)) {
			return $this->deny('저자 소속을 확인해주세요.', $base . '.aff1');
		}
		if ($row['aff2'] != '' && !$this->validAff($row['aff2'], $limit)) {
			return $this->deny('저자 소속을 확인해주세요.', $base . '.aff2');
		}
		if ($row['aff2'] != '' && $row['aff1'] == $row['aff2']) {
			return $this->deny('저자 소속은 서로 다른 번호를 선택해주세요.', $base . '.aff2');
		}

		return null;
	}

	private function checkBody(Request $request): ?array
	{
		$config = getConfig('conference');
		$sum = 0;
		foreach ($config['content_section'] as $no => $label) {
			$html = (string) $request->input('content' . $no);
			if (trim(ConferenceAbstract::plainText($html)) == '') {
				return $this->deny($label . ' 항목을 입력해주세요.', '#content' . $no . '-field');
			}
			$sum += ConferenceAbstract::plainLength($html);
		}
		if ($sum > (int) $config['content_max']) {
			return $this->deny('초록 본문은 ' . $config['content_max'] . '자 이하로 입력해주세요.', '#content1-field');
		}

		return null;
	}

	private function payload(Request $request): array
	{
		$data = [
			'present_type' => $request->present_type,
			'subject' => trim((string) $request->subject),
			'affiliations' => $this->rows($request->input('affiliations')),
			'authors' => $this->rows($request->input('authors')),
			'password' => (string) $request->password,
		];
		foreach (['presenter', 'corresponding'] as $who) {
			$data[$who . '_name'] = trim((string) $request->input($who . '_name'));
			$data[$who . '_org'] = trim((string) $request->input($who . '_org'));
			$data[$who . '_email'] = trim((string) $request->input($who . '_email'));
			$data[$who . '_phone'] = $this->phone($request, $who);
		}
		foreach (array_keys(getConfig('conference')['content_section']) as $no) {
			$data['content' . $no] = (string) $request->input('content' . $no);
		}

		return $data;
	}

	private function rows($input): array
	{
		if (!is_array($input)) {
			return [];
		}

		$rows = [];
		$no = 1;
		foreach ($input as $row) {
			if (!is_array($row)) {
				continue;
			}
			$rows[] = [
				'no' => $no++,
				'affiliation' => trim((string) ($row['affiliation'] ?? '')),
				'department' => trim((string) ($row['department'] ?? '')),
				'first' => trim((string) ($row['first'] ?? '')),
				'last' => trim((string) ($row['last'] ?? '')),
				'presenter' => ($row['presenter'] ?? '') == 'Y' ? 'Y' : '',
				'aff1' => trim((string) ($row['aff1'] ?? '')),
				'aff2' => trim((string) ($row['aff2'] ?? '')),
			];
		}

		return $rows;
	}

	private function validAff(string $no, int $limit): bool
	{
		$no = (int) $no;

		return $no >= 1 && $no <= $limit;
	}

	private function phone(Request $request, string $prefix): string
	{
		$phone = trim((string) $request->input($prefix . '_phone'));
		if (!preg_match('/^[0-9]{2,4}-[0-9]{3,4}-[0-9]{4}$/', $phone)) {
			return '';
		}

		return $phone;
	}

	public function resend(ConferenceAbstract $entry, ?string $email = null): bool
	{
		$to = trim((string) ($email ?? ''));
		if ($to == '') {
			$to = trim((string) $entry->presenter_email);
		}

		return $this->sendMail($entry->conference, $entry, $to);
	}

	public function mailPreview(ConferenceAbstract $entry): array
	{
		return [
			'template' => 'template.mail-abstract-complete',
			'data' => [
				'conference' => $entry->conference,
				'entry' => $entry,
				'abstract' => $entry,
			],
		];
	}

	private function sendMail(Conference $conference, ConferenceAbstract $entry, ?string $email = null): bool
	{
		$to = trim((string) ($email ?? $entry->presenter_email));
		$result = (new MailRealSendServices())->sendTemplateMail(
			$entry->presenter_name ?? '',
			$to,
			'template.mail-abstract-complete',
			[
				'conference' => $conference,
				'entry' => $entry,
				'abstract' => $entry,
			],
			'abstract-ok',
			[
				'subject' => $conference->name . ' 초록 접수가 완료 되었습니다.',
				'sender_name' => getConfig('conference')['mail_sender_name'],
				'sender_email' => getConfig('conference')['mail_sender_email'],
			]
		);

		if ($result != 'suc') {
			Log::error('초록 접수 메일 발송 실패', ['sid' => $entry->sid]);

			return false;
		}

		return true;
	}
}
