<?php

namespace App\Services\Organ;

use App\Models\Hospital;
use App\Services\AppServices;
use Illuminate\Http\Request;

class HospitalServices extends AppServices
{
	public function indexService(Request $request)
	{
		[$region, $district] = $this->selectedArea($request);
		$keyword = trim((string) ($request->keyword ?? ''));
		$query = Hospital::orderBy('name')->orderBy('sid');

		if ($keyword != '') {
			$like = '%'.addcslashes($keyword, '%_\\').'%';
			$query->where('name', 'like', $like);
		}

		$this->applyArea($query, $region, $district);

		$this->data['keyword'] = $keyword;
		$this->data['region'] = $region;
		$this->data['district'] = $district;
		$this->data['searched'] = $request->exists('keyword');
		$this->data['list'] = $query->paginate(10)->appends($request->query());

		return $this->data;
	}

	public function formService(Request $request)
	{
		if (!auth('web')->check()) {
			return authRedirect();
		}

		$hospital = null;
		if (!empty($request->sid)) {
			$hospital = Hospital::findOrFail($request->sid);
			if (!$this->isSiteAdmin()) {
				return denyRedirect();
			}
		}

		$this->data['hospital'] = $hospital;

		return $this->data;
	}

	public function dataAction(Request $request)
	{
		return match ($request->case) {
			'hospital-create', 'hospital-update' => $this->hospitalSave($request),
			'hospital-delete' => $this->hospitalDelete($request),
			default => notFoundRedirect(),
		};
	}

	// 수련병원 저장
	private function hospitalSave(Request $request)
	{
		if (!auth('web')->check()) {
			return authRedirect();
		}

		$hospital = null;
		if ($request->case == 'hospital-update') {
			if (!$this->isSiteAdmin()) {
				return denyRedirect();
			}
			$hospital = Hospital::findOrFail($request->sid);
		}

		if ($message = $this->checkHospital($request)) {
			return $this->buildAlert($message);
		}

		$isUpdate = $request->case == 'hospital-update';

		return $this->runTransaction($isUpdate ? '수련병원 수정' : '수련병원 등록', function () use ($request, $hospital, $isUpdate) {
			if (empty($hospital)) {
				$hospital = new Hospital();
			}

			$hospital->setByData($request);
			$hospital->save();

			return $this->buildAlertReplace($isUpdate ? '수정 되었습니다.' : '등록 되었습니다.', route('hospital.index'));
		});
	}

	// 수련병원 삭제
	private function hospitalDelete(Request $request)
	{
		if (!$this->isSiteAdmin()) {
			return denyRedirect();
		}

		return $this->runTransaction('수련병원 삭제', function () use ($request) {
			Hospital::findOrFail($request->sid)->delete();

			return $this->buildAlertReplace('삭제 되었습니다.', route('hospital.index'));
		});
	}

	// 선택된 지역 처리
	private function selectedArea(Request $request): array
	{
		$region = (string) $request->region;
		$district = (string) $request->district;
		$areas = config('site.hospital.region');

		if (!isset($areas[$region])) {
			return ['', ''];
		}
		if (!isset($areas[$region]['district'][$district])) {
			$district = '';
		}

		return [$region, $district];
	}

	// 지역 적용
	private function applyArea($query, string $region, string $district): void
	{
		if ($region == '') {
			return;
		}

		$area = config('site.hospital.region.'.$region);
		$query->where(function ($inner) use ($area) {
			foreach ($area['address'] as $prefix) {
				$inner->orWhere('address', 'like', $prefix.'%');
			}
		});

		$match = $area['district'][$district]['match'] ?? [];
		if (empty($match)) {
			return;
		}

		$tokens = array_map(function ($token) {
			return preg_quote($token, '/');
		}, $match);
		$pattern = '(^|[[:space:]])('.implode('|', $tokens).')([[:space:]]|$)';
		$query->where('address', 'regexp', $pattern);
	}

	// 수련병원 체크
	private function checkHospital(Request $request): ?string
	{
		if (trim((string) $request->name) == '') {
			return '병원명을 입력해주세요.';
		}
		if (trim((string) $request->zipcode) == '' || trim((string) $request->address) == '') {
			return '병원주소를 입력해주세요.';
		}
		if (trim((string) $request->tel) == '') {
			return '대표전화를 입력해주세요.';
		}

		return null;
	}

	// 관리자 체크
	private function isSiteAdmin(): bool
	{
		return auth('web')->check() && isAdmin();
	}
}
