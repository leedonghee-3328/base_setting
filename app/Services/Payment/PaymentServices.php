<?php

namespace App\Services\Payment;

use App\Models\Fee;
use App\Services\AppServices;
use App\Services\Inicis\INISServices;
use App\Services\Kcp\KcpServices;
use App\Services\Nicepay\NicepayServices;
use App\Services\Toss\TossServices;
use Illuminate\Http\Request;

class PaymentServices extends AppServices
{
	public function driver(): string
	{
		$driver = (string) config('site.payment.driver');

		if (!in_array($driver, ['inicis', 'kcp', 'toss', 'nicepay'], true)) {
			return 'inicis';
		}

		return $driver;
	}

	public function initService(Request $request)
	{
		if (!thisPK()) {
			return $this->buildAlert('로그인 후 결제할 수 있습니다.');
		}

		$sids = array_values(array_filter(explode(',', (string) $request->sid)));
		$fees = Fee::whereIn('sid', $sids)->where('user_sid', thisPK())->get();

		if ($fees->isEmpty() || $fees->count() != count($sids)) {
			return $this->buildAlert('결제할 회비를 찾을 수 없습니다.');
		}

		$feeConfig = getConfig('fee');
		$titles = [];
		$amount = 0;

		foreach ($fees as $fee) {
			if ($fee->payment_status == 'Y') {
				return $this->buildAlert('이미 납부된 회비가 포함되어 있습니다.');
			}

			$titles[] = $fee->year.'년 '.($feeConfig['category'][$fee->category] ?? '');
			$amount += (int) $fee->price;
		}

		if ($amount < 1) {
			return $this->buildAlert('결제 금액이 없습니다.');
		}

		$user = thisUser();
		$order = [
			'driver' => $this->driver(),
			'ordr' => 'FEE'.thisPK().date('YmdHis'),
			'amount' => $amount,
			'sids' => implode(',', $sids),
			'goodname' => mb_substr(implode(', ', $titles), 0, 80),
			'buyername' => $user->name_kr ?? '',
			'buyertel' => str_replace('-', '', (string) ($user->phone ?? '')),
			'buyeremail' => $user->email ?? '',
			'user_sid' => thisPK(),
		];

		session(['pg.order' => $order]);

		$request->merge([
			'price' => $order['amount'],
			'goodname' => $order['goodname'],
			'buyername' => $order['buyername'],
			'buyertel' => $order['buyertel'],
			'buyeremail' => $order['buyeremail'],
		]);

		return match ($order['driver']) {
			'kcp' => (new KcpServices())->open($order),
			'toss' => (new TossServices())->open($order),
			'nicepay' => (new NicepayServices())->open($order),
			default => (new INISServices())->INISInitService($request),
		};
	}
}
