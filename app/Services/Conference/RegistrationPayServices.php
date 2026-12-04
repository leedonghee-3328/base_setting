<?php

namespace App\Services\Conference;

use App\Models\Conference;
use App\Models\ConferenceRegistration;
use App\Services\Kcp\KcpServices;
use Illuminate\Http\Request;

class RegistrationPayServices extends EventServices
{
	private $kcp;

	public function __construct()
	{
		$this->kcp = new KcpServices();
	}

	public function orderReady(ConferenceRegistration $entry): array
	{
		$profile = $this->kcp->profile();
		$amount = (int) $entry->amount;
		$ordr = 'REG' . $entry->sid . date('His');
		$entry->load('conference');

		return [
			'site_cd' => $profile['site_cd'],
			'site_name' => $profile['site_name'],
			'js_url' => $profile['js_url'],
			'ordr_idxx' => $ordr,
			'good_mny' => $amount,
			'good_name' => mb_substr((string) $entry->conference->name, 0, 40),
			'buyr_name' => $entry->name_kr ?? '',
			'buyr_tel2' => $entry->phone ?? '',
			'buyr_mail' => $entry->email ?? '',
			'param_opt_1' => $entry->sid,
			'param_opt_2' => $amount,
			'param_opt_3' => $this->kcp->sign($entry->sid . '|' . $amount . '|' . $ordr),
		];
	}

	public function approveService(Request $request): array
	{
		$order = $this->checkedOrder($request);
		if (empty($order['ok'])) {
			return $order;
		}
		if (empty($request->enc_data) || empty($request->enc_info) || empty($request->tran_cd)) {
			return $this->fail($order, '카드 인증 정보가 없습니다.');
		}

		$pay = $this->kcp->safePay($this->kcp->requestPay($request, $order['ordr'], $order['amount']));
		if (($pay['res_cd'] ?? '') != '0000' || empty($pay['tno'])) {
			return $this->fail($order, $pay['res_msg'] ?? '카드 승인에 실패했습니다.');
		}
		if (isset($pay['amount']) && (int) $pay['amount'] != $order['amount']) {
			return $this->fail($order, '승인 금액이 등록비와 다릅니다.');
		}

		return $this->finishPaid($order, $pay);
	}

	public function tradeService(Request $request)
	{
		$order = $this->checkedOrder($request);
		if (empty($order['ok'])) {
			return $order;
		}

		$reg = $this->kcp->tradeRegister(
			$order['ordr'],
			$order['amount'],
			$order['good_name'],
			route('event.kcp'),
			(string) $request->userAgent()
		);
		if (($reg['Code'] ?? '') != '0000' || empty($reg['PayUrl']) || empty($reg['approvalKey'])) {
			return $this->fail($order, $reg['Message'] ?? '카드 거래등록에 실패했습니다.');
		}

		return [
			'ok' => true,
			'order' => $order,
			'approvalKey' => $reg['approvalKey'],
			'PayUrl' => $reg['PayUrl'],
			'site_cd' => $this->kcp->profile()['site_cd'],
			'site_name' => $this->kcp->profile()['site_name'],
		];
	}

	private function finishPaid(array $order, array $pay): array
	{
		$entry = $order['entry'];
		$wasSubmitted = $entry->submit_status == Conference::code('submitted');
		$saved = $this->runTransaction('사용자 - 사전등록 카드결제', function () use ($order, $pay) {
			$locked = ConferenceRegistration::with('conference')->where('sid', $order['entry']->sid)->lockForUpdate()->first();
			if (!$locked || !$locked->conference) {
				return null;
			}

			$data = [
				'submit_status' => Conference::code('submitted'),
				'payment_method' => Conference::code('card'),
				'payment_status' => Conference::code('paid'),
				'paid_at' => now(),
				'tid' => $pay['tno'],
			];
			if (empty($locked->receipt_no)) {
				$data['receipt_no'] = $locked->conference->nextReceipt($this->kind('reg'));
			}
			$locked->setByData($data);
			$locked->save();

			return $locked;
		});
		if (!($saved instanceof ConferenceRegistration)) {
			return $this->fail($order, '결제는 승인되었으나 접수 반영에 실패했습니다. 거래번호 ' . ($pay['tno'] ?? ''));
		}

		$this->rememberSlot($saved->conference, $this->slot('reg', 'draft'), $saved->sid);
		if (!$wasSubmitted) {
			(new RegistrationWriteServices())->sendMail($saved->conference, $saved);
		}

		return [
			'ok' => true,
			'message' => '사전등록이 완료 되었습니다.',
			'redirect' => route('event.registration.complete', ['code' => $saved->conference->code]),
		];
	}

	private function checkedOrder(Request $request): array
	{
		$entry = ConferenceRegistration::with('conference')->find((int) $request->param_opt_1);
		$ordr = (string) $request->ordr_idxx;
		$amount = (int) ($entry->amount ?? 0);
		$token = (string) $request->param_opt_3;
		$fail = [
			'ok' => false,
			'message' => '결제 정보를 확인할 수 없습니다.',
			'redirect' => $entry ? route('event.registration.preview', ['code' => $entry->conference->code]) : '/',
		];

		if (!$entry || $amount < 1) {
			return $fail;
		}
		if (!$this->kcp->checkSign($entry->sid . '|' . $amount . '|' . $ordr, $token)) {
			return $fail;
		}
		if ((int) $request->good_mny != $amount) {
			return $fail;
		}
		if ($entry->payment_status == Conference::code('paid') || $entry->payment_status == Conference::code('cancel')) {
			$fail['message'] = '이미 처리된 접수입니다.';

			return $fail;
		}

		return [
			'ok' => true,
			'entry' => $entry,
			'ordr' => $ordr,
			'amount' => $amount,
			'token' => $token,
			'good_name' => mb_substr((string) $entry->conference->name, 0, 40),
			'redirect' => route('event.registration.preview', ['code' => $entry->conference->code]),
		];
	}

	private function fail(array $order, string $message): array
	{
		return [
			'ok' => false,
			'message' => $message,
			'redirect' => $order['redirect'] ?? '/',
		];
	}
}
