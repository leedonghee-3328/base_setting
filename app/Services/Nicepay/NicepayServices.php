<?php

namespace App\Services\Nicepay;

use App\Services\AppServices;
use App\Services\Mypage\FeeServices;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use InvalidArgumentException;
use RuntimeException;

class NicepayServices extends AppServices
{
	private $mid = '';
	private $merchant = '';

	public function profile(): array
	{
		$mode = config('site.nicepay.mode') == 'live' && !masterIp() ? 'live' : 'test';
		$profile = config('site.nicepay.'.$mode);

		$this->mid = (string) ($profile['mid'] ?? '');
		$this->merchant = (string) ($profile['merchant_key'] ?? '');

		return $profile;
	}

	public function open(array $order)
	{
		$this->profile();

		if ($this->mid == '' || $this->merchant == '') {
			return $this->buildAlert('나이스페이 상점 정보가 없습니다.');
		}

		$ediDate = $this->ediDate();

		return $this->returnJsonData('append', [
			$this->ajaxActionHtml('body', view('nicepay.payform', [
				'order' => [
					'amt' => $order['amount'],
					'moid' => $order['ordr'],
					'goods_name' => $order['goodname'],
					'buyer_name' => $order['buyername'],
					'buyer_email' => $order['buyeremail'],
					'buyer_tel' => $order['buyertel'],
				],
				'mid' => $this->mid,
				'ediDate' => $ediDate,
				'signData' => $this->requestSignData($ediDate, $order['amount']),
				'returnUrl' => route('nicepay.result'),
				'jsUrl' => config('site.nicepay.js_url'),
			])->render()),
		]);
	}

	public function result(Request $request): array
	{
		$this->profile();
		$order = session('pg.order');
		$denied = $this->checkReturn($request, is_array($order) ? $order : []);

		if ($denied) {
			return $denied;
		}

		$payload = $this->approvalPayload(
			(string) $request->input('TxTid'),
			(string) $request->input('AuthToken'),
			(string) $request->input('MID'),
			(string) $request->input('Amt')
		);

		try {
			$approved = $this->approve((string) $request->input('NextAppURL'), $payload);
		} catch (\Throwable $e) {
			return $this->failAfterApproveError($request, $payload, $e);
		}

		if (!$this->isPaySuccess($approved)) {
			$this->writeLog('결제 승인 실패', [
				'moid' => $order['ordr'],
				'code' => $approved['ResultCode'] ?? '',
			], 'warning');

			return ['ok' => false, 'msg' => (string) ($approved['ResultMsg'] ?? '결제 승인 실패')];
		}

		$invalid = $this->invalidApproval($approved, (string) $order['amount'], (string) $request->input('MID'));

		if ($invalid) {
			return $invalid;
		}

		$paid = (new FeeServices())->markCardPaid(
			$order['sids'],
			(int) $order['amount'],
			(string) ($approved['TID'] ?? ''),
			$order['ordr'],
			'0000',
			'성공'
		);
		$ok = data_get($paid, 'alert.case') == true;

		if (!$ok) {
			$this->cancelPaid($approved, (string) $order['amount'], $order['ordr']);
		}

		session()->forget('pg.order');

		return [
			'ok' => $ok,
			'msg' => data_get($paid, 'alert.msg', '결제 처리에 실패했습니다.'),
		];
	}

	private function checkReturn(Request $request, array $order): ?array
	{
		if (empty($order) || ($order['driver'] ?? '') != 'nicepay' || ($order['ordr'] ?? '') != $request->input('Moid')) {
			return ['ok' => false, 'msg' => '결제 정보가 만료되었습니다.'];
		}

		if ((string) $request->input('AuthResultCode') != '0000') {
			$this->writeLog('인증 실패', ['code' => $request->input('AuthResultCode')], 'warning');

			return ['ok' => false, 'msg' => (string) ($request->input('AuthResultMsg') ?: '인증 실패')];
		}

		$mid = (string) $request->input('MID');
		$amt = (string) $request->input('Amt');
		$ready = $request->filled('NextAppURL') && $request->filled('NetCancelURL') && $request->filled('TxTid') && $request->filled('AuthToken');

		if (!$ready || $mid == '' || $amt == '') {
			return ['ok' => false, 'msg' => '결제 인증 값이 없습니다.'];
		}

		if ($mid != $this->mid || (int) $amt != (int) $order['amount']) {
			return ['ok' => false, 'msg' => '결제 금액이 회비와 다릅니다.'];
		}

		if (!$this->verifyAuthSignature((string) $request->input('AuthToken'), $mid, $amt, $request->input('Signature'))) {
			$this->writeLog('인증 응답 Signature 검증 실패', ['moid' => $order['ordr']], 'warning');

			return ['ok' => false, 'msg' => '결제 인증 검증에 실패했습니다.'];
		}

		return null;
	}

	private function failAfterApproveError(Request $request, array $payload, \Throwable $e): array
	{
		try {
			$this->netCancel((string) $request->input('NetCancelURL'), $payload);
		} catch (\Throwable $e2) {
			$this->writeLog('망취소 통신 실패', ['exception' => get_class($e2)], 'critical');

			return ['ok' => false, 'msg' => '망취소 통신 실패'];
		}

		$this->writeLog('승인 통신 오류', ['exception' => get_class($e)], 'error');

		return ['ok' => false, 'msg' => '승인 통신 오류'];
	}

	private function invalidApproval(array $result, string $expectedAmt, string $mid): ?array
	{
		$originAmt = (string) ($result['Amt'] ?? '');
		$valid = (string) (int) $originAmt == $expectedAmt
			&& $this->verifyResponseSignature(
				(string) ($result['TID'] ?? ''),
				(string) ($result['MID'] ?? $mid),
				$originAmt,
				$result['Signature'] ?? null
			);

		if ($valid) {
			return null;
		}

		if (!$this->cancelPaid($result, $expectedAmt, (string) ($result['Moid'] ?? ''), '위변조 의심 자동취소')) {
			return ['ok' => false, 'msg' => '승인 응답 검증 실패 및 자동 취소 실패. 즉시 수동 취소가 필요합니다.'];
		}

		return ['ok' => false, 'msg' => '승인 응답 검증에 실패하여 자동 취소를 요청했습니다.'];
	}

	private function cancelPaid(array $result, string $amount, string $moid, string $message = '회비 반영 실패 자동취소'): bool
	{
		try {
			$this->cancel((string) ($result['TID'] ?? ''), $amount, false, $message, $moid);

			return true;
		} catch (\Throwable $e) {
			$this->writeLog('자동 취소 통신 실패', ['moid' => $moid, 'exception' => get_class($e)], 'critical');

			return false;
		}
	}

	private function ediDate(): string
	{
		return now('Asia/Seoul')->format('YmdHis');
	}

	private function requestSignData(string $ediDate, string|int $amt): string
	{
		return hash('sha256', $ediDate.$this->mid.$amt.$this->merchant);
	}

	private function verifyAuthSignature(string $authToken, string $mid, string $amt, ?string $signature): bool
	{
		if (!$signature) {
			return false;
		}

		return hash_equals(hash('sha256', $authToken.$mid.$amt.$this->merchant), strtolower($signature));
	}

	private function approvalPayload(string $txTid, string $authToken, string $mid, string $amt): array
	{
		$ediDate = $this->ediDate();

		return [
			'TID' => $txTid,
			'AuthToken' => $authToken,
			'MID' => $mid,
			'Amt' => $amt,
			'EdiDate' => $ediDate,
			'SignData' => hash('sha256', $authToken.$mid.$amt.$ediDate.$this->merchant),
			'CharSet' => 'utf-8',
		];
	}

	private function approve(string $nextAppUrl, array $payload): array
	{
		$this->assertNicepayUrl($nextAppUrl);

		return $this->post($nextAppUrl, $payload);
	}

	public function netCancel(string $netCancelUrl, array $payload): array
	{
		$this->assertNicepayUrl($netCancelUrl);

		return $this->post($netCancelUrl, $payload + ['NetCancel' => '1']);
	}

	public function verifyResponseSignature(string $tid, string $mid, string $amt, ?string $signature): bool
	{
		if (!$signature) {
			return false;
		}

		return hash_equals(hash('sha256', $tid.$mid.$amt.$this->merchant), strtolower($signature));
	}

	private function assertNicepayUrl(string $url): void
	{
		$parts = parse_url($url);
		$host = strtolower($parts['host'] ?? '');
		$suffix = 'nicepay.co.kr';
		$ok = ($parts['scheme'] ?? '') == 'https' && ($host == $suffix || str_ends_with($host, '.'.$suffix));

		if (!$ok) {
			throw new InvalidArgumentException('허용되지 않은 NICEPAY URL 입니다.');
		}
	}

	private function post(string $url, array $data): array
	{
		$response = Http::asForm()
			->connectTimeout(15)
			->timeout(30)
			->post($url, $data)
			->throw();

		$json = $response->json();

		if (!is_array($json)) {
			throw new RuntimeException('NICEPAY 응답을 해석할 수 없습니다.');
		}

		return $json;
	}

	public function cancel(string $tid, string|int $cancelAmt, bool $partial = false, ?string $cancelMsg = null, ?string $moid = null): array
	{
		$this->profile();
		$ediDate = $this->ediDate();
		$data = [
			'TID' => $tid,
			'MID' => $this->mid,
			'Moid' => $moid ?: 'cancel_'.$tid,
			'CancelAmt' => $cancelAmt,
			'CancelMsg' => $cancelMsg ?: '고객요청',
			'PartialCancelCode' => $partial ? '1' : '0',
			'EdiDate' => $ediDate,
			'SignData' => hash('sha256', $this->mid.$cancelAmt.$ediDate.$this->merchant),
			'CharSet' => 'utf-8',
		];

		try {
			$result = $this->post(config('site.nicepay.cancel_url'), $data);
			$this->writeLog('취소 응답 수신', ['moid' => $data['Moid'], 'code' => $result['ResultCode'] ?? null]);

			return $result;
		} catch (\Throwable $e) {
			$this->writeLog('취소 통신 오류', ['moid' => $data['Moid'], 'exception' => get_class($e)], 'error');
			throw $e;
		}
	}

	public function isPaySuccess(array $result): bool
	{
		return in_array((string) ($result['ResultCode'] ?? ''), ['3001', '4000', '4100', 'A000'], true);
	}

	public function isCancelSuccess(array $result): bool
	{
		return in_array((string) ($result['ResultCode'] ?? ''), ['2001', '2211'], true);
	}

	private function writeLog(string $message, array $context = [], string $level = 'info'): void
	{
		\Illuminate\Support\Facades\Log::build([
			'driver' => 'daily',
			'path' => storage_path('logs/nicepay/nicepay.log'),
			'level' => 'debug',
			'days' => 30,
		])->log($level, $message, $context);
	}
}
