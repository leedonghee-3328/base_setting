<?php

namespace App\Services\Mypage;

use App\Models\User;
use App\Models\Fee;
use App\Models\OldFee;
use App\Services\AppServices;
use App\Services\MailRealSendServices;
use App\Services\CommonServices;
use App\Services\Auth\AuthServices;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Class MypageServices
 * @package App\Services
 */
class FeeServices extends AppServices
{
    public function listService(Request $request)
    {
        $this->data['user'] = thisUser();
        $this->data['list'] = $this->data['user']->fees; // 전체 회비내역
        $this->data['lastFee'] = $this->data['user']->lastFee; // 가장 최근 회비
        $this->data['isLifeMember'] = $this->data['user']->isLifeMember(); // 종신회원 체크

        return $this->data;
    }

    public function upsertService(Request $request)
    {
        $this->feeConfig = getConfig('fee');
        $this->data['user'] = thisUser();

        $fee_sid_arr = explode(',',$request->sid);
        $fee_list = Fee::whereIn('sid', $fee_sid_arr)->get();

        $title_arr = $price_arr = array();
        $tot_price = 0;
        foreach ($fee_list as $key => $fee){
            $title_arr[] = $fee->year.'년 '.$this->feeConfig['category'][$fee->category] ?? '';
            $price_arr[] = $fee->price ?? 0;
            $tot_price += $fee->price ?? 0;
        }
        $this->data['title_arr'] = $title_arr;
        $this->data['price_arr'] = $price_arr;
        $this->data['tot_price'] = $tot_price;

        return $this->data;
    }
    public function receiptService(Request $request)
    {
        $this->feeConfig = getConfig('fee');

        $this->data['user'] = thisUser();

        $fee_list = Fee::where([
            'tid' => $request->tid,
            'user_sid' => thisPK(),
            'payment_status' => 'Y',
        ])->get();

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


    public function dataAction(Request $request)
    {
        return match ($request->case) {
            'payment-create' => $this->paymentCreate($request),
            default => notFoundRedirect(),
        };
    }

    public function markCardPaid(string $sidText, int $paidAmount, string $tid, string $moid, string $resultCode, string $resultMsg)
    {
        if ($resultCode != '0000' || $tid == '') {
            return $this->buildAlert('카드 결제에 실패했습니다.');
        }

        $sids = array_values(array_filter(explode(',', $sidText)));
        $fees = Fee::whereIn('sid', $sids)->where('user_sid', thisPK())->get();

        if ($fees->isEmpty() || $fees->count() != count($sids)) {
            return $this->buildAlert('결제할 회비를 찾을 수 없습니다.');
        }

        $this->feeConfig = getConfig('fee');
        $titleArr = [];
        $sum = 0;

        foreach ($fees as $fee) {
            if ($fee->payment_status == 'Y') {
                return $this->buildAlert('이미 납부된 회비가 포함되어 있습니다.');
            }

            $titleArr[] = $fee->year.'년 '.($this->feeConfig['category'][$fee->category] ?? '');
            $sum += (int) $fee->price;
        }

        $order = session('pg.order');

        if (!empty($order) && ($order['sids'] ?? '') == $sidText) {
            $paidAmount = (int) $order['amount'];
        }

        if ($paidAmount != $sum) {
            return $this->buildAlert('결제 금액이 회비와 다릅니다.');
        }

        $this->transaction();

        try {
            foreach ($fees as $fee) {
                $fee->resultCode = $resultCode;
                $fee->resultMsg = $resultMsg;
                $fee->TotPrice = $paidAmount;
                $fee->MOID = $moid;
                $fee->tid = $tid;
                $fee->payment_method = 'C';
                $fee->payment_status = 'Y';
                $fee->payment_date = date('Y-m-d H:i:s');
                $fee->update();
            }

            $mailData = [
                'receiver_name' => $fee->user->name_kr ?? '',
                'receiver_email' => $fee->user->email ?? '',
                'body' => view('template.fee-ok', [
                    'fee' => $fee,
                    'title_str' => implode(',', $titleArr),
                    'tot_price' => $sum,
                ])->render(),
            ];

            $mailResult = (new MailRealSendServices())->mailSendService($mailData, 'fee-ok');

            if ($mailResult != 'suc') {
                return $mailResult;
            }

            $this->dbCommit((checkUrl() == 'admin' ? '관리자 ' : '사용자').' - 회비결제');
            session()->forget('pg.order');

            return $this->returnJsonData('alert', [
                'case' => true,
                'msg' => '완료 되었습니다.',
                'winClose' => $this->ajaxActionWinClose(true),
            ]);
        } catch (\Exception $e) {
            return $this->dbRollback($e);
        }
    }

    private function paymentCreate(Request $request)
    {
        if ($request->payment_method == 'C') {
            return $this->markCardPaid(
                (string) $request->sid,
                (int) $request->price,
                (string) $request->tid,
                (string) $request->MOID,
                (string) $request->resultCode,
                (string) $request->resultMsg
            );
        }

        $this->transaction();

        try {
            $this->feeConfig = getConfig('fee');
            $fee_sid_arr = explode(',',$request->sid);
            $fee_list = Fee::whereIn('sid', $fee_sid_arr)->get();

            $title_arr = $price_arr = array();
            $tot_price = 0;

            foreach ($fee_list as $idx => $fee){

                $title_arr[] = $fee->year.'년 '.$this->feeConfig['category'][$fee->category] ?? '';
                $tot_price += $fee->price ?? 0;

                if($request->payment_method === 'B'){
                    $random = substr(Str::uuid(), 0, 15);
                    $fee->tid='bank'.$random;

                    $fee->TotPrice = $request->price; // 무통장 금액
                    $fee->payment_method = $request->payment_method;
                    $fee->payment_status = 'N';
                    $fee->depositor = $request->depositor;
                    $fee->deposit_date = $request->deposit_date;
                    $fee->update();

                } else {
                    $fee->TotPrice = 0; // 무료결제
                    $fee->payment_method = $request->payment_method;
                    $fee->payment_status = 'Y';
                    $fee->payment_date = date('Y-m-d H:i:s');
                    $fee->update();
                }
            }

            if($request->payment_method == 'B'){
                // 무통장
                $mailData = [
                    'receiver_name' => $fee->user->name_kr ?? '',
                    'receiver_email' => $fee->user->email ?? '',
                    'body' => view("template.fee-request", ['fee' => $fee, 'title_str'=> implode(',',$title_arr), 'tot_price'=> $tot_price ])->render(),
                ];

                $mailResult = (new MailRealSendServices())->mailSendService($mailData, 'fee-request');

                if ($mailResult != 'suc') {
                    return $mailResult;
                }
                // END 메일 발송
            }else{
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
            }



            $this->dbCommit( ( checkUrl() == 'admin' ? '관리자 ' : '사용자' ).' - 회비결제');

            return $this->returnJsonData('alert', [
                'case' => true,
                'msg' => '완료 되었습니다.',
                'winClose' => $this->ajaxActionWinClose(true),
            ]);
        } catch (\Exception $e) {
            return $this->dbRollback($e);
        }
    }


}
