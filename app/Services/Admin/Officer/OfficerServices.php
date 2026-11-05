<?php

namespace App\Services\Admin\Officer;

use App\Models\OfficerGroup;
use App\Models\OfficerMember;
use App\Models\OfficerPosition;
use App\Models\User;
use App\Services\AppServices;
use App\Services\CommonServices;
use Illuminate\Http\Request;

class OfficerServices extends AppServices
{
	// 임원 그룹 목록
	public function indexService(Request $request): array
	{
		$case = $request->case == 'committee' ? 'committee' : 'executive';
		$kind = $this->kindCode($case);

		$groups = OfficerGroup::withCount('members')
			->where('kind', $kind)
			->orderBy('sort')
			->orderBy('sid')
			->get();

		return [
			'case' => $case,
			'kind' => $kind,
			'groups' => $groups,
		];
	}

	// 임원 그룹 등록·수정 화면
	public function upsertService(Request $request)
	{
		$case = $request->case == 'committee' ? 'committee' : 'executive';
		$group = empty($request->sid) ? new OfficerGroup() : OfficerGroup::find($request->sid);

		if (!$group) {
			return notFoundRedirect();
		}

		if (!empty($group->sid) && $group->kind != $this->kindCode($case)) {
			return notFoundRedirect();
		}

		return [
			'case' => $case,
			'kind' => $this->kindCode($case),
			'group' => $group,
		];
	}

	// 임원 명단
	public function memberService(Request $request)
	{
		$group = $this->pageGroup($request->sid);
		if (!is_object($group)) {
			return $group;
		}

		$members = $this->memberQuery($group, $request)->get();

		return [
			'group' => $group,
			'members' => $members,
			'searching' => $this->isSearching($request),
		];
	}

	// 임원 수정 화면
	public function memberEditService(Request $request)
	{
		$group = $this->pageGroup($request->sid);
		if (!is_object($group)) {
			return $group;
		}

		$member = OfficerMember::where(['sid' => $request->member, 'group_sid' => $group->sid])->first();
		if (!$member) {
			return notFoundRedirect();
		}

		$searched = $request->filled('name');
		$users = $searched ? $this->searchMembersByName(trim((string) $request->name)) : collect();
		$registered = OfficerMember::where('group_sid', $group->sid)
			->where('sid', '!=', $member->sid)
			->whereNotNull('user_sid')
			->pluck('user_sid')
			->all();

		return [
			'group' => $group,
			'member' => $member,
			'users' => $users,
			'searched' => $searched,
			'registered' => $registered,
			'positions' => $group->positions,
		];
	}

	// 임원 엑셀 등록 화면
	public function memberExcelService(Request $request)
	{
		$group = $this->pageGroup($request->sid);

		return is_object($group) ? ['group' => $group] : $group;
	}

	// 임원 등록 화면
	public function memberCreateService(Request $request)
	{
		$group = $this->pageGroup($request->sid);
		if (!is_object($group)) {
			return $group;
		}

		$searched = $request->filled('name');
		$users = $searched ? $this->searchMembersByName(trim((string) $request->name)) : collect();

		$registered = OfficerMember::where('group_sid', $group->sid)
			->whereNotNull('user_sid')
			->pluck('user_sid')
			->all();

		return [
			'group' => $group,
			'users' => $users,
			'searched' => $searched,
			'registered' => $registered,
			'positions' => $group->positions,
		];
	}

	// 직위 목록
	public function positionService(Request $request)
	{
		$group = $this->pageGroup($request->sid);
		if (!is_object($group)) {
			return $group;
		}

		return [
			'group' => $group,
			'positions' => $group->positions,
		];
	}

	// 직위 엑셀 등록 화면
	public function positionExcelService(Request $request)
	{
		$group = $this->pageGroup($request->sid);

		return is_object($group) ? ['group' => $group] : $group;
	}

	// 공개 그룹 목록
	public function publicGroups(string $kind): array
	{
		$groups = OfficerGroup::with(['members', 'positions'])
			->where('kind', $kind)
			->where('open_yn', 'Y')
			->orderBy('sort')
			->orderBy('sid')
			->get();

		return ['groups' => $groups];
	}

	public function dataAction(Request $request)
	{
		switch ($request->case) {
			case 'group-save':
				return $this->groupSave($request);
			case 'group-delete':
				return $this->groupDelete($request);
			case 'group-open':
				return $this->groupFlag($request, 'open_yn');
			case 'group-space':
				return $this->groupFlag($request, 'space_yn');
			case 'group-sort':
				return $this->groupSort($request);
			case 'member-save':
				return $this->memberSave($request);
			case 'member-update':
				return $this->memberUpdate($request);
			case 'member-excel':
				return $this->memberExcel($request);
			case 'member-delete':
				return $this->memberDelete($request, false);
			case 'member-delete-selected':
				return $this->memberDelete($request, true);
			case 'member-sort':
				return $this->memberSort($request);
			case 'member-photo':
				return $this->memberPhoto($request);
			case 'member-photo-delete':
				return $this->memberPhotoDelete($request);
			case 'position-save':
				return $this->positionSave($request);
			case 'position-excel':
				return $this->positionExcel($request);
			case 'position-delete':
				return $this->positionDelete($request);
			case 'position-delete-all':
				return $this->positionDeleteAll($request);
			default:
				return notFoundRedirect();
		}
	}

	// 그룹 저장
	private function groupSave(Request $request)
	{
		$case = $request->tab == 'committee' ? 'committee' : 'executive';
		$kind = $this->kindCode($case);
		$name = trim((string) $request->name);

		if ($name == '') {
			return $this->buildAlert('명칭을 입력해주세요');
		}

		if (!in_array($request->open_yn, ['Y', 'N'], true)) {
			return $this->buildAlert('공개상태를 입력해주세요');
		}

		$group = empty($request->sid) ? new OfficerGroup() : OfficerGroup::where(['sid' => $request->sid, 'kind' => $kind])->first();

		if (!$group) {
			return $this->buildAlert('정보를 찾을 수 없습니다.');
		}

		$isNew = empty($group->sid);

		return $this->runTransaction($isNew ? '임원 등록' : '임원 수정', function () use ($group, $kind, $name, $request, $isNew) {
			$data = [
				'kind' => $kind,
				'name' => $name,
				'open_yn' => $request->open_yn,
				'space_yn' => $group->space_yn ?? 'N',
			];

			if ($isNew) {
				$data['sort'] = ((int) OfficerGroup::where('kind', $kind)->max('sort')) + 1;
			}

			$group->setByData($data);
			$group->save();

			return $this->buildAlertClose($isNew ? '등록되었습니다.' : '수정되었습니다.', true);
		});
	}

	// 그룹 삭제
	private function groupDelete(Request $request)
	{
		$group = OfficerGroup::with('members')->find($request->sid);

		if (!$group) {
			return $this->buildAlert('정보를 찾을 수 없습니다.');
		}

		return $this->runTransaction('임원 삭제', function () use ($group) {
			foreach ($group->members as $member) {
				$this->deletePhotoFile($member);
				$member->delete();
			}

			$group->positions()->delete();
			$group->delete();

			return $this->buildAlertReload('삭제되었습니다.');
		});
	}

	// 그룹 공개·공백 변경
	private function groupFlag(Request $request, string $field)
	{
		$group = OfficerGroup::find($request->sid);

		if (!$group) {
			return $this->buildAlert('정보를 찾을 수 없습니다.');
		}

		if ($field == 'space_yn' && $group->kind != 'C') {
			return $this->buildAlert('위원회에서만 변경할 수 있습니다.');
		}

		$value = $request->value == 'Y' ? 'Y' : 'N';

		return $this->runTransaction('임원 상태 변경', function () use ($group, $field, $value) {
			$group->{$field} = $value;
			$group->save();

			return ['case' => true];
		});
	}

	// 그룹 정렬 저장
	private function groupSort(Request $request)
	{
		$kind = $this->kindCode($request->kind == 'committee' ? 'committee' : 'executive');
		$sids = $this->sidList($request->sids);

		return $this->runTransaction('임원 순서 변경', function () use ($sids, $kind) {
			$this->applySort(OfficerGroup::class, $sids, ['kind' => $kind]);

			return $this->returnJsonData('location', $this->ajaxActionLocation('reload'));
		});
	}

	// 임원 등록
	private function memberSave(Request $request)
	{
		$group = OfficerGroup::find($request->group_sid);
		$user = User::activeMember()->find($request->user_sid);

		if (!$group || !$user) {
			return $this->buildAlert('회원 정보를 찾을 수 없습니다.');
		}

		$exists = OfficerMember::where(['group_sid' => $group->sid, 'user_sid' => $user->sid])->exists();

		if ($exists) {
			return $this->buildAlert('이미 등록된 회원입니다.');
		}

		$position = $this->positionName($group, $request->position);
		$company = $this->blank($request->company);
		if ($company === null) {
			$company = $this->blank($user->company_name);
		}

		return $this->runTransaction('임원 명단 등록', function () use ($group, $user, $position, $company) {
			$member = new OfficerMember();
			$member->setByData([
				'group_sid' => $group->sid,
				'user_sid' => $user->sid,
				'uid' => $user->uid,
				'license_number' => $user->license_number,
				'name_kr' => $user->name_kr,
				'position' => $position,
				'company' => $company,
				'sort' => ((int) OfficerMember::where('group_sid', $group->sid)->max('sort')) + 1,
			]);
			$member->save();

			return $this->returnJsonData('parentsReload', true);
		});
	}

	// 임원 엑셀 등록
	private function memberExcel(Request $request)
	{
		$group = OfficerGroup::with('positions')->find($request->group_sid);

		if (!$group) {
			return $this->buildAlert('정보를 찾을 수 없습니다.');
		}

		$rows = json_decode((string) $request->rows, true);
		if (!is_array($rows) || empty($rows)) {
			return $this->buildAlert('등록할 내용을 입력해주세요.');
		}

		return $this->runTransaction('임원 명단 엑셀 등록', function () use ($group, $rows) {
			$sort = (int) OfficerMember::where('group_sid', $group->sid)->max('sort');
			$applied = 0;

			foreach ($rows as $row) {
				$saved = $this->saveExcelRow($group, $row, $sort);
				if ($saved == 'new') {
					$sort++;
					$applied++;
				} elseif ($saved == 'update') {
					$applied++;
				}
			}

			if ($applied == 0) {
				return $this->buildAlert('등록할 내용을 입력해주세요.');
			}

			return $this->buildAlertClose('등록되었습니다.', true);
		});
	}

	// 임원 엑셀 한 줄 저장
	private function saveExcelRow(OfficerGroup $group, $row, int $sort): string
	{
		if (!is_array($row)) {
			return 'skip';
		}

		$uid = trim((string) ($row['uid'] ?? ''));
		$license = trim((string) ($row['license'] ?? ''));
		$positionInput = trim((string) ($row['position'] ?? ''));
		$companyInput = trim((string) ($row['company'] ?? ''));

		if ($uid == '' && $license == '' && $positionInput == '' && $companyInput == '') {
			return 'skip';
		}

		$user = $this->matchUser($uid, $license);
		$member = $this->findRoster($group->sid, $user, $uid, $license);
		$isNew = !$member;

		if ($isNew) {
			$member = new OfficerMember();
			$sort++;
		}

		$company = $companyInput;
		if ($company == '' && $user) {
			$company = (string) $user->company_name;
		}

		$data = [
			'group_sid' => $group->sid,
			'user_sid' => $user ? $user->sid : null,
			'uid' => $user ? $user->uid : null,
			'license_number' => $user ? $user->license_number : null,
			'name_kr' => $user ? $user->name_kr : null,
			'position' => $this->positionName($group, $positionInput),
			'company' => $this->blank($company),
		];

		if ($isNew) {
			$data['sort'] = $sort;
		}

		$member->setByData($data);
		$member->save();

		return $isNew ? 'new' : 'update';
	}

	// 임원 수정
	private function memberUpdate(Request $request)
	{
		$group = OfficerGroup::with('positions')->find($request->group_sid);
		$member = $group
			? OfficerMember::where(['sid' => $request->sid, 'group_sid' => $group->sid])->first()
			: null;

		if (!$group || !$member) {
			return $this->buildAlert('정보를 찾을 수 없습니다.');
		}

		$user = null;
		if ($request->filled('user_sid')) {
			$user = User::activeMember()->find($request->user_sid);
			if (!$user) {
				return $this->buildAlert('회원 정보를 찾을 수 없습니다.');
			}

			$exists = OfficerMember::where('group_sid', $group->sid)
				->where('user_sid', $user->sid)
				->where('sid', '!=', $member->sid)
				->exists();

			if ($exists) {
				return $this->buildAlert('이미 등록된 회원입니다.');
			}
		}

		$positionInput = trim((string) $request->position);
		$position = $this->positionName($group, $positionInput);

		if ($positionInput != '' && $position === null) {
			return $this->buildAlert('등록된 직책을 선택해주세요.');
		}

		$company = $this->blank($request->company);

		return $this->runTransaction('임원 명단 수정', function () use ($member, $user, $position, $company) {
			if ($user) {
				$member->user_sid = $user->sid;
				$member->uid = $user->uid;
				$member->license_number = $user->license_number;
				$member->name_kr = $user->name_kr;
			}

			$member->position = $position;
			$member->company = $company;
			$member->save();

			return $this->buildAlertClose('수정되었습니다.', true);
		});
	}

	// 임원 삭제
	private function memberDelete(Request $request, bool $selected)
	{
		$group = OfficerGroup::find($request->group_sid);

		if (!$group) {
			return $this->buildAlert('정보를 찾을 수 없습니다.');
		}

		$sids = $selected ? $this->sidList($request->sids) : [$request->sid];
		$members = OfficerMember::where('group_sid', $group->sid)->whereIn('sid', $sids)->get();

		if ($members->isEmpty()) {
			return $this->buildAlert('삭제할 명단을 선택해주세요.');
		}

		return $this->runTransaction('임원 명단 삭제', function () use ($members) {
			foreach ($members as $member) {
				$this->deletePhotoFile($member);
				$member->delete();
			}

			return $this->buildAlertReload('삭제되었습니다.');
		});
	}

	// 임원 정렬 저장
	private function memberSort(Request $request)
	{
		$group = OfficerGroup::find($request->group_sid);

		if (!$group) {
			return $this->buildAlert('정보를 찾을 수 없습니다.');
		}

		$sids = $this->sidList($request->sids);

		return $this->runTransaction('임원 명단 순서 변경', function () use ($group, $sids) {
			$this->applySort(OfficerMember::class, $sids, ['group_sid' => $group->sid]);

			return $this->returnJsonData('location', $this->ajaxActionLocation('reload'));
		});
	}

	// 임원 사진 저장
	private function memberPhoto(Request $request)
	{
		$member = OfficerMember::with('group')->find($request->sid);

		if (!$member || empty($member->group) || $member->group->kind != 'E') {
			return $this->buildAlert('사진 업로드는 임원진 명단에서만 가능합니다.');
		}

		$file = $request->file('photo');
		$ext = strtolower((string) optional($file)->getClientOriginalExtension());

		if (!$file || !in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'], true)) {
			return $this->buildAlert('이미지 파일만 업로드할 수 있습니다.');
		}

		$uploaded = (new CommonServices())->fileUploadService($file, 'officer');

		return $this->runTransaction('임원 사진 등록', function () use ($member, $uploaded) {
			$this->deletePhotoFile($member);
			$member->photo_path = $uploaded['realfile'];
			$member->photo_name = $uploaded['filename'];
			$member->save();

			return $this->returnJsonData('location', $this->ajaxActionLocation('reload'));
		});
	}

	// 임원 사진 삭제
	private function memberPhotoDelete(Request $request)
	{
		$member = OfficerMember::with('group')->find($request->sid);

		if (!$member || empty($member->group) || $member->group->kind != 'E') {
			return $this->buildAlert('정보를 찾을 수 없습니다.');
		}

		return $this->runTransaction('임원 사진 삭제', function () use ($member) {
			$this->deletePhotoFile($member);
			$member->photo_path = null;
			$member->photo_name = null;
			$member->save();

			return $this->returnJsonData('location', $this->ajaxActionLocation('reload'));
		});
	}

	// 직위 저장
	private function positionSave(Request $request)
	{
		$group = OfficerGroup::find($request->group_sid);
		$name = trim((string) $request->name);
		$level = (int) $request->level;

		if (!$group) {
			return $this->buildAlert('정보를 찾을 수 없습니다.');
		}

		if ($name == '') {
			return $this->buildAlert('직책을 입력해 주세요');
		}

		if ($group->kind != 'E') {
			$level = 3;
		} elseif (!in_array($level, getConfig('officer')['level'], true)) {
			return $this->buildAlert('레벨을 선택해주세요.');
		}

		$position = empty($request->sid)
			? new OfficerPosition()
			: OfficerPosition::where(['sid' => $request->sid, 'group_sid' => $group->sid])->first();

		if (!$position) {
			return $this->buildAlert('정보를 찾을 수 없습니다.');
		}

		$isNew = empty($position->sid);

		return $this->runTransaction($isNew ? '직책 등록' : '직책 수정', function () use ($group, $position, $name, $level, $isNew) {
			$before = $position->name;

			$data = [
				'group_sid' => $group->sid,
				'name' => $name,
				'level' => $level,
			];

			if ($isNew) {
				$data['sort'] = ((int) OfficerPosition::where('group_sid', $group->sid)->max('sort')) + 1;
			}

			$position->setByData($data);
			$position->save();

			if (!empty($before) && $before != $name) {
				OfficerMember::where(['group_sid' => $group->sid, 'position' => $before])->update(['position' => $name]);
			}

			return $this->buildAlertReload($isNew ? '등록되었습니다.' : '수정되었습니다.');
		});
	}

	// 직위 엑셀 등록
	private function positionExcel(Request $request)
	{
		$group = OfficerGroup::find($request->group_sid);
		$rows = json_decode((string) $request->rows, true);

		if (!$group) {
			return $this->buildAlert('정보를 찾을 수 없습니다.');
		}

		if (!is_array($rows) || empty($rows)) {
			return $this->buildAlert('등록할 직책을 입력해주세요.');
		}

		return $this->runTransaction('직책 엑셀 등록', function () use ($group, $rows) {
			$saved = 0;
			$invalid = 0;
			$sort = (int) OfficerPosition::where('group_sid', $group->sid)->max('sort');

			foreach ($rows as $row) {
				$result = $this->savePositionRow($group, $row, $sort);
				if ($result == 'saved') {
					$saved++;
					$sort++;
				} elseif ($result == 'updated') {
					$saved++;
				} elseif ($result == 'invalid') {
					$invalid++;
				}
			}

			if ($saved == 0) {
				return $this->buildAlert($invalid > 0 ? '레벨은 1, 2, 3만 입력할 수 있습니다.' : '등록할 직책을 입력해주세요.');
			}

			$message = $invalid > 0 ? '레벨이 1, 2, 3이 아닌 행은 제외하고 등록되었습니다.' : '등록되었습니다.';

			return $this->buildAlertClose($message, true);
		});
	}

	// 직위 엑셀 한 줄 저장
	private function savePositionRow(OfficerGroup $group, $row, int $sort): string
	{
		if (!is_array($row)) {
			return 'skip';
		}

		$name = trim((string) ($row['name'] ?? ''));
		$level = $group->kind == 'E' ? (int) ($row['level'] ?? 0) : 3;

		if ($name == '') {
			return 'skip';
		}

		if (!in_array($level, getConfig('officer')['level'], true)) {
			return 'invalid';
		}

		$position = OfficerPosition::where(['group_sid' => $group->sid, 'name' => $name])->first() ?? new OfficerPosition();
		$data = [
			'group_sid' => $group->sid,
			'name' => $name,
			'level' => $level,
		];

		if (empty($position->sid)) {
			$sort++;
			$data['sort'] = $sort;
		}

		$position->setByData($data);
		$position->save();

		return empty($data['sort']) ? 'updated' : 'saved';
	}

	// 직위 삭제
	private function positionDelete(Request $request)
	{
		$position = OfficerPosition::where([
			'sid' => $request->sid,
			'group_sid' => $request->group_sid,
		])->first();

		if (!$position) {
			return $this->buildAlert('정보를 찾을 수 없습니다.');
		}

		return $this->runTransaction('직책 삭제', function () use ($position) {
			$position->delete();

			return $this->buildAlertReload('삭제되었습니다.');
		});
	}

	// 직위 전체 삭제
	private function positionDeleteAll(Request $request)
	{
		$group = OfficerGroup::find($request->group_sid);

		if (!$group) {
			return $this->buildAlert('정보를 찾을 수 없습니다.');
		}

		return $this->runTransaction('직책 전체 삭제', function () use ($group) {
			OfficerPosition::where('group_sid', $group->sid)->delete();

			return $this->buildAlertReload('삭제되었습니다.');
		});
	}

	// 그룹 조회
	private function pageGroup($sid)
	{
		$group = OfficerGroup::find($sid);

		return $group ?: notFoundRedirect();
	}

	// 임원 검색
	private function memberQuery(OfficerGroup $group, Request $request)
	{
		$query = $group->members();

		if ($request->filled('name')) {
			$query->where('name_kr', 'like', '%' . trim((string) $request->name) . '%');
		}

		if ($request->filled('uid')) {
			$query->where('uid', 'like', '%' . trim((string) $request->uid) . '%');
		}

		if ($request->filled('license')) {
			$query->where('license_number', 'like', '%' . trim((string) $request->license) . '%');
		}

		return $query;
	}

	// 검색 여부
	private function isSearching(Request $request): bool
	{
		return $request->filled('name') || $request->filled('uid') || $request->filled('license');
	}

	// 임원·위원회 구분
	private function kindCode(string $case): string
	{
		return getConfig('officer')['case'][$case] ?? 'E';
	}

	// sid 목록
	private function sidList($value): array
	{
		if (is_array($value)) {
			return array_values(array_filter($value, function ($sid) {
				return $sid !== '' && $sid !== null;
			}));
		}

		return array_values(array_filter(explode(',', (string) $value), function ($sid) {
			return $sid !== '';
		}));
	}

	// 정렬 순서 저장
	private function applySort(string $model, array $sids, array $where): void
	{
		$order = 1;

		foreach ($sids as $sid) {
			$model::where($where)->where('sid', $sid)->update(['sort' => $order]);
			$order++;
		}
	}

	// 이름으로 회원 검색
	private function searchMembersByName(string $keyword)
	{
		if ($keyword == '') {
			return collect();
		}

		return User::activeMember()
			->where(function ($query) use ($keyword) {
				$query->where('name_kr', 'like', '%' . $keyword . '%')
					->orWhere('name_eng', 'like', '%' . $keyword . '%');
			})
			->orderBy('name_kr')
			->limit(50)
			->get();
	}

	// 아이디·면허번호로 회원 찾기
	private function matchUser(string $uid, string $license): ?User
	{
		if ($uid != '') {
			return User::activeMember()->where('uid', $uid)->first();
		}

		if ($license != '') {
			return User::activeMember()->where('license_number', $license)->first();
		}

		return null;
	}

	// 기존 임원 찾기
	private function findRoster(int $groupSid, ?User $user, string $uid, string $license): ?OfficerMember
	{
		$query = OfficerMember::where('group_sid', $groupSid);

		if ($user) {
			$found = (clone $query)->where('user_sid', $user->sid)->first();
			if ($found) {
				return $found;
			}

			$found = (clone $query)->where('uid', $user->uid)->first();
			if ($found) {
				return $found;
			}

			if ((string) $user->license_number != '') {
				return (clone $query)->where('license_number', $user->license_number)->first();
			}

			return null;
		}

		if ($uid != '') {
			return (clone $query)->where('uid', $uid)->first();
		}

		if ($license != '') {
			return (clone $query)->where('license_number', $license)->first();
		}

		return null;
	}

	// 등록된 직위명 확인
	private function positionName(OfficerGroup $group, ?string $name): ?string
	{
		$name = trim((string) $name);
		if ($name == '') {
			return null;
		}

		$names = $group->positions->pluck('name')->all();

		return in_array($name, $names, true) ? $name : null;
	}

	// 빈 값 처리
	private function blank($value): ?string
	{
		$value = trim((string) $value);

		return $value == '' ? null : $value;
	}

	// 사진 파일 삭제
	private function deletePhotoFile(OfficerMember $member): void
	{
		if (!empty($member->photo_path)) {
			(new CommonServices())->fileDeleteService($member->photo_path);
		}
	}
}
