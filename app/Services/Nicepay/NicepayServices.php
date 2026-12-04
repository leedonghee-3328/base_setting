<?php

namespace App\Services\Nicepay;

use App\Models\RegistrationApply;
use App\Models\NicepayResult;
use App\Services\AppServices;
use InvalidArgumentException;
use RuntimeException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;

/**
 * Class NicepayServices
 * @package App\Services
 */
class NicepayServices extends AppServices
{
    private $mode = 'TEST'; // LIVE, TEST
    private $mid;
    private $merchant;
    private $CHANCEL_URL = 'https://pg-api.nicepay.co.kr/webapi/cancel_process.jsp';

    public function __construct()
    {
        $this->mid = env("NICEPAY_MID_{$this->mode}");
        $this->merchant = env("NICEPAY_MERCHANTKEY_{$this->mode}");
    }

    public function callPaymentForm($pay_type, $data)
    {
        $appName = env('APP_NAME');

        $ediDate = $this->ediDate();
        $actionUrl = url("api/nicepay/{$pay_type}/result");
        $returnUrl = url("api/nicepay/{$pay_type}/result");

        switch ($pay_type) {
            case 'REG': // 사전등록
            case 'ONSITE': // 현장등록
                $registration = $data;
                $user = $registration->user;

                $amt = $registration->tot_price;
                $moid = $this->makeOrderId($registration->getKey());
                $goods_name = ($pay_type === 'ONSITE')
                    ? "{$appName} On-Site"
                    : "{$appName} Registration";

                $order = [
                    'amt' => $amt,
                    'moid' => $moid,
                    'goods_name' => $goods_name,
                    'buyer_name' => $user->getNameEn(),
                    'buyer_email' => $user->uid ?? '',
                    'buyer_tel' => '',
                ];
                break;

            case 'AUDIT': // 심사용

//                $amt = 1000;
                $amt = 120000;
                $moid = $this->makeOrderId(1);
                $order = [
                    'amt' => $amt,
                    'moid' => $moid,
                    'goods_name' => "{$appName} Registration AUDIT",
//                    'buyer_name' => 'AUDIT TEST',
                    'buyer_name' => 'Yu jin Lee',
                    'buyer_email' => 'yang2387@naver.com',
                    'buyer_tel' => '',
                ];
                break;

            default:
                return errorRedirect('reload', '허용되지 않은 접근');
        }


        $this->writeLog('결제 요청 생성', ['moid' => $moid, 'amt' => $amt, 'pay_type' => $pay_type]);

        $nicePay = new NicepayResult();
        $nicePay->payType = $pay_type;
        $nicePay->orderId = $moid;
        $nicePay->amount = $amt;
        $nicePay->save();

        $payform = view('nicepay.payform', [
            'order' => $order,
            'mid' => $this->mid,
            'ediDate' => $ediDate,
            'signData' => $this->requestSignData($ediDate, $amt),
            'actionUrl' => $actionUrl,
            'returnUrl' => $returnUrl, // 모바일 결제창 전용 (절대경로)
        ])->render();

        return $this->returnJsonData('payform', $payform);
    }

    /** 인증 결과 수신 + 승인 요청 (payResult) */
    public function resultAction(Request $request)
    {
        $pay_type = $request->pay_type; // 결제 구분

        $authResultCode = (string)$request->input('AuthResultCode');
        $authResultMsg = (string)$request->input('AuthResultMsg');

        // 인증 실패
        if ($authResultCode !== '0000') {
            $this->writeLog('인증 실패', ['code' => $authResultCode], 'warning');
            return $this->resultView('인증 실패');
        }

        $nextAppUrl = (string)$request->input('NextAppURL');
        $netCancelUrl = (string)$request->input('NetCancelURL');

        $txTid = (string)$request->input('TxTid');
        $authToken = (string)$request->input('AuthToken');

        $mid = (string)$request->input('MID');
        $moid = (string)$request->input('Moid');
        $amt = (string)$request->input('Amt');

        if (!$nextAppUrl || !$netCancelUrl || !$txTid || !$authToken || !$mid || !$moid || $amt === '') {
            $this->writeLog('필수 파라미터 누락', ['moid' => $moid], 'warning');
            return $this->resultView('잘못된 요청 ERROR1');
        }

        // 1) 우리 상점의 요청인지 확인
        if ($mid !== $this->mid) {
            $this->writeLog('상점 아이디 불일치', ['moid' => $moid], 'warning');
            return $this->resultView('잘못된 요청 ERROR2');
        }

        // 2) 인증 응답 Signature 검증
        if (!$this->verifyAuthSignature($authToken, $mid, $amt, $request->input('Signature'))) {
            $this->writeLog('인증 응답 Signature 검증 실패', ['moid' => $moid], 'warning');
            return $this->resultView('비정상 거래 ERROR1');
        }

        // 결제 정보 호출
        $nicePay = NicepayResult::where(['orderId' => $moid, 'payType' => $pay_type])->first();

        if (!$nicePay) {
            $this->writeLog('결제정보 없음', ['moid' => $moid, 'payType' => $pay_type], 'warning');
            return $this->resultView('비정상 거래 ERROR2');
        }

        // 3) 주문 금액 검증 (클라이언트가 보낸 Amt 를 그대로 믿지 않는다)
        $expectedAmt = $nicePay->amount; // 실서비스: DB 주문 조회로 대체

        if ($expectedAmt === null || (string)$expectedAmt !== $amt) {
            $this->writeLog('주문 금액 검증 실패', ['moid' => $moid, 'expected_amt' => $expectedAmt, 'amt' => $amt], 'warning');
            return $this->resultView('비정상 거래 ERROR3');
        }

        // 4) 승인 요청. 통신 예외 발생 시 망취소
        $payload = $this->approvalPayload($txTid, $authToken, $mid, $amt);

        try {
            $result = $this->approve($nextAppUrl, $payload);
        } catch (\Throwable $e) {

            try {
                $netCancel = $this->netCancel($netCancelUrl, $payload);
            } catch (\Throwable $e2) {

                $this->writeLog('망취소 통신 실패', ['moid' => $moid, 'exception' => get_class($e2)], 'critical');
                return $this->resultView('망취소 통신 실패');
            }

            $this->writeLog('승인 통신 오류 및 망취소 응답 수신', ['moid' => $moid, 'code' => $netCancel['ResultCode'] ?? null], 'error');
            return $this->resultView('승인 통신 오류');
        }

        $success = $this->isPaySuccess($result);

        if (!$success) {
            $resultCode = (string)($result['ResultCode'] ?? '');
            $resultMsg = (string)($result['ResultMsg'] ?? '결제 승인 실패');

            // 실패결과 저장
            $nicePay->setByData($pay_type, $result);
            $nicePay->save();
            
            $this->writeLog('결제 승인 실패', [
                'moid' => $moid,
                'payType' => $pay_type,
                'amt' => $amt,
                'code' => $resultCode,
                'msg' => $resultMsg,
            ], 'warning');

            return $this->resultView($resultMsg);
        }

        // 5) 승인 응답 무결성 검증 (Signature, 금액)
        $originRespAmt = (string)($result['Amt'] ?? '');

        $respAmt = (int)($originRespAmt); // 000000001000 앞에 0붙어서 와서 일단 제거
        $respAmt = (string)$respAmt; // 다시 string

        $valid = $respAmt === (string)$expectedAmt
            && $this->verifyResponseSignature(
                (string)($result['TID'] ?? ''),
                (string)($result['MID'] ?? $mid),
                $originRespAmt,
                $result['Signature'] ?? null
            );

        if (!$valid) {
            $this->writeLog('승인 응답 검증 실패', ['moid' => $moid], 'critical');
            return $this->handleAbnormalApproval($result, $moid, (string)$expectedAmt);
        }

        // 결제 데이터 저장
        $nicePay->setByData($pay_type, $result);
        $nicePay->update();

        $this->writeLog('결제 처리 결과', ['moid' => $moid, 'success' => $success], $success ? 'info' : 'warning');

        // 결제 성공
        $orderIdExplode = explode('-', $moid);
        $sid = (int)$orderIdExplode[1];

        switch ($pay_type) {
            case 'REG': // 사전등록
//                $registration = RegistrationApply::where(['sid' => $sid])->first();
//
//                if (!empty($registration->sid)) {
//                    // 접수상태 & 결제 상태 완료로 업데이트 및 결제 정보 업데이트
//                    $registration->update([
//                        'status' => 'C',
//                        'payment_status' => 'C',
//                        'eximbay_fgkey' => $resultData['fgkey'],
//                        'eximbay_transaction_id' => $resultData['transaction_id'],
//                        'eximbay_orderId' => $resultData['order_id'],
//                        'eximbay_amount' => $resultData['amount'],
//                    ]);
//
//                    // 사전등록 완료 메일발송
//                    (new \App\Services\Registration\RegistrationServices())->registrationCompleteMail($registration);
//                    // END 사전등록 완료 메일발송
//                }
//
//                $this->data['complete_url'] = url("registration/complete/{$registration->sid}");
                break;

            case 'ONSITE': // 현장등록
//                $registration = RegistrationApply::where(['sid' => $sid])->first();
//
//                if (!empty($registration->sid)) {
//                    // 접수상태 & 결제 상태 완료로 업데이트 및 결제 정보 업데이트
//                    $registration->update([
//                        'status' => 'C',
//                        'payment_status' => 'C',
//                        'eximbay_fgkey' => $resultData['fgkey'],
//                        'eximbay_transaction_id' => $resultData['transaction_id'],
//                        'eximbay_orderId' => $resultData['order_id'],
//                        'eximbay_amount' => $resultData['amount'],
//                    ]);
//                }
//
//                $this->data['msg'] = "Registration is complete\nPlease proceed with payment at the registration desk.";
//                $this->data['complete_url'] = url("onsite");
                break;

            case 'AUDIT': // 심사용
                return $this->resultView('결제가 완료되었습니다.');

            default:
                return notFoundRedirect();
        }

        // 사전등록 완료처리 & 메일 발송

        $success_url = url('registraion/complete');
        return redirect($success_url);
    }

    private function makeOrderId($key)
    {
        $randomFloat = mt_rand() / mt_getrandmax();

        $randomString = (string)$randomFloat;
        $base64String = base64_encode($randomString);

        return substr($base64String, 0, 15) . '-' . addZero($key, 5);
    }

    /** 전문 생성일시 (YYYYMMDDHHMISS, 한국 시간) */
    private function ediDate(): string
    {
        return now('Asia/Seoul')->format('YmdHis');
    }

    /** 결제 요청 SignData = sha256(EdiDate + MID + Amt + MerchantKey) */
    private function requestSignData(string $ediDate, string|int $amt): string
    {
        return hash('sha256', $ediDate . $this->mid . $amt . $this->merchant);
    }

    /** 인증 응답 Signature 검증 = sha256(AuthToken + MID + Amt + MerchantKey) */
    private function verifyAuthSignature(string $authToken, string $mid, string $amt, ?string $signature): bool
    {
        if (!$signature) {
            return false;
        }

        return hash_equals(hash('sha256', $authToken . $mid . $amt . $this->merchant), strtolower($signature));
    }

    /**
     * 승인 요청 파라미터. 승인과 망취소는 같은 EdiDate/SignData 를 사용해야 하므로 한 번만 만든다.
     * SignData = sha256(AuthToken + MID + Amt + EdiDate + MerchantKey)
     */
    private function approvalPayload(string $txTid, string $authToken, string $mid, string $amt): array
    {
        $ediDate = $this->ediDate();

        return [
            'TID' => $txTid,
            'AuthToken' => $authToken,
            'MID' => $mid,
            'Amt' => $amt,
            'EdiDate' => $ediDate,
            'SignData' => hash('sha256', $authToken . $mid . $amt . $ediDate . $this->merchant),
            'CharSet' => 'utf-8',
        ];
    }

    /** 승인 요청 (서버 to 서버) */
    private function approve(string $nextAppUrl, array $payload): array
    {
        $this->assertNicepayUrl($nextAppUrl);
        return $this->post($nextAppUrl, $payload);
    }

    /** 망취소 요청: 승인 통신 중 예외가 발생했을 때 호출 */
    public function netCancel(string $netCancelUrl, array $payload): array
    {
        $this->assertNicepayUrl($netCancelUrl);
        return $this->post($netCancelUrl, $payload + ['NetCancel' => '1']);
    }

    /** 승인/취소 응답 Signature 검증 = sha256(TID + MID + Amt + MerchantKey) */
    public function verifyResponseSignature(string $tid, string $mid, string $amt, ?string $signature): bool
    {
        if (!$signature) {
            return false;
        }

        return hash_equals(hash('sha256', $tid . $mid . $amt . $this->merchant), strtolower($signature));
    }

    /** 승인 응답 위변조 의심 시 처리 (자동 취소 옵션) */
    private function handleAbnormalApproval(array $result, string $moid, string $expectedAmt)
    {
        try {
            $cancel = $this->cancel((string)($result['TID'] ?? ''), $expectedAmt, false, '위변조 의심 자동취소', $moid);
            return $this->resultView('승인 응답 검증에 실패하여 자동 취소를 요청했습니다.');
        } catch (\Throwable $e) {

            $this->writeLog('자동 취소 통신 실패', ['moid' => $moid, 'exception' => get_class($e)], 'critical');

            return $this->resultView('승인 응답 검증 실패 및 자동 취소 실패. 즉시 수동 취소가 필요합니다.');
        }
    }

    /** 클라이언트가 보낸 URL 로 서명 데이터를 전송하므로, NICEPAY 도메인(https)만 허용 */
    private function assertNicepayUrl(string $url): void
    {
        $parts = parse_url($url);
        $host = strtolower($parts['host'] ?? '');
        $suffix = 'nicepay.co.kr';

        $ok = ($parts['scheme'] ?? '') === 'https' && ($host === $suffix || str_ends_with($host, '.' . $suffix));

        if (!$ok) {
            throw new InvalidArgumentException('허용되지 않은 NICEPAY URL 입니다: ' . $url);
        }
    }

    /** form(x-www-form-urlencoded) POST 후 JSON 응답을 배열로 반환. 실패 시 예외 */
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

    /**
     * 취소 요청
     * SignData = sha256(MID + CancelAmt + EdiDate + MerchantKey)
     */
    public function cancel(
        string     $tid,
        string|int $cancelAmt,
        bool       $partial = false,
        ?string    $cancelMsg = null,
        ?string    $moid = null
    ): array
    {
        $ediDate = $this->ediDate();

        $data = [
            'TID' => $tid,
            'MID' => $this->mid,
            'Moid' => $moid ?: 'cancel_' . $tid,
            'CancelAmt' => $cancelAmt,
            'CancelMsg' => $cancelMsg ?: '고객요청',
            'PartialCancelCode' => $partial ? '1' : '0',
            'EdiDate' => $ediDate,
            'SignData' => hash('sha256', $this->mid . $cancelAmt . $ediDate . $this->merchant),
            'CharSet' => 'utf-8',
        ];

        try {
            $result = $this->post($this->CHANCEL_URL, $data);
            $this->writeLog('취소 응답 수신', ['moid' => $data['Moid'], 'code' => $result['ResultCode'] ?? null]);
            return $result;
        } catch (\Throwable $e) {
            $this->writeLog('취소 통신 오류', ['moid' => $data['Moid'], 'exception' => get_class($e)], 'error');
            throw $e;
        }
    }

    public function isPaySuccess(array $result): bool
    {
        $pay_success_codes = ['3001', '4000', '4100', 'A000']; // 카드, 계좌이체, 가상계좌(발급), 휴대폰
        return in_array((string)($result['ResultCode'] ?? ''), $pay_success_codes, true);
    }

    public function isCancelSuccess(array $result): bool
    {
        $cancel_success_codes = ['2001', '2211']; // 취소 성공, 환불 성공
        return in_array((string)($result['ResultCode'] ?? ''), $cancel_success_codes, true);
    }

    private function writeLog(string $message, array $context = [], string $level = 'info'): void
    {
        Log::build([
            'driver' => 'daily',
            'path' => storage_path('logs/nicepay/nicepay.log'),
            'level' => 'debug',
            'days' => 30,
            'permission' => 0644,
            'locking' => true,
        ])->log($level, $message, $context);
    }

    private function resultView($msg)
    {
        return view('nicepay.result', [
            'msg' => $msg,
        ]);
    }
}