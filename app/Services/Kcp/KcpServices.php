<?php

namespace App\Services\Kcp;

use App\Services\AppServices;
use App\Services\Mypage\FeeServices;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class KcpServices extends AppServices
{
	// 테스트·운영 설정
	public function profile(): array
	{
		$mode = config('site.kcp.mode') == 'live' && !masterIp() ? 'live' : 'test';

		return config('site.kcp.'.$mode);
	}

	public function open(array $order)
	{
		$profile = $this->profile();

		if ($profile['site_cd'] == '') {
			return $this->buildAlert('KCP 상점 정보가 없습니다.');
		}

		if (isMobile()) {
			$registered = $this->tradeRegister(
				$order['ordr'],
				(int) $order['amount'],
				$order['goodname'],
				route('kcp.result'),
				(string) request()->userAgent()
			);

			if (($registered['Code'] ?? '') != '0000' || empty($registered['PayUrl'])) {
				$this->writeLog('trade', $order, '모바일 거래등록 실패', $registered);

				return $this->buildAlert($registered['Message'] ?? 'KCP 거래등록에 실패했습니다.');
			}

			return $this->returnJsonData('append', [
				$this->ajaxActionHtml('body', view('common.kcp.mobile', [
					'order' => $order,
					'profile' => $profile,
					'registered' => $registered,
					'retUrl' => route('kcp.result'),
				])->render()),
			]);
		}

		return $this->returnJsonData('append', [
			$this->ajaxActionHtml('body', view('common.kcp.form', [
				'order' => $order,
				'profile' => $profile,
				'resultUrl' => route('kcp.result'),
			])->render()),
		]);
	}

	public function approve(Request $request): array
	{
		$order = session('pg.order');

		if (empty($order) || ($order['ordr'] ?? '') != $request->ordr_idxx) {
			return ['ok' => false, 'msg' => '결제 정보가 만료되었습니다.'];
		}

		if (($request->res_cd ?? '') != '' && $request->res_cd != '0000' && $request->enc_data == '') {
			return ['ok' => false, 'msg' => $request->res_msg ?: '결제가 취소되었습니다.'];
		}

		$pay = $this->requestPay($request, $order['ordr'], (int) $order['amount']);
		$this->writeLog('approve', $order, '', $this->safePay($pay));

		if (($pay['res_cd'] ?? '') != '0000') {
			return ['ok' => false, 'msg' => $pay['res_msg'] ?? 'KCP 승인에 실패했습니다.'];
		}

		$paid = (int) ($pay['amount'] ?? $order['amount']);
		$result = (new FeeServices())->markCardPaid(
			$order['sids'],
			$paid,
			(string) ($pay['tno'] ?? ''),
			$order['ordr'],
			'0000',
			(string) ($pay['res_msg'] ?? '성공')
		);

		session()->forget('pg.order');

		return [
			'ok' => data_get($result, 'alert.case') == true,
			'msg' => data_get($result, 'alert.msg', '결제 처리에 실패했습니다.'),
		];
	}

	// KCP API 호출
	public function postJson(string $url, array $body): array
	{
		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL, $url);
		curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json', 'charset=utf-8']);
		curl_setopt($ch, CURLOPT_POST, 1);
		curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($body));
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
		curl_setopt($ch, CURLOPT_TIMEOUT, 20);
		$raw = curl_exec($ch);
		curl_close($ch);

		$decoded = json_decode((string) $raw, true);

		return is_array($decoded) ? $decoded : [];
	}

	// 카드 승인 요청
	public function requestPay(Request $request, string $ordr, int $amount): array
	{
		$profile = $this->profile();

		return $this->postJson($profile['api_url'], [
			'tran_cd' => $request->tran_cd,
			'site_cd' => $profile['site_cd'],
			'kcp_cert_info' => config('site.kcp.cert_info'),
			'enc_data' => $request->enc_data,
			'enc_info' => $request->enc_info,
			'ordr_mony' => (string) $amount,
			'ordr_no' => $ordr,
			'pay_type' => config('site.kcp.pay_type'),
		]);
	}

	// 모바일 거래등록 요청
	public function tradeRegister(string $ordr, int $amount, string $goodName, string $retUrl, string $userAgent): array
	{
		$profile = $this->profile();

		return $this->postJson($profile['trade_url'], [
			'site_cd' => $profile['site_cd'],
			'ordr_idxx' => $ordr,
			'good_mny' => (string) $amount,
			'good_name' => $goodName,
			'pay_method' => 'CARD',
			'Ret_URL' => $retUrl,
			'user_agent' => $userAgent,
		]);
	}

	// 주문 서명
	public function sign(string $payload): string
	{
		return hash_hmac('sha256', $payload, (string) config('app.key'));
	}

	// 주문 서명 확인
	public function checkSign(string $payload, string $token): bool
	{
		if ($token == '') {
			return false;
		}

		return hash_equals($this->sign($payload), $token);
	}

	// 민감정보 제외
	public function safePay(array $pay): array
	{
		unset($pay['enc_data'], $pay['enc_info'], $pay['kcp_cert_info'], $pay['approvalKey'], $pay['PayUrl']);

		return $pay;
	}

	// 결제 로그 저장
	public function writeLog(string $step, array $order, string $message = '', array $pay = []): void
	{
		Log::info('KCP '.$step, [
			'ordr' => $order['ordr'] ?? '',
			'amount' => $order['amount'] ?? null,
			'message' => $message,
			'res_cd' => $pay['res_cd'] ?? ($pay['Code'] ?? ''),
			'res_msg' => $pay['res_msg'] ?? ($pay['Message'] ?? ''),
			'tno' => $pay['tno'] ?? '',
		]);
	}
}
