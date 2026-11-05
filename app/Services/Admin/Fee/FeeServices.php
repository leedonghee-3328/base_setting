<?php

namespace App\Services\Admin\Fee;

use App\Models\Fee;
use App\Models\FeeSetting;
use App\Exports\FeeExcel;
use App\Models\User;
use App\Services\AppServices;
use App\Services\CommonServices;
use App\Services\MailRealSendServices;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

/**
 * Class FeeServices
 * @package App\Services
 */
class FeeServices extends AppServices
{
	// 회비 목록
	public function indexService(Request $request)
	{
		$li_page = $request->li_page ?? 20;
		$feeCase = $request->case;

		$level = $request->level;
		$id = $request->id;
		$name_kr = $request->name_kr;

		$year = $request->year;
		$category = $request->category;
		$payment_method = $request->payment_method;
		$payment_status = $request->payment_status;

		if ($request->filled('sort_by')) {
			$query = Fee::with('user')->orderBy($request->sort_by, $request->order == 'asc' ? 'asc' : 'desc');
		} else {
			$query = Fee::with('user')->orderByDesc('sid');
		}

		switch ($feeCase) {
			case 'full':
				$excelName = 'PaidFee';
				$query->where('payment_status', 'Y');
				break;

			case 'unpaid':
				$excelName = 'UnpaidFee';
				$query->whereIn('payment_status', ['N', 'R']);
				break;
		}

		if ($level) {
			$query->where('level', $level);
		}
		if ($name_kr) {
			$query->whereHas('user', function ($q) use($name_kr) {
				$q->where('name_kr', 'like', "%{$name_kr}%")
					->orWhere('name_eng', 'like', "%{$name_kr}%");
			});
		}
		if ($id) {
			$query->whereHas('user', function ($q) use($id) {
				$q->where('uid', 'like', "%{$id}%");
			});
		}
		if ($request->license_number) {
			$query->whereHas('user', function ($q) use($request) {
				$q->where('license_number', 'like', "%{$request->license_number}%");
			});
		}
		if ($category) {
			$query->where('category', $category);
		}
		if ($payment_status) {
			$query->where('payment_status', $payment_status);
		}
		if ($payment_method) {
			$query->where('payment_method', $payment_method);
		}
		if ($request->sYear) {
			$query->where('year', '>=', $request->sYear);
		}
		if ($request->eYear) {
			$query->where('year', '<=', $request->eYear);
		}

		// 엑셀 다운로드 할때
		if ($request->excel) {
			$this->data['total'] = $query->count();
			$this->data['collection'] = $query->lazy();
			return (new CommonServices())->excelDownload(new FeeExcel($this->data), date('Y-m-d').'_'.($excelName ?? 'Fee'));
		}

		$list = $query->paginate($li_page)->appends($request->query());

		$this->data['list'] = setListSeq($list);
		$this->data['li_page'] = $li_page;
		$this->data['feeCase'] = empty($feeCase) ? [] : ['case' => $feeCase];

		// case(payment_status)별 카운트
		$this->data['caseCnt'] = Fee::get('payment_status')->groupBy('payment_status')
			->map(function ($group) {
				return $group->count();
			});

		// 전체 유저 수 카운트
		$this->data['caseCnt']['total'] = Fee::where('del','N')->count();

		return $this->data;
	}

	// 회원 전체 회비 내역
	public function allListService(Request $request)
	{
		$user = User::withTrashed()->findOrFail($request->user_sid);
		$list = $user->fees()->reorder()->orderByDesc('sid')->paginate(10);

		$this->data['user'] = $user;
		$this->data['list'] = setListSeq($list);

		return $this->data;
	}

	// 회비 등록·수정 화면
	public function upsertService(Request $request)
	{
		$sid = $request->sid;

		if (!empty($sid)) {
			$this->data['fee'] = Fee::with('user')->findOrFail($sid);
		} else {
			$this->data['fee'] = new Fee();
		}

		$this->data['user'] = null;
		if (!empty($request->user_sid)) {
			$this->data['user'] = User::withTrashed()->findOrFail($request->user_sid);
		}

		return $this->data;
	}

	// 영수증
	public function receiptService(Request $request)
	{
		$this->feeConfig = getConfig('fee');

		$user_sid = $request->user_sid;
		$this->data['user'] = User::findOrFail($user_sid);

		$feeQuery = Fee::where('user_sid', $user_sid)
			->whereIn('payment_status', $this->feeConfig['receipt_status'] ?? []);
		if ($request->filled('tid')) {
			$feeQuery->where('tid', $request->tid);
		} else {
			$feeQuery->where('sid', $request->sid);
		}
		$fee_list = $feeQuery->get();

		$this->data['fee_list'] = $fee_list;

		$target_category = array();
		$target_price = 0;
		foreach ($fee_list as $fee){
			$target_category[] = $this->feeConfig['category'][$fee->category] ?? '';
			$target_price += $fee->price;
		}
		$this->data['target_category'] = implode(',',$target_category);
		$this->data['target_price'] = $target_price;

		return $this->data;
	}

	// 회비 메일 재발송 화면
	public function remailService(Request $request)
	{
		$this->feeConfig = getConfig('fee');

		$this->data['fee'] = Fee::withTrashed()->findOrFail($request->sid);
		$this->data['type'] = $request->type;
		$this->data['title_str'] = $this->data['fee']->year.'년 '.$this->feeConfig['category'][$this->data['fee']->category] ?? '';
		$this->data['tot_price'] = $this->data['fee']->price ?? 0;

		return $this->data;
	}

	public function dataAction(Request $request)
	{
		switch ($request->case) {
			case 'fee-create':
				return $this->feeCreate($request);

			case 'fee-update':
				return $this->feeUpdate($request);

			case 'fee-delete':
				return $this->feeDelete($request);

			case 'change-payment_status':
				return $this->changePaymentStatus($request);

			case 'fee-renew':
				return $this->feeRenew($request);

			case 'send-mail':
				return $this->sendMail($request);

			case 'fee-print':
				return $this->feePrint($request);

			default:
				return notFoundRedirect();
		}
	}

	// 영수증 출력 횟수
	private function feePrint(Request $request)
	{
		$fees = Fee::where([
			'tid' => $request->tid,
			'user_sid' => $request->user_sid,
		])->whereIn('payment_status', getConfig('fee')['receipt_status'] ?? [])->get();

		if ($fees->isEmpty()) {
			return $this->buildAlert('영수증 정보가 없습니다.');
		}

		return $this->runTransaction('영수증 출력', function () use ($fees) {
			foreach ($fees as $fee) {
				$fee->recordPrint();
			}

			return ['case' => true];
		});
	}

	private function checkFeeInput(Request $request, ?Fee $fee = null)
	{
		return $this->checkFeeMember($request)
			?? $this->checkFeeYear($request, $fee)
			?? $this->checkFeePrice($request)
			?? $this->checkFeeCategory($request)
			?? $this->checkFeePay($request);
	}

	private function checkFeeMember(Request $request)
	{
		if (empty($request->user_sid) || !User::withTrashed()->where('sid', $request->user_sid)->exists()) {
			return $this->buildErrorAlert('회원을 선택해주세요.', '#user_sid');
		}

		return null;
	}

	private function checkFeeYear(Request $request, ?Fee $fee)
	{
		$year = (int) $request->year;
		$allowed = $year > 0 && $year <= (int) date('Y') && isset(getConfig('fee')['year'][$year]);
		if (!$allowed && !empty($fee) && (int) $fee->year == $year) {
			$allowed = true;
		}
		if (!$allowed) {
			return $this->buildErrorAlert('년도를 선택해주세요.', '#year');
		}

		return null;
	}

	private function checkFeePrice(Request $request)
	{
		$price = preg_replace('/[^0-9]/', '', (string) $request->price);
		if ($price == '') {
			return $this->buildErrorAlert('회비를 입력해주세요.', '#price');
		}
		$request->merge(['price' => $price]);

		return null;
	}

	private function checkFeeCategory(Request $request)
	{
		$category = (string) $request->category;
		if (!isset(getConfig('fee')['category'][$category])) {
			return $this->buildErrorAlert('구분을 선택해주세요.', '#category');
		}

		$user = User::withTrashed()->find($request->user_sid);
		if (!empty($user) && $user->level == 'B' && $category == 'C') {
			return $this->buildErrorAlert('준회원은 평생회비를 선택할 수 없습니다.', '#category');
		}

		return null;
	}

	private function checkFeePay(Request $request)
	{
		$method = (string) $request->payment_method;
		$status = (string) $request->payment_status;
		if (!isset(getConfig('fee')['payment_method'][$method])) {
			return $this->buildErrorAlert('결제 방법을 선택해주세요.', '#payment_method');
		}
		if (!isset(getConfig('fee')['payment_status'][$status])) {
			return $this->buildErrorAlert('결제 상태를 선택해주세요.', '#payment_status');
		}
		if ($method == 'F') {
			$request->merge(['depositor' => null, 'deposit_date' => null, 'payment_date' => null]);

			return null;
		}
		if ($method == 'B') {
			if (trim((string) $request->depositor) == '') {
				return $this->buildErrorAlert('입금자명을 입력해주세요.', '#depositor');
			}
			if (trim((string) $request->deposit_date) == '') {
				return $this->buildErrorAlert('입금 예정일을 입력해주세요.', '#deposit_date');
			}
		} else {
			$request->merge(['depositor' => null, 'deposit_date' => null]);
		}
		if ($status == 'Y' && trim((string) $request->payment_date) == '') {
			return $this->buildErrorAlert('결제 완료일을 입력해주세요.', '#payment_date');
		}
		if ($status != 'Y') {
			$request->merge(['payment_date' => null]);
		}

		return null;
	}

	// 회비 등록
	private function feeCreate(Request $request)
	{
		$invalid = $this->checkFeeInput($request);
		if ($invalid) {
			return $invalid;
		}

		$this->transaction();

		try {
			$fee = new Fee();
			$fee->setByData($request);
			$fee->save();

			/**
			 * tid가 없는 상태인데 넣으려할때 random값 넣기
			 */
			if (empty($fee->tid) && in_array($request->payment_status, ['Y', 'E'])) {
				$random = substr(Str::uuid(), 0, 15);
				$fee->tid = 'admin'.$random;
			}
			$fee->timestamps = false; // updated_at 자동 갱신 비활성화
			$fee->update();

			$this->dbCommit('관리자 - 회비 등록');

			return $this->returnJsonData('alert', [
				'case' => true,
				'msg' => '등록 되었습니다.',
				'winClose' => $this->ajaxActionWinClose(true),
			]);
		} catch (\Exception $e) {
			return $this->dbRollback($e);
		}
	}

	// 회비 수정
	private function feeUpdate(Request $request)
	{
		$fee = Fee::findOrFail($request->sid);
		$invalid = $this->checkFeeInput($request, $fee);
		if ($invalid) {
			return $invalid;
		}

		$this->transaction();

		try {
			$fee->setByData($request);

			/**
			 * tid가 없는 상태인데 넣으려할때 random값 넣기
			 */
			if ($request->payment_status == 'Y') {
				$random = substr(Str::uuid(), 0, 15);
				$fee->tid = 'admin'.$random;
			} elseif ($request->payment_status == 'E') {
				if (empty($fee->tid)) {
					$fee->tid = 'admin'.substr(Str::uuid(), 0, 15);
				}
				$fee->payment_date = null;
			} else {
				$fee->tid = null;
				$fee->payment_date = null;
			}
			$fee->update();

			$this->dbCommit('관리자 - 회비 수정');

			return $this->returnJsonData('alert', [
				'case' => true,
				'msg' => '수정 되었습니다.',
				'winClose' => $this->ajaxActionWinClose(true),
			]);
		} catch (\Exception $e) {
			return $this->dbRollback($e);
		}
	}

	// 회비 삭제
	private function feeDelete(Request $request)
	{
		$this->transaction();

		try {
			$fee = Fee::findOrFail($request->sid);
			$fee->del='Y';
			$fee->deleted_at=date('Y-m-d H:i:s');
			$fee->update();

			$this->dbCommit('관리자 - 회비 삭제');

			return $this->returnJsonData('alert', [
				'case' => true,
				'msg' => '삭제 되었습니다.',
				'location' => $this->ajaxActionLocation('reload'),
			]);
		} catch (\Exception $e) {
			return $this->dbRollback($e);
		}
	}

	// 납부상태 변경
	private function changePaymentStatus(Request $request)
	{
		$this->transaction();

		try {
			$this->feeConfig = getConfig('fee');

			$fee = Fee::withTrashed()->findOrFail($request->sid);
			$fee->payment_status = $request->value;

			$title_arr[] = $fee->year.'년 '.$this->feeConfig['category'][$fee->category] ?? '';
			$tot_price = $fee->price ?? 0;

			if($request->value=='Y'){
				//처음에 같이 결제한 건이어도 하나씩 개별 발송으로 함 (같이 결제한 건의 경우 status도 같이 바꿔줘야하고 DB이전했을때 이슈생길수 있음)
				$fee->payment_date = date('Y-m-d H:i:s');

				$mailData = [
					'receiver_name' => $fee->user->name_kr ?? '',
					'receiver_email' => $fee->user->email ?? '',
					'body' => view("template.fee-ok", [ 'fee'=>$fee, 'title_str'=> implode(',',$title_arr), 'tot_price'=> $tot_price ])->render(),
				];

				$mailResult = (new MailRealSendServices())->mailSendService($mailData, 'fee-ok');

				if ($mailResult != 'suc') {
					return $mailResult;
				}
				// END 메일 발송
			}else{
				$fee->payment_date = null;
			}
			$fee->update();

			$this->dbCommit('관리자 - 회비 납부상태 수정');

			return $this->returnJsonData('alert', [
				'case' => true,
				'msg' => '변경 되었습니다.',
				'location' => $this->ajaxActionLocation('reload')
			]);
		} catch (\Exception $e) {
			return $this->dbRollback($e);
		}
	}

	// 올해 회비 갱신
	private function feeRenew(Request $request)
	{
		$count = 0;
		$saved = $this->runTransaction('관리자 - 회비 갱신', function () use (&$count) {
			$count = $this->renewAnnualFees((int) date('Y'));

			return true;
		});
		if ($saved !== true) {
			return $saved;
		}

		return $this->returnJsonData('alert', [
			'case' => true,
			'msg' => '올해 회비 '.$count.'건을 미납으로 등록했습니다.',
			'location' => $this->ajaxActionLocation('reload'),
		]);
	}

	// 대상 회원 회비 생성
	private function renewAnnualFees(int $year): int
	{
		$users = User::activeMember()->whereIn('level', ['A', 'B'])->get(['sid', 'level']);
		$grouped = Fee::whereIn('user_sid', $users->pluck('sid'))
			->where('del', 'N')
			->get(['user_sid', 'year', 'category', 'payment_status'])
			->groupBy('user_sid');

		$count = 0;
		foreach ($users as $user) {
			$row = $this->renewRow($user->level, $grouped->get($user->sid, collect()), $year);
			if (empty($row) || !$this->insertRenewFee($user, $year, $row['category'], $row['price'])) {
				continue;
			}
			$count++;
		}

		return $count;
	}

	// 회원별 갱신 회비. 올해 연회비(B·D)가 없으면 만든다. 입회비(A)만 있는 해도 연회비 대상이다.
	private function renewRow(string $level, $fees, int $year): ?array
	{
		if ($fees->contains('category', 'C')) {
			return null;
		}
		if ($this->feeHasAnnual($fees, $year)) {
			return null;
		}

		$hasEntrance = $fees->contains(function ($fee) {
			return $fee->category == 'A' || $fee->category == 'D';
		});
		if (!$hasEntrance) {
			if ($this->feeHasYear($fees, $year)) {
				return null;
			}

			return ['category' => 'D', 'price' => $this->initialFeePrice($level)];
		}

		return ['category' => 'B', 'price' => $this->annualFeePrice($level)];
	}

	// 해당 연도 연회비(연회비, 입회비+연회비) 여부
	private function feeHasAnnual($fees, int $year): bool
	{
		return $fees->contains(function ($fee) use ($year) {
			return (int) $fee->year == $year && ($fee->category == 'B' || $fee->category == 'D');
		});
	}

	// 해당 연도 회비 여부
	private function feeHasYear($fees, int $year): bool
	{
		return $fees->contains(function ($fee) use ($year) {
			return (int) $fee->year == $year;
		});
	}

	// 입회비+연회비 금액
	private function initialFeePrice(string $level): int
	{
		$table = getConfig('fee')['price'][$level] ?? [];

		return (int) ($table['A'] ?? 0) + (int) ($table['B'] ?? 0);
	}

	// 연회비 금액
	private function annualFeePrice(string $level): int
	{
		return (int) (getConfig('fee')['price'][$level]['B'] ?? 0);
	}

	// 갱신 회비 저장
	private function insertRenewFee($user, int $year, string $category, int $price): bool
	{
		if ($price < 1) {
			return false;
		}

		$fee = new Fee();
		$fee->setByData([
			'user_sid' => $user->sid,
			'level' => $user->level,
			'year' => $year,
			'category' => $category,
			'price' => $price,
			'payment_status' => 'N',
		]);
		$fee->save();

		return true;
	}

	// 납부요청·완료 메일
	private function sendMail(Request $request)
	{
		$this->feeConfig = getConfig('fee');

		switch ($request->type) {
			case 'request': // 관리자 - 납부요청
				$template = 'template.fee-request';
				$mailType = 'fee-request';
				break;

			case 'ok': // 관리자 - 완료메일
				$template = 'template.fee-ok';
				$mailType = 'fee-ok';
				break;

			default:
				return notFoundRedirect();
		}

		$fee = Fee::with('user')->findOrFail($request->sid);
		$title_str = $fee->year.'년 '.$this->feeConfig['category'][$fee->category] ?? '';
		$tot_price = $fee->price ?? 0;

		// 메일 발송
		$mailData = [
			'receiver_name' => $fee->user->name_kr,
			'receiver_email' => $fee->user->email,
			'body' => view($template, ['fee' => $fee, 'title_str'=> $title_str, 'tot_price'=> $tot_price])->render(),
		];

		$mailResult = (new MailRealSendServices())->mailSendService($mailData, $mailType);

		if ($mailResult != 'suc') {
			return $mailResult;
		}
		// END 메일 발송

		return $this->returnJsonData('alert', [
			'case' => true,
			'msg' => '발송 되었습니다.',
			'winClose' => $this->ajaxActionWinClose(),
		]);
	}
}
