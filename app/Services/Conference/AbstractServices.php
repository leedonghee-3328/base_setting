<?php

namespace App\Services\Conference;

use App\Models\Conference;
use App\Models\ConferenceAbstract;
use App\Services\CommonServices;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AbstractServices extends EventServices
{
	public function guideService(Request $request)
	{
		$conference = $this->conference((string) $request->code);
		if (!is_object($conference)) {
			return $conference;
		}
		if ($conference->abs_yn != 'Y') {
			return notFoundRedirect();
		}

		return $this->base($conference, '초록접수 안내', 'guide');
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
		$entry = $this->formEntry($request, $conference);
		if ($conference->abstractPhase() == 'off' && !$this->staffPreview($conference)) {
			return notFoundRedirect();
		}
		if ($conference->abstractPhase() != 'off' && !$this->canEdit($conference, $entry) && !$this->staffPreview($conference)) {
			setFlashData(['msg' => '초록 접수 기간이 아닙니다.']);

			return redirect()->route('event.abstract', ['code' => $conference->code]);
		}

		$detail = $entry ?: new ConferenceAbstract();
		$revise = $request->edit == 'lookup' && $entry && $entry->submit_status == Conference::code('submitted');
		$data = $this->base(
			$conference,
			$revise ? '초록접수 조회 및 수정' : '초록접수',
			$revise ? 'search' : 'form'
		);
		$data['entry'] = $entry;
		$data['abstract'] = $detail;
		$data['revise'] = $revise;
		if (!$revise) {
			$data['captcha'] = (new CommonServices())->captchaMakeService();
		}
		$data['affiliations'] = $detail->affiliations ?: [ConferenceAbstract::blankAffiliation()];
		$data['authors'] = $detail->authors ?: [ConferenceAbstract::blankAuthor()];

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
			setFlashData(['msg' => '저장된 초록이 없습니다.']);

			return redirect()->route('event.abstract', ['code' => $conference->code]);
		}

		return $this->show($conference, $entry, '초록접수', 'form');
	}

	public function searchService(Request $request)
	{
		$conference = $this->conference((string) $request->code);
		if (!is_object($conference)) {
			return $conference;
		}
		if ($conference->abs_yn != 'Y') {
			return notFoundRedirect();
		}

		return $this->base($conference, '초록접수 조회 및 수정', 'search');
	}

	public function resultService(Request $request)
	{
		$conference = $this->conference((string) $request->code);
		if (!is_object($conference)) {
			return $conference;
		}

		$entry = $this->lookup($conference);
		if (!$entry || $entry->submit_status != Conference::code('submitted')) {
			setFlashData(['msg' => "입력하신 정보로 접수 된 내역이 없습니다.\n초록접수 시 입력하신 신청자 정보를 다시 확인해 주세요."]);

			return redirect()->route('event.abstract.search', ['code' => $conference->code]);
		}

		$data = $this->show($conference, $entry, '초록접수 조회 및 수정', 'search');
		$data['lookup'] = true;

		return $data;
	}

	public function completeService(Request $request)
	{
		$conference = $this->conference((string) $request->code);
		if (!is_object($conference)) {
			return $conference;
		}

		$entry = $this->draft($conference);
		if (!$entry || $entry->submit_status != Conference::code('submitted')) {
			return redirect()->route('event.abstract', ['code' => $conference->code]);
		}

		return $this->show($conference, $entry, '초록접수', 'form');
	}

	public function dataAction(Request $request)
	{
		$conference = $this->conference((string) $request->code);
		if (!is_object($conference)) {
			return $conference;
		}

		$write = new AbstractWriteServices();

		return match ($request->case) {
			'preview' => $write->preview($request, $conference, $this->previewTarget($request, $conference)),
			'update' => $write->update($request, $conference, $this->lookup($conference)),
			'finish' => $write->finish($request, $conference, $this->draft($conference)),
			'search' => $this->search($request, $conference),
			default => notFoundRedirect(),
		};
	}

	public function adminFormService(Request $request)
	{
		$conference = Conference::where('code', trim((string) $request->code))->first();
		if (!$conference) {
			return notFoundRedirect();
		}

		$entry = ConferenceAbstract::with('conference')->where([
			'sid' => $request->entry,
			'conference_sid' => $conference->sid,
		])->first();
		if (!$entry || !$entry->conference) {
			return notFoundRedirect();
		}

		return [
			'conference' => $entry->conference,
			'entry' => $entry,
			'abstract' => $entry,
			'config' => getConfig('conference'),
			'affiliations' => $entry->affiliations ?: [ConferenceAbstract::blankAffiliation()],
			'authors' => $entry->authors ?: [ConferenceAbstract::blankAuthor()],
			'isAdmin' => true,
		];
	}

	private function formEntry(Request $request, Conference $conference): ?ConferenceAbstract
	{
		if ($request->edit == 'lookup') {
			return $this->lookup($conference);
		}
		if ($request->edit != 'draft') {
			return null;
		}

		// 저장된 비밀번호는 화면을 열 때 지우지 않는다.
		// 입력란은 비어 있고, 사용자가 저장할 때 새 비밀번호를 다시 입력한다.
		return $this->draft($conference);
	}

	private function previewTarget(Request $request, Conference $conference): ?ConferenceAbstract
	{
		$posted = (int) $request->entry;
		$draft = $this->draft($conference);
		if ($posted > 0 && $draft && (int) $draft->sid == $posted) {
			return $draft;
		}

		return null;
	}

	private function draft(Conference $conference): ?ConferenceAbstract
	{
		return $this->slotRow($conference, $this->slot('abs', 'draft'));
	}

	private function lookup(Conference $conference): ?ConferenceAbstract
	{
		return $this->slotRow($conference, $this->slot('abs', 'lookup'));
	}

	private function slotRow(Conference $conference, string $slot): ?ConferenceAbstract
	{
		$sid = $this->slotSid($conference, $slot);
		if ($sid < 1) {
			return null;
		}

		return ConferenceAbstract::where([
			'sid' => $sid,
			'conference_sid' => $conference->sid,
		])->first();
	}

	private function search(Request $request, Conference $conference)
	{
		$number = (string) $request->receipt_no;
		$password = (string) $request->password;
		$miss = "입력하신 정보로 접수 된 내역이 없습니다.\n초록접수 시 입력하신 신청자 정보를 다시 확인해 주세요.";

		if ($number == '' || $password == '' || preg_match('/\s/', $number . $password)) {
			return $this->buildAlert($miss);
		}

		$entry = ConferenceAbstract::where([
			'conference_sid' => $conference->sid,
			'receipt_no' => $number,
		])->whereIn('submit_status', [
			Conference::code('submitted'),
			Conference::code('draft'),
		])->first();

		if (!$entry || !Hash::check($password, (string) $entry->password)) {
			return $this->buildAlert($miss);
		}

		if ($entry->submit_status == Conference::code('draft')) {
			$this->rememberSlot($conference, $this->slot('abs', 'draft'), $entry->sid);

			return $this->returnJsonData('location', $this->ajaxActionLocation(
				'replace',
				route('event.abstract.preview', ['code' => $conference->code])
			));
		}

		$this->rememberSlot($conference, $this->slot('abs', 'lookup'), $entry->sid);

		return $this->returnJsonData('location', $this->ajaxActionLocation(
			'replace',
			route('event.abstract.result', ['code' => $conference->code])
		));
	}

	private function show(Conference $conference, ConferenceAbstract $entry, string $title, string $sub = 'form'): array
	{
		$data = $this->base($conference, $title, $sub);
		$data['entry'] = $entry;
		$data['abstract'] = $entry;
		$data['canEdit'] = $this->canEdit($conference, $entry);

		return $data;
	}

	private function base(Conference $conference, string $title, string $sub = 'guide'): array
	{
		$data = $this->shell($conference, $title, 'abstract', $sub);
		$data['config'] = getConfig('conference');
		$data['phase'] = $conference->abstractPhase();
		$data['staff'] = $this->staffPreview($conference);
		$data['open'] = $data['phase'] == 'open';
		$data['deadline'] = $conference->deadlineText($conference->abs_end);
		$data['deadlineParts'] = $conference->deadlineParts($conference->abs_end);
		$data['deadlineLabel'] = '초록접수 마감일';

		return $data;
	}
}
