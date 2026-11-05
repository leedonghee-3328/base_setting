<?php

namespace App\Services\Admin\Mail;

use App\Exports\MailAddressFailExcel;
use App\Models\MailAddress;
use App\Models\MailAddressDetail;
use App\Services\AppServices;
use App\Services\CommonServices;
use Illuminate\Http\Request;

/**
 * Class MailAddressServices
 * @package App\Services
 */
class MailAddressServices extends AppServices
{
	// 주소록 목록
	public function indexService(Request $request)
	{
		$query = MailAddress::withCount('list')->orderByDesc('sid');

		if ($request->field == 'title' && $request->filled('keyword')) {
			$query->where('title', 'LIKE', '%' . trim((string) $request->keyword) . '%');
		}

		$list = $query->paginate(10)->appends($request->query());
		$this->data['list'] = setListSeq($list);

		return $this->data;
	}

	// 주소록 등록·수정 화면
	public function upsertService(Request $request)
	{
		$sid = $request->sid;
		$this->data['address'] = empty($sid) ? new MailAddress() : MailAddress::findOrFail($sid);

		return $this->data;
	}

	// 주소 목록
	public function detailService(Request $request)
	{
		$this->data['address'] = MailAddress::findOrFail($request->ma_sid);

		$query = $this->data['address']->list()->orderByDesc('sid');

		$field = $request->field ?: 'name';
		if (in_array($field, ['name', 'email', 'mobile'], true) && $request->filled('keyword')) {
			$query->where($field, 'LIKE', '%' . trim((string) $request->keyword) . '%');
		}

		$list = $query->paginate(10)->appends($request->query());
		$this->data['list'] = setListSeq($list);

		return $this->data;
	}

	// 주소 등록·수정 화면
	public function detailUpsertService(Request $request)
	{
		$sid = $request->sid;

		$this->data['addressDetail'] = empty($sid)
			? null
			: MailAddressDetail::findOrFail($sid);
		$this->data['users'] = collect();
		$this->data['registeredEmails'] = [];

		if ($request->type == 'search') {
			$this->data['registeredEmails'] = MailAddressDetail::where('ma_sid', $request->ma_sid)
				->pluck('email')
				->map(function ($email) {
					return mb_strtolower(trim((string) $email));
				})
				->all();

			if ($request->filled('keyword')) {
				$field = $request->field == 'email' ? 'email' : 'name_kr';
				$this->data['users'] = \App\Models\User::activeMember()
					->where($field, 'LIKE', '%' . trim((string) $request->keyword) . '%')
					->orderByDesc('sid')
					->limit(30)
					->get();
			}
		}

		return $this->data;
	}

	public function dataAction(Request $request)
	{
		switch ($request->case) {
			case 'address-create':
				return $this->addressCreateService($request);

			case 'address-update':
				return $this->addressUpdateService($request);

			case 'address-delete':
				return $this->addressDeleteService($request);

			case 'collective-create':
				return $this->collectiveCreateService($request);

			case 'individual-create':
				return $this->individualCreateService($request);

			case 'individual-update':
				return $this->individualUpdateService($request);

			case 'addressDetail-delete':
				return $this->addressDetailDeleteService($request);

			case 'member-create':
				return $this->memberCreateService($request);

			default:
				return notFoundRedirect();
		}
	}

	// 주소록 등록
	private function addressCreateService(Request $request)
	{
		$this->transaction();

		try {
			$address = (new MailAddress());
			$address->setByData($request);
			$address->save();

			$this->dbCommit('관리자 메일 주소록 생성');

			return $this->returnJsonData('alert', [
				'case' => true,
				'msg' => "등록 되었습니다.",
				'winClose' => $this->ajaxActionWinClose(true)
			]);
		} catch (\Exception $e) {
			return $this->dbRollback($e);
		}
	}

	// 주소록 수정
	private function addressUpdateService(Request $request)
	{
		$this->transaction();

		try {
			$address = MailAddress::findOrFail($request->sid);
			$address->setByData($request);
			$address->update();

			$this->dbCommit('관리자 메일 주소록 수정');

			return $this->returnJsonData('alert', [
				'case' => true,
				'msg' => "수정 되었습니다.",
				'winClose' => $this->ajaxActionWinClose(true)
			]);
		} catch (\Exception $e) {
			return $this->dbRollback($e);
		}
	}

	// 주소록 삭제
	private function addressDeleteService(Request $request)
	{
		$this->transaction();

		try {
			$address = MailAddress::findOrFail($request->sid);
			$address->delete();

			$this->dbCommit('관리자 메일 주소록 삭제');

			return $this->returnJsonData('alert', [
				'case' => true,
				'msg' => "삭제 되었습니다.",
				'location' => $this->ajaxActionLocation('reload')
			]);
		} catch (\Exception $e) {
			return $this->dbRollback($e);
		}
	}

	// 등록 실패 엑셀
	public function failExcelService(Request $request)
	{
		$rows = json_decode((string) $request->rows, true);
		$list = [];

		foreach (is_array($rows) ? $rows : [] as $row) {
			if (!is_array($row)) {
				continue;
			}

			$list[] = [
				trim((string) ($row['name'] ?? '')),
				trim((string) ($row['email'] ?? '')),
				trim((string) ($row['mobile'] ?? '')),
				trim((string) ($row['reason'] ?? '')),
			];
		}

		return (new CommonServices())->excelDownload(
			new MailAddressFailExcel($list),
			'주소록_등록실패_' . date('Y-m-d')
		);
	}

	// 주소 일괄 등록
	private function collectiveCreateService(Request $request)
	{
		$split = $this->collectiveRows($request);

		if (!empty($split['rows'])) {
			$saved = $this->saveCollectiveRows($split['rows']);
			if ($saved !== null) {
				return $saved;
			}
		}

		$savedCount = count($split['rows']);
		$failCount = count($split['fails']);
		$countMsg = "성공: {$savedCount}건 / 실패: {$failCount}건";

		if ($failCount > 0) {
			return $this->returnJsonData([
				'alert' => ['msg' => $countMsg],
				'failList' => $split['fails'],
				'savedCount' => $savedCount,
			], '');
		}

		return $this->returnJsonData('alert', [
			'case' => true,
			'msg' => "등록 되었습니다.\n{$countMsg}",
			'winClose' => $this->ajaxActionWinClose(true),
		]);
	}

	// 일괄 등록 저장
	private function saveCollectiveRows(array $rows)
	{
		$this->transaction();

		try {
			foreach ($rows as $data) {
				$addressDetail = new MailAddressDetail();
				$addressDetail->setByData($data);
				$addressDetail->save();
			}

			$this->dbCommit('관리자 - 주소록 일괄 등록');
		} catch (\Exception $e) {
			return $this->dbRollback($e);
		}

		return null;
	}

	// 일괄 등록 행 분리
	private function collectiveRows(Request $request)
	{
		$rows = [];
		$fails = [];
		$seen = [];

		foreach (json_decode($request->data) ?? [] as $data) {
			$item = $this->collectiveItem($request, $data);
			if ($item === null) {
				continue;
			}

			if (!$this->validCollectiveEmail($item['email'])) {
				$fails[] = $this->collectiveFail($item, '올바른 이메일 형식이 아닙니다.');
				continue;
			}

			if (isset($seen[$item['key']])) {
				$fails[] = $this->collectiveFail($item, '업로드 내 중복 이메일');
				continue;
			}

			if (MailAddressDetail::existsEmail($request->ma_sid, $item['email'])) {
				$fails[] = $this->collectiveFail($item, '이미 등록된 이메일');
				continue;
			}

			$seen[$item['key']] = true;
			$rows[] = $item['data'];
		}

		return ['rows' => $rows, 'fails' => $fails];
	}

	// 일괄 등록 한 건
	private function collectiveItem(Request $request, $data)
	{
		$name = trim((string) ($data->name ?? ''));
		$email = trim((string) ($data->email ?? ''));
		if ($name == '' || $email == '') {
			return null;
		}

		$data->ma_sid = $request->ma_sid;
		$data->name = $name;
		$data->email = $email;
		$data->mobile = trim((string) ($data->mobile ?? ''));

		return [
			'key' => mb_strtolower($email),
			'name' => $name,
			'email' => $email,
			'mobile' => $data->mobile,
			'data' => $data,
		];
	}

	// 이메일 형식 확인
	private function validCollectiveEmail($email)
	{
		return preg_match('/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/', $email) == 1;
	}

	// 일괄 등록 실패
	private function collectiveFail(array $item, $reason)
	{
		return [
			'name' => $item['name'],
			'email' => $item['email'],
			'mobile' => $item['mobile'],
			'reason' => $reason,
		];
	}

	// 주소 개별 등록
	private function individualCreateService(Request $request)
	{
		if (MailAddressDetail::existsEmail($request->ma_sid, $request->email)) {
			return $this->buildAlert('이미 등록된 이메일입니다.');
		}

		$this->transaction();

		try {
			$addressDetail = (new MailAddressDetail());
			$addressDetail->setByData($request);
			$addressDetail->save();

			$this->dbCommit('관리자 - 주소록 개별 등록');

			return $this->returnJsonData('alert', [
				'case' => true,
				'msg' => "등록 되었습니다.",
				'winClose' => $this->ajaxActionWinClose(true)
			]);
		} catch (\Exception $e) {
			return $this->dbRollback($e);
		}
	}

	// 주소 개별 수정
	private function individualUpdateService(Request $request)
	{
		if (MailAddressDetail::existsEmail($request->ma_sid, $request->email, $request->sid)) {
			return $this->buildAlert('이미 등록된 이메일입니다.');
		}

		$this->transaction();

		try {
			$addressDetail = MailAddressDetail::findOrFail($request->sid);
			$addressDetail->setByData($request);
			$addressDetail->save();

			$this->dbCommit('관리자 - 주소록 개별 수정');

			return $this->returnJsonData('alert', [
				'case' => true,
				'msg' => "수정 완료 되었습니다.",
				'winClose' => $this->ajaxActionWinClose(true)
			]);
		} catch (\Exception $e) {
			return $this->dbRollback($e);
		}
	}

	// 회원에서 주소 등록
	private function memberCreateService(Request $request)
	{
		$user = \App\Models\User::findOrFail($request->user_sid);

		if (MailAddressDetail::existsEmail($request->ma_sid, $user->email)) {
			return $this->buildAlert('이미 등록된 회원입니다.');
		}

		$this->transaction();

		try {
			$request->merge([
				'name' => $user->name_kr,
				'email' => $user->email,
				'mobile' => $user->phone,
			]);

			$addressDetail = new MailAddressDetail();
			$addressDetail->setByData($request);
			$addressDetail->save();

			$this->dbCommit('관리자 - 주소록 회원검색 등록');

			return $this->returnJsonData('alert', [
				'case' => true,
				'msg' => '등록 되었습니다.',
				'winClose' => $this->ajaxActionWinClose(true),
			]);
		} catch (\Exception $e) {
			return $this->dbRollback($e);
		}
	}

	// 주소 삭제
	private function addressDetailDeleteService(Request $request)
	{
		$this->transaction();

		try {
			$addressDetail = MailAddressDetail::findOrFail($request->sid);
			$addressDetail->delete();

			$this->dbCommit('관리자 - 주소록 명단 삭제');

			return $this->returnJsonData('alert', [
				'case' => true,
				'msg' => "삭제 되었습니다.",
				'location' => $this->ajaxActionLocation('reload')
			]);
		} catch (\Exception $e) {
			return $this->dbRollback($e);
		}
	}
}
