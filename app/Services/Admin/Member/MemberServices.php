<?php

namespace App\Services\Admin\Member;

use App\Models\User;
use App\Models\UserOut;
use App\Models\Fee;
use App\Exports\MemberExcel;
use App\Exports\OutMemberExcel;
use App\Services\AppServices;
use App\Services\CommonServices;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Services\MailRealSendServices;
use Carbon\Carbon;

/**
 * Class MemberServices
 * @package App\Services
 */
class MemberServices extends AppServices
{
    public function indexService(Request $request)
    {
        $li_page = $this->memberPageSize($request);
        $memberCase = $request->case;

        if ($memberCase == 'out') {
            return $this->outIndex($request, $li_page);
        }

        $query = User::activeMember()->orderByDesc('sid');
        $this->applyMemberCase($query, $memberCase);
        $this->applyMemberSearch($query, $request);

        if ($request->excel) {
            $this->data['total'] = $query->count();
            $this->data['collection'] = $query->lazy();

            return (new CommonServices())->excelDownload(new MemberExcel($this->data), 'Member_'.date('Y-m-d'));
        }

        $list = $query->paginate($li_page);
        $this->data['list'] = setListSeq($list);
        $this->data['li_page'] = $li_page;
        $this->data['memberCase'] = empty($memberCase) ? [] : ['case' => $memberCase];
        $this->data['levelCnt'] = $this->memberCounts();

        return $this->data;
    }

    private function memberPageSize(Request $request): int
    {
        $size = (int) ($request->li_page ?? 15);

        return in_array($size, [15, 30, 50, 100], true) ? $size : 15;
    }

    private function applyMemberCase($query, $memberCase): void
    {
        if ($memberCase == 'levelW') {
            $query->where('level', 'W');
        }
        if ($memberCase == 'levelA') {
            $query->where('level', 'A');
        }
        if ($memberCase == 'levelB') {
            $query->where('level', 'B');
        }
        if ($memberCase == 'admin') {
            $query->where('level', 'M');
        }
    }

    private function applyMemberSearch($query, Request $request): void
    {
        if ($request->level) {
            $query->where('level', $request->level);
        }
        if ($request->confirm) {
            $query->where('confirm_yn', $request->confirm);
        }
        if ($request->name_kr) {
            $name = $request->name_kr;
            $query->where(function ($q) use ($name) {
                $q->where('name_kr', 'like', "%{$name}%")->orWhere('name_eng', 'like', "%{$name}%");
            });
        }
        if ($request->id) {
            $query->where('uid', 'like', "%{$request->id}%");
        }
        if ($request->email) {
            $query->where('email', 'like', "%{$request->email}%");
        }
        if ($request->phone) {
            $phone = $request->phone;
            $query->where(function ($q) use ($phone) {
                $q->where('phone', 'like', "%{$phone}%")
                    ->orWhereRaw("REPLACE(phone, '-', '') LIKE ?", ['%'.str_replace('-', '', $phone).'%']);
            });
        }
        if ($request->license_number) {
            $query->where('license_number', 'like', "%{$request->license_number}%");
        }
        if ($request->company) {
            $company = $request->company;
            $query->where(function ($q) use ($company) {
                $q->where('company_name', 'like', "%{$company}%")->orWhere('company', 'like', "%{$company}%");
            });
        }
    }

    private function memberCounts(): array
    {
        return [
            'total' => User::activeMember()->count(),
            'W' => User::activeMember()->where('level', 'W')->count(),
            'A' => User::activeMember()->where('level', 'A')->count(),
            'B' => User::activeMember()->where('level', 'B')->count(),
            'out' => UserOut::count(),
            'admin' => User::activeMember()->where('level', 'M')->count(),
        ];
    }

    private function outIndex(Request $request, int $li_page)
    {
        $query = UserOut::orderByDesc('requested_at')->orderByDesc('sid');
        if ($request->name_kr) {
            $name = $request->name_kr;
            $query->where(function ($q) use ($name) {
                $q->where('name_kr', 'like', "%{$name}%")->orWhere('name_eng', 'like', "%{$name}%");
            });
        }
        if ($request->id) {
            $query->where('uid', 'like', "%{$request->id}%");
        }
        if ($request->email) {
            $query->where('email', 'like', "%{$request->email}%");
        }

        if ($request->excel) {
            $this->data['total'] = $query->count();
            $this->data['collection'] = $query->get();

            return (new CommonServices())->excelDownload(new OutMemberExcel($this->data), 'out_OEOBer_'.date('Y-m-d'));
        }

        $list = $query->paginate($li_page);
        $this->data['list'] = setListSeq($list);
        $this->data['li_page'] = $li_page;
        $this->data['memberCase'] = ['case' => 'out'];
        $this->data['levelCnt'] = $this->memberCounts();

        return $this->data;
    }

    public function upsertService(Request $request)
    {
        $this->data['user'] = User::withTrashed()->signedUp()->findOrFail($request->sid);
        $this->data['feeGuide'] = (new \App\Services\Auth\AuthServices())->feeGuide();
        $this->data['adminEdit'] = true;

        return $this->data;
    }

    public function popupSearchService(Request $request)
    {
        $field = $request->field;
        $keyword = $request->keyword;

        if (!empty($field) && !empty($keyword)) {
            $query = User::signedUp()->orderByDesc('sid');

            switch ($field) {
                case 'id':
                    $query->where('uid', 'like', "%{$keyword}%");
                    break;

                case 'name':
                    $query->where(function ($q) use ($keyword) {
                        $q->where('name_kr', 'like', "%{$keyword}%")
                            ->orWhere('name_eng', 'like', "%{$keyword}%");
                    });
                    break;

                case 'company':
                    $query->where('company_name', 'like', "%{$keyword}%");
                    break;

            }

            $list = $query->paginate(20);
            $this->data['list'] = setListSeq($list);
        }

        return $this->data;
    }


    public function dataAction(Request $request)
    {
        switch ($request->case) {
            case 'user-update':
                return $this->userUpdateServices($request);
            case 'user-delete': // 어드민 회원 삭제 처리
                return $this->userDelete($request);
            case 'user-eliminationDelete': // 탈퇴 회원 삭제 처리
                return $this->userEliminationDelete($request);
            case 'user-restore': // 회원 정보 복원 (탈퇴회원)
                return $this->userRestore($request);
            case 'user-login':
                return $this->userLogin($request);
            case 'pw-reset':
                return $this->passwordReset($request);
            case 'change-confirm':
                return $this->changeConfirm($request);
            case 'change-level':
                return $this->changeLevel($request);
            case 'select-member-info':
                return $this->selectMemberInfo($request);
            default:
                return notFoundRedirect();
        }
    }

    private function userUpdateServices(Request $request)
    {
        $this->transaction();

        try {
            $user = User::findOrFail($request->sid);
            $user->setByData($request);

            /**
             * 관리자페이지에서 레벨 변경시 업데이트
             */
            if($user->level != $request->level){
                $user->level = $request->level;
                if($request->confirm =='Y'){
                    $this->feeSetting($user->sid, $request->level);
                }
            }
            if($user->confirm_yn != $request->confirm){
                $user->confirm_yn = $request->confirm;

                if($request->confirm == 'Y'){
                    // 메일 발송
                    $mailData = [
                        'receiver_name' => $user->name_kr ?? '',
                        'receiver_email' => $user->email ?? '',
                        'body' => view("template.user-confirm", ['user' => $user])->render(),
                    ];

                    $mailResult = (new MailRealSendServices())->mailSendService($mailData, 'user-confirm');

                    if ($mailResult != 'suc') {
                        return $mailResult;
                    }
                    // END 메일 발송
                }
            }


            $user->update();

            $this->dbCommit( ( checkUrl() == 'admin' ? '관리자 ' : '사용자' ).' - 회원정보 수정');

            return $this->returnJsonData('alert', [
                'case' => true,
                'msg' => '회원정보가 수정 되었습니다.',
                'location' => $this->ajaxActionLocation('reload'),
            ]);
        } catch (\Exception $e) {
            return $this->dbRollback($e);
        }
    }

    private function userDelete(Request $request)
    {
        $this->transaction();

        try {
            $user = User::findOrFail($request->sid);
            UserOut::completeFrom($user, true);
            $user->forceDelete();

            $this->dbCommit('관리자 - 회원 탈퇴완료');

            return $this->returnJsonData('alert', [
                'case' => true,
                'msg' => '탈퇴 완료 처리 되었습니다.',
                'location' => $this->ajaxActionLocation('reload'),
            ]);
        } catch (\Exception $e) {
            return $this->dbRollback($e);
        }
    }

    private function userEliminationDelete(Request $request)
    {
        $out = UserOut::findOrFail($request->sid);
        if (!empty($out->completed_at)) {
            return $this->returnJsonData('alert', [
                'msg' => '이미 탈퇴 완료된 회원입니다.',
            ]);
        }

        $this->transaction();

        try {
            $user = User::withTrashed()->find($out->user_sid);
            if (!empty($user)) {
                UserOut::completeFrom($user, false);
                $user->forceDelete();
            } else {
                $out->completed_at = now();
                $out->save();
            }

            $this->dbCommit('관리자 - 회원 탈퇴완료');

            return $this->returnJsonData('alert', [
                'case' => true,
                'msg' => '탈퇴 완료 처리 되었습니다.',
                'location' => $this->ajaxActionLocation('reload'),
            ]);
        } catch (\Exception $e) {
            return $this->dbRollback($e);
        }
    }

    private function userRestore(Request $request)
    {
        $out = UserOut::findOrFail($request->sid);
        if (!empty($out->completed_at)) {
            return $this->returnJsonData('alert', [
                'msg' => '탈퇴 완료된 회원은 복원할 수 없습니다.',
            ]);
        }

        $user = User::find($out->user_sid);
        if (empty($user)) {
            return $this->returnJsonData('alert', [
                'msg' => '복원할 회원 정보가 없습니다.',
            ]);
        }

        $this->transaction();

        try {
            $user->timestamps = false;
            $user->out_at = null;
            $user->update();
            $out->delete();

            $this->dbCommit('관리자 - 회원 정보복원');

            return $this->returnJsonData('alert', [
                'case' => true,
                'msg' => '복원 되었습니다.',
                'location' => $this->ajaxActionLocation('reload'),
            ]);
        } catch (\Exception $e) {
            return $this->dbRollback($e);
        }
    }

    private function passwordReset(Request $request)
    {
        $this->transaction();

        try {
            $reset_pw = 'kas1234';

            $user = User::withTrashed()->findOrFail($request->sid);

            $user->timestamps = false; // updated_at 자동 갱신 비활성화
            $user->password = Hash::make($reset_pw);
            $user->password_at = date('Y-m-d H:i:s');
            $user->imsi_password = 'Y';
            $user->update();

            $this->dbCommit('관리자 회원 비밀번호 초기화');

            return $this->returnJsonData('alert', [
                'msg' => "비밀번호 초기화 되었습니다.\n초기화 비밀번호 : {$reset_pw}"
            ]);
        } catch (\Exception $e) {
            return $this->dbRollback($e);
        }
    }

    private function changeConfirm(Request $request)
    {
        $this->transaction();

        try {
            $user = User::withTrashed()->findOrFail($request->sid);

            $user->timestamps = false; // updated_at 자동 갱신 비활성화

            $user->confirm_yn = $request->value;
            $user->update();

            if($request->value == 'Y'){

                // 메일 발송
                $mailData = [
                    'receiver_name' => $user->name_kr ?? '',
                    'receiver_email' => $user->email ?? '',
                    'body' => view("template.user-confirm", ['user' => $user])->render(),
                ];

                $mailResult = (new MailRealSendServices())->mailSendService($mailData, 'user-confirm');

                if ($mailResult != 'suc') {
                    return $mailResult;
                }
                // END 메일 발송

            }

            $this->dbCommit('관리자 - 회원상태 수정');

            return $this->returnJsonData('alert', [
                'case' => true,
                'msg' => '수정 되었습니다.',
                'location' => $this->ajaxActionLocation('reload')
            ]);
        } catch (\Exception $e) {
            return $this->dbRollback($e);
        }
    }
    private function changeLevel(Request $request)
    {
        $this->transaction();

        try {
            $user = User::withTrashed()->findOrFail($request->sid);

            $user->timestamps = false; // updated_at 자동 갱신 비활성화

            $user->level = $request->value;
            $user->update();

            $this->feeSetting($user->sid, $request->value);

            $this->dbCommit('관리자 - 회원등급 수정');

            return $this->returnJsonData('alert', [
                'case' => true,
                'msg' => '수정 되었습니다.',
                'location' => $this->ajaxActionLocation('reload')
            ]);
        } catch (\Exception $e) {
            return $this->dbRollback($e);
        }
    }

    private function feeSetting($user_sid, $level){
        $this->feeConfig = config('site.fee');

        $user = User::withTrashed()->findOrFail($user_sid);

        $this->transaction();

        if($level == 'A'/*정회원*/){
            //입회비
            $feeAExist = Fee::where(['user_sid'=>$user_sid, 'level'=>$level, 'category'=>'A', 'del'=>'N'])->exists();
            if($feeAExist === false) {
                $feeA = new Fee();
                $data = [
                    'year' => date('Y'),
                    'user_sid' => $user_sid,
                    'level' => $level,
                    'category' => 'A',
                    'price' => $this->feeConfig['price'][$level]['A']
                ];
                $feeA->setByData($data);
                $feeA->save();
            }
            //연회비
            $feeBExist = Fee::where(['user_sid'=>$user_sid, 'level'=>$level, 'category'=>'B', 'del'=>'N', 'year'=>date('Y')])->exists();
            if($feeBExist === false) {
                $feeB = new Fee();
                $data = [
                    'year' => date('Y'),
                    'user_sid' => $user_sid,
                    'level' => $level,
                    'category' => 'B',
                    'price' => $this->feeConfig['price'][$level]['B']
                ];
                $feeB->setByData($data);
                $feeB->save();
            }

            //종신회비
            $lifeFeeExist = Fee::where(['user_sid'=>$user_sid, 'level'=>$level, 'category'=>'C', 'del'=>'N'])->exists();
            if($lifeFeeExist === false){
                $isOlder = $this->isAge50Older($user->birth_date);
                if($isOlder){
                    $lifeFee = $this->feeConfig['price'][$level]['D'];
                }else{
                    $lifeFee = $this->feeConfig['price'][$level]['C'];
                }

                $feeC = New Fee();
                $data = [
                    'year'=>date('Y'),
                    'user_sid' => $user_sid,
                    'level'=>$level,
                    'category'=>'C',
                    'price'=>$lifeFee
                ];
                $feeC->setByData($data);
                $feeC->save();
            }

        }else if ($level == 'B'/*준회원*/){
            //입회비
            $feeAExist = Fee::where(['user_sid'=>$user_sid, 'level'=>$level, 'category'=>'A', 'del'=>'N'])->exists();
            if($feeAExist === false) {
                $feeA = new Fee();
                $data = [
                    'year' => date('Y'),
                    'user_sid' => $user_sid,
                    'level' => $level,
                    'category' => 'A',
                    'price' => $this->feeConfig['price'][$level]['A']
                ];
                $feeA->setByData($data);
                $feeA->save();
            }
            //연회비
            $feeBExist = Fee::where(['user_sid'=>$user_sid, 'level'=>$level, 'category'=>'B', 'del'=>'N', 'year'=>date('Y')])->exists();
            if($feeBExist === false) {
                $feeB = new Fee();
                $data = [
                    'year' => date('Y'),
                    'user_sid' => $user_sid,
                    'level' => $level,
                    'category' => 'B',
                    'price' => $this->feeConfig['price'][$level]['B']
                ];
                $feeB->setByData($data);
                $feeB->save();
            }
        }

        $this->dbCommit('관리자 - 회원등급 수정 - 회비 등록');
    }
    private function isAge50Older($birthDate = null) {

        if(empty($birthDate)){
            return false;
        }

        // 생년월일을 DateTime 객체로 변환
        $birthDateObj = Carbon::createFromFormat('Y-m-d', $birthDate);

        if (!$birthDateObj) {
            return false; // 잘못된 날짜 형식이면 false 반환
        }

        // 현재 날짜 가져오기
        $today = Carbon::today();

        // 나이 계산 (만 나이)
        $age = $today->diffInYears($birthDateObj);

        // 생일이 지나지 않았다면 나이 1살 빼기
        if ($today->isBefore($birthDateObj->copy()->year($today->year))) {
            $age--; // 생일이 지나지 않았다면 1살 빼기
        }

        return $age >= 50;
    }

    private function userLogin(Request $request)
    {
        $adminSid = thisPK();
        $adminUid = thisUser()->uid ?? '';
        $user = User::activeMember()->findOrFail($request->sid);

        $this->transaction();
        auth('web')->login($user);
        session(['login_by_admin' => $adminSid]);
        $this->dbCommit('관리자 대리로그인 - 관리자 '.$adminUid.' / 회원 '.($user->uid ?? ''));

        return $this->returnJsonData('location', $this->ajaxActionLocation('blank', config('app.url')));
    }

    private function selectMemberInfo(Request $request)
    {
        $user = User::withTrashed()->findOrFail($request->user_sid);
        $customUser = $user->addCustomData();

        return $this->returnJsonData('user', $customUser);
    }
}
