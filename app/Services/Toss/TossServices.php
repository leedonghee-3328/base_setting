<?php

namespace App\Services\Toss;

use App\Services\AppServices;
use App\Services\Mypage\FeeServices;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class TossServices extends AppServices
{
	public function profile(): array
	{
		$mode = config('site.toss.mode') == 'live' && !masterIp() ? 'live' : 'test';

		return config('site.toss.'.$mode);
	}

	public function open(array $order)
	{
		$profile = $this->profile();

		if ($profile['client_key'] == '' || $profile['secret_key'] == '') {
			return $this->buildAlert('토스페이먼츠 키가 없습니다.');
		}

		return $this->returnJsonData('append', [
			$this->ajaxActionHtml('body', view('toss.tosspayments', [
				'clientKey' => $profile['client_key'],
				'tossPaymentsData' => [
					'amount' => (int) $order['amount'],
					'orderId' => $order['ordr'],
					'orderName' => $order['goodname'],
					'customerName' => $order['buyername'],
					'successUrl' => route('toss.success'),
					'failUrl' => route('toss.fail'),
				],
			])->render()),
		]);
	}

	public function success(Request $request): array
	{
		$order = session('pg.order');

		if (empty($order) || ($order['ordr'] ?? '') != $request->orderId) {
			return ['ok' => false, 'msg' => '결제 정보가 만료되었습니다.'];
		}

		if ((int) $request->amount != (int) $order['amount']) {
			return ['ok' => false, 'msg' => '결제 금액이 회비와 다릅니다.'];
		}

		$profile = $this->profile();
		$confirmed = $this->confirm(
			(string) $request->paymentKey,
			(string) $request->orderId,
			(int) $request->amount,
			(string) $profile['secret_key']
		);

		if (($confirmed['http'] ?? 0) != 200) {
			Log::info('Toss 승인 실패', [
				'ordr' => $order['ordr'],
				'code' => $confirmed['body']['code'] ?? '',
				'message' => $confirmed['body']['message'] ?? '',
			]);

			return ['ok' => false, 'msg' => $confirmed['body']['message'] ?? '토스 결제 승인에 실패했습니다.'];
		}

		$body = $confirmed['body'];

		if ((int) ($body['totalAmount'] ?? 0) != (int) $order['amount']) {
			return ['ok' => false, 'msg' => '승인 금액이 회비와 다릅니다.'];
		}

		$result = (new FeeServices())->markCardPaid(
			$order['sids'],
			(int) $body['totalAmount'],
			(string) ($body['paymentKey'] ?? ''),
			$order['ordr'],
			'0000',
			'성공'
		);

		session()->forget('pg.order');

		return [
			'ok' => data_get($result, 'alert.case') == true,
			'msg' => data_get($result, 'alert.msg', '결제 처리에 실패했습니다.'),
		];
	}

	private function confirm(string $paymentKey, string $orderId, int $amount, string $secretKey): array
	{
		$ch = curl_init(config('site.toss.api_url').'confirm');
		curl_setopt_array($ch, [
			CURLOPT_POST => true,
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_HTTPHEADER => [
				'Authorization: Basic '.base64_encode($secretKey.':'),
				'Content-Type: application/json',
			],
			CURLOPT_POSTFIELDS => json_encode([
				'paymentKey' => $paymentKey,
				'orderId' => $orderId,
				'amount' => $amount,
			]),
			CURLOPT_TIMEOUT => 20,
		]);

		$raw = curl_exec($ch);
		$http = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
		curl_close($ch);

		$body = json_decode((string) $raw, true);

		return [
			'http' => $http,
			'body' => is_array($body) ? $body : [],
		];
	}
}
