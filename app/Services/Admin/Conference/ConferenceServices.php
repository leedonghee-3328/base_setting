<?php

namespace App\Services\Admin\Conference;

use App\Exports\ConferenceEntryExcel;
use App\Models\Conference;
use App\Models\ConferenceEntry;
use App\Services\AppServices;
use App\Services\CommonServices;
use Illuminate\Http\Request;

class ConferenceServices extends AppServices
{
	// 학술대회 목록
	public function indexService(Request $request)
	{
		$liPage = $this->pageSize($request);
		$query = Conference::withCount([
			'entries as reg_count' => function ($query) {
				$query->where('kind', 'R');
			},
			'entries as abs_count' => function ($query) {
				$query->where('kind', 'A');
			},
		])->orderByDesc('sid');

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
		];
	}

	// 접수 목록
	public function entryService(Request $request)
	{
		$conference = $this->conference($request->sid);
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
			$prefix = $kind == 'A' ? 'workshop_abs_' : 'workshop_reg_';

			return (new CommonServices())->excelDownload(new ConferenceEntryExcel([
				'collection' => $query->orderByDesc('sid')->get(),
				'config' => $config,
				'total' => (clone $query)->count(),
			]), $prefix . date('Y-m-d'));
		}

		$liPage = $this->pageSize($request);
		$list = (clone $query)->orderByDesc('sid')->paginate($liPage)->appends($request->query());

		return [
			'conference' => $conference,
			'kind' => $request->kind == 'abs' ? 'abs' : 'reg',
			'list' => setListSeq($list),
			'li_page' => $liPage,
			'stats' => $this->buildStats(clone $query),
		];
	}

	// 접수 메모 화면
	public function memoService(Request $request)
	{
		$entry = $this->entry($request->sid, $request->entry);
		if (!is_object($entry)) {
			return $entry;
		}

		return [
			'conference' => $entry->conference,
			'entry' => $entry,
		];
	}

	public function dataAction(Request $request)
	{
		switch ($request->case) {
			case 'save':
				return $this->save($request);
			case 'delete':
				return $this->delete($request);
			case 'entry-status':
				return $this->entryStatus($request);
			case 'entry-delete':
				return $this->entryDelete($request);
			case 'entry-memo':
				return $this->entryMemo($request);
			default:
				return notFoundRedirect();
		}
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

			$conference->setByData([
				'code' => $code,
				'name' => $name,
				'event_start' => $this->dateValue($request->event_start),
				'event_end' => $this->dateValue($request->event_end),
				'place' => $this->blank($request->place),
				'reg_start' => $this->dateValue($request->reg_start),
				'reg_end' => $this->dateValue($request->reg_end),
				'reg_grace_yn' => $request->reg_grace_yn,
				'reg_grace_start' => $this->dateValue($request->reg_grace_start),
				'reg_grace_end' => $this->dateValue($request->reg_grace_end),
				'abs_yn' => $request->abs_yn,
				'abs_start' => $this->dateValue($request->abs_start),
				'abs_end' => $this->dateValue($request->abs_end),
				'abs_grace_yn' => $request->abs_grace_yn,
				'abs_grace_start' => $this->dateValue($request->abs_grace_start),
				'abs_grace_end' => $this->dateValue($request->abs_grace_end),
				'admin_only' => $request->admin_only,
			]);
			$conference->save();

			$message = $isNew ? '등록이 완료 되었습니다.' : '수정이 완료 되었습니다.';

			return $this->buildAlertClose($message, true);
		});
	}

	// 학술대회 삭제
	private function delete(Request $request)
	{
		$conference = Conference::find($request->sid);
		if (!$conference) {
			return $this->buildAlert('정보를 찾을 수 없습니다.');
		}

		return $this->runTransaction('학술대회 삭제', function () use ($conference) {
			$conference->entries()->delete();
			$conference->delete();

			return $this->buildAlertReload('삭제되었습니다.');
		});
	}

	// 접수 결제상태 변경
	private function entryStatus(Request $request)
	{
		$entry = ConferenceEntry::find($request->sid);
		$status = (string) $request->value;
		$config = getConfig('conference');

		if (!$entry || !isset($config['payment_status'][$status])) {
			return $this->buildAlert('정보를 찾을 수 없습니다.');
		}

		return $this->runTransaction('학술대회 결제상태 변경', function () use ($entry, $status, $config) {
			$entry->payment_status = $status;
			$entry->paid_at = in_array($status, $config['paid_status'], true) ? now() : null;
			$entry->save();

			return $this->returnJsonData('location', $this->ajaxActionLocation('reload'));
		});
	}

	// 접수 삭제
	private function entryDelete(Request $request)
	{
		$entry = ConferenceEntry::find($request->sid);
		if (!$entry) {
			return $this->buildAlert('정보를 찾을 수 없습니다.');
		}

		return $this->runTransaction('학술대회 접수 삭제', function () use ($entry) {
			$entry->delete();

			return $this->buildAlertReload('삭제되었습니다.');
		});
	}

	// 접수 메모 저장
	private function entryMemo(Request $request)
	{
		$entry = ConferenceEntry::where([
			'sid' => $request->entry,
			'conference_sid' => $request->sid,
		])->first();

		if (!$entry) {
			return $this->buildAlert('정보를 찾을 수 없습니다.');
		}

		return $this->runTransaction('학술대회 메모 저장', function () use ($entry, $request) {
			$entry->memo = $this->blank($request->memo);
			$entry->save();

			return $this->buildAlert('저장되었습니다.', ['parentsReload' => true]);
		});
	}

	// 접수 검색
	private function entryQuery(Conference $conference, string $kind, Request $request)
	{
		$query = $conference->entries()->where('kind', $kind);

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

		return $query;
	}

	// 접수 집계
	private function buildStats($query): array
	{
		$config = getConfig('conference');
		$rows = $query->get(['member_type', 'category', 'payment_status', 'amount']);
		$memberDetail = [];

		foreach ($config['member_category'] as $code) {
			$memberDetail[$code] = $rows->where('member_type', 'M')->where('category', $code)->count();
		}

		return [
			'paid' => (int) $rows->whereIn('payment_status', $config['paid_status'])->sum('amount'),
			'unpaid' => (int) $rows->where('payment_status', 'N')->sum('amount'),
			'cancel' => (int) $rows->where('payment_status', 'C')->sum('amount'),
			'member' => $rows->where('member_type', 'M')->count(),
			'member_detail' => $memberDetail,
			'nonmember' => $rows->where('member_type', 'N')->count(),
			'student' => $rows->whereIn('member_type', ['S', 'D'])->count(),
		];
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

	// 학술대회 조회
	private function conference($sid)
	{
		$conference = Conference::find($sid);

		return $conference ?: notFoundRedirect();
	}

	// 접수 조회
	private function entry($conferenceSid, $entrySid)
	{
		$entry = ConferenceEntry::with('conference')->where([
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

	// 목록 개수
	private function pageSize(Request $request): int
	{
		$size = (int) $request->li_page;

		return in_array($size, getConfig('conference')['page_size'], true) ? $size : 20;
	}

	// 날짜 값
	private function dateValue($value): ?string
	{
		$value = trim((string) $value);

		return $value == '' ? null : $value;
	}

	// 빈 값 처리
	private function blank($value): ?string
	{
		$value = trim((string) $value);

		return $value == '' ? null : $value;
	}
}
