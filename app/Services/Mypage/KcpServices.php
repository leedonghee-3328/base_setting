<?php

namespace App\Services\Mypage;

use App\Models\Fee;
use App\Models\KcpLog;
use App\Services\AppServices;
use App\Services\MailRealSendServices;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class KcpServices extends AppServices
{
    // 결제창 주문정보
    public function orderReady(array $sids, int $amount, string $goodName): ?array
    {
        $user = thisUser();
        if (empty($user) || $amount < 1 || empty($sids)) {
            return null;
        }

        $sidText = implode(',', $sids);
        $ordr = 'FEE'.date('YmdHis').$user->sid;
        $profile = $this->profile();

        return [
            'site_cd' => $profile['site_cd'],
            'site_name' => $profile['site_name'],
            'js_url' => $profile['js_url'],
            'ordr_idxx' => $ordr,
            'good_mny' => $amount,
            'good_name' => mb_substr($goodName, 0, 40),
            'buyr_name' => $user->name_kr ?? '',
            'buyr_tel2' => $user->phone ?? '',
            'buyr_mail' => $user->email ?? '',
            'param_opt_1' => $user->sid,
            'param_opt_2' => $sidText,
            'param_opt_3' => $this->sign($user->sid, $sidText, $amount, $ordr),
        ];
    }

    // 카드 승인
    public function approveService(Request $request): array
    {
        $order = $this->checkedOrder($request);
        if (empty($order['ok'])) {
            $this->logRequestFail($request, $order['message'] ?? '');

            return $order;
        }
        if (empty($request->enc_data) || empty($request->enc_info) || empty($request->tran_cd)) {
            return $this->loggedFail($order, '카드 인증 정보가 없습니다.');
        }

        $pay = $this->safePay($this->requestPay($request, $order));
        if (($pay['res_cd'] ?? '') != '0000' || empty($pay['tno'])) {
            return $this->loggedFail($order, $pay['res_msg'] ?? '카드 승인에 실패했습니다.', $pay);
        }
        if (isset($pay['amount']) && (int) $pay['amount'] != $order['amount']) {
            return $this->loggedFail($order, '승인 금액이 회비 합계와 다릅니다.', $pay);
        }

        $this->writeLog('approve', $order, $pay['res_msg'] ?? '', $pay);

        return $this->finishPaid($order, $pay);
    }

    // 모바일 거래등록
    public function tradeService(Request $request): array
    {
        $order = $this->checkedOrder($request);
        if (empty($order['ok'])) {
            $this->logRequestFail($request, $order['message'] ?? '');

            return $order;
        }

        $reg = $this->postJson($this->profile()['trade_url'], [
            'site_cd' => $this->profile()['site_cd'],
            'ordr_idxx' => $order['ordr'],
            'good_mny' => (string) $order['amount'],
            'good_name' => $order['good_name'],
            'pay_method' => 'CARD',
            'Ret_URL' => route('fee.kcp'),
            'user_agent' => (string) $request->userAgent(),
        ]);
        $safe = $this->safePay($reg);
        if (($reg['Code'] ?? '') != '0000' || empty($reg['PayUrl']) || empty($reg['approvalKey'])) {
            return $this->loggedFail($order, $reg['Message'] ?? '카드 거래등록에 실패했습니다.', $safe);
        }

        $this->writeLog('trade', $order, '', $safe);

        return [
            'ok' => true,
            'message' => '',
            'order' => $order,
            'approvalKey' => $reg['approvalKey'],
            'PayUrl' => $reg['PayUrl'],
            'site_cd' => $this->profile()['site_cd'],
            'site_name' => $this->profile()['site_name'],
        ];
    }

    // 승인 후 회비 완납
    private function finishPaid(array $order, array $pay): array
    {
        $saved = $this->runTransaction('사용자 - 회비 카드결제', function () use ($order, $pay) {
            foreach ($order['fees'] as $fee) {
                $this->markPaid($fee, $order, $pay);
            }

            return true;
        });
        if ($saved !== true) {
            $message = '결제는 승인되었으나 회비 반영에 실패했습니다. 거래번호 '.$pay['tno'];

            return $this->loggedFail($order, $message, $pay);
        }

        $this->writeLog('paid', $order, '카드결제가 완료되었습니다.', $pay);
        $this->sendPaidMail($order);

        return ['ok' => true, 'message' => '카드결제가 완료되었습니다.'];
    }

    // 회비 완납 반영
    private function markPaid(Fee $fee, array $order, array $pay): void
    {
        $fee->resultCode = $pay['res_cd'] ?? '';
        $fee->resultMsg = $pay['res_msg'] ?? '';
        $fee->TotPrice = $order['amount'];
        $fee->MOID = $order['ordr'];
        $fee->tid = $pay['tno'];
        $fee->payment_method = 'C';
        $fee->payment_status = 'Y';
        $fee->payment_date = date('Y-m-d H:i:s');
        $fee->update();
    }

    // 결제완료 메일
    private function sendPaidMail(array $order): void
    {
        $fee = $order['fees']->first();
        $fee->load('user');
        $titles = [];
        foreach ($order['fees'] as $row) {
            $titles[] = $row->year.'년 '.(getConfig('fee')['category'][$row->category] ?? '');
        }

        $mailResult = (new MailRealSendServices())->mailSendService([
            'receiver_name' => optional($fee->user)->name_kr ?? '',
            'receiver_email' => optional($fee->user)->email ?? '',
            'body' => view('template.fee-ok', [
                'fee' => $fee,
                'title_str' => implode(',', $titles),
                'tot_price' => $order['amount'],
            ])->render(),
        ], 'fee-ok');

        if ($mailResult != 'suc') {
            Log::error('회비 카드결제 메일 발송 실패', ['sid' => $fee->sid]);
        }
    }

    // 주문·회비 확인
    private function checkedOrder(Request $request): array
    {
        $userSid = (int) $request->param_opt_1;
        $sidText = (string) $request->param_opt_2;
        $ordr = (string) $request->ordr_idxx;
        $posted = (int) $request->good_mny;
        $token = (string) $request->param_opt_3;

        if ($userSid < 1 || !$this->checkSign($userSid, $sidText, $posted, $ordr, $token)) {
            return $this->fail('결제 정보가 올바르지 않습니다.');
        }
        if (thisPK() > 0 && thisPK() != $userSid) {
            return $this->fail('로그인 회원과 결제 정보가 다릅니다.');
        }

        $sids = array_values(array_filter(explode(',', $sidText)));
        $fees = Fee::whereIn('sid', $sids)->where([
            'user_sid' => $userSid,
            'del' => 'N',
            'payment_status' => 'N',
        ])->get();
        $amount = (int) $fees->sum('price');
        if ($fees->count() != count($sids) || $amount != $posted || $amount < 1) {
            return $this->fail('결제할 회비 내역이 없습니다.');
        }

        return [
            'ok' => true,
            'fees' => $fees,
            'amount' => $amount,
            'ordr' => $ordr,
            'good_name' => (string) $request->good_name,
            'buyr_name' => (string) $request->buyr_name,
            'buyr_tel2' => (string) $request->buyr_tel2,
            'buyr_mail' => (string) $request->buyr_mail,
            'userSid' => $userSid,
            'sidText' => $sidText,
            'token' => $token,
        ];
    }

    // KCP 승인 요청
    private function requestPay(Request $request, array $order): array
    {
        $profile = $this->profile();

        return $this->postJson($profile['api_url'], [
            'tran_cd' => $request->tran_cd,
            'site_cd' => $profile['site_cd'],
            'kcp_cert_info' => config('site.kcp.cert_info'),
            'enc_data' => $request->enc_data,
            'enc_info' => $request->enc_info,
            'ordr_mony' => (string) $order['amount'],
            'ordr_no' => $order['ordr'],
            'pay_type' => config('site.kcp.pay_type'),
        ]);
    }

    // KCP API 호출
    private function postJson(string $url, array $body): array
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

    // 테스트·운영 설정
    private function profile(): array
    {
        $mode = config('site.kcp.mode') == 'live' ? 'live' : 'test';

        return config('site.kcp.'.$mode);
    }

    // 주문 서명
    private function sign(int $userSid, string $sidText, int $amount, string $ordr): string
    {
        $payload = $userSid.'|'.$sidText.'|'.$amount.'|'.$ordr;

        return hash_hmac('sha256', $payload, (string) config('app.key'));
    }

    // 주문 서명 확인
    private function checkSign(int $userSid, string $sidText, int $amount, string $ordr, string $token): bool
    {
        if ($token == '') {
            return false;
        }

        return hash_equals($this->sign($userSid, $sidText, $amount, $ordr), $token);
    }

    // 실패 응답
    private function fail(string $message): array
    {
        return ['ok' => false, 'message' => $message];
    }

    // 실패 로그 후 응답
    private function loggedFail(array $order, string $message, array $pay = []): array
    {
        $this->writeLog('fail', $order, $message, $pay);

        return $this->fail($message);
    }

    // 요청값으로 실패 로그
    private function logRequestFail(Request $request, string $message): void
    {
        $this->writeLog('fail', [
            'userSid' => (int) $request->param_opt_1,
            'ordr' => (string) $request->ordr_idxx,
            'sidText' => (string) $request->param_opt_2,
            'amount' => (int) $request->good_mny,
        ], $message);
    }

    // 결제 로그 저장
    private function writeLog(string $step, array $order, string $message = '', array $pay = []): void
    {
        try {
            $row = new KcpLog();
            $row->setByData([
                'user_sid' => $order['userSid'] ?? null,
                'ordr_idxx' => $order['ordr'] ?? '',
                'fee_sids' => $order['sidText'] ?? '',
                'amount' => $order['amount'] ?? null,
                'step' => $step,
                'res_cd' => $pay['res_cd'] ?? ($pay['Code'] ?? ''),
                'res_msg' => $pay['res_msg'] ?? ($pay['Message'] ?? ''),
                'tno' => $pay['tno'] ?? '',
                'message' => $message,
                'response' => $pay,
            ]);
            $row->save();
        } catch (\Throwable $e) {
            Log::error('KCP 로그 저장 실패', ['step' => $step, 'error' => $e->getMessage()]);
        }
    }

    // 민감정보 제외
    private function safePay(array $pay): array
    {
        unset($pay['enc_data'], $pay['enc_info'], $pay['kcp_cert_info'], $pay['approvalKey'], $pay['PayUrl']);

        return $pay;
    }
}
