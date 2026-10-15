<?php

namespace App\Services\Auth;

use App\Models\User;
use App\Services\AppServices;
use App\Services\CommonServices;
use Illuminate\Http\Request;
use App\Services\MailRealSendServices;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

/**
 * Class AuthServices
 * @package App\Services
 */
class AuthServices extends AppServices
{
    public function introService()
    {
        $this->data['feeGuide'] = $this->feeGuide();

        return $this->data;
    }

    public function formService()
    {
        $this->data['captcha'] = (new CommonServices())->captchaMakeService();
        $this->data['feeGuide'] = $this->feeGuide();

        return $this->data;
    }

    public function dataAction(Request $request)
    {
        switch ($request->case) {
            case 'join-create':
                return $this->joinCreate($request);
            case 'uid-check':
                return $this->uidCheckServices($request);
            case 'email-check':
                return $this->emailCheckServices($request);
            case 'license-check':
                return $this->llicenseCheckServices($request);
            case 'captcha-compare':
                return $this->captchaCompareServices($request);
            case 'forget-uid':
                return $this->forgetUid($request);
            case 'forget-password':
                return $this->forgetPassword($request);
            case 'user-modify':
                return $this->userModifyServices($request);

            default:
                return notFoundRedirect();
        }
    }

    public function feeGuide(): array
    {
        $price = getConfig('fee')['price'];

        return [
            'A' => [
                'lifetime' => $this->feeMan((int) $price['A']['C']),
                'entrance' => $this->feeMan((int) $price['A']['A']),
                'annual' => $this->feeMan((int) $price['A']['B']),
                'total' => $this->feeMan((int) $price['A']['A'] + (int) $price['A']['B']),
            ],
            'B' => [
                'entrance' => $this->feeMan((int) $price['B']['A']),
                'annual' => $this->feeMan((int) $price['B']['B']),
                'total' => $this->feeMan((int) $price['B']['A'] + (int) $price['B']['B']),
            ],
            'bank' => config('site.app.info.bank_account'),
        ];
    }

    private function feeMan(int $amount): string
    {
        if ($amount > 0 && $amount % 10000 == 0) {
            return (int) ($amount / 10000) . '만원';
        }

        return number_format($amount) . '원';
    }

    private function joinCreate(Request $request)
    {
        if ($fail = $this->checkJoin($request)) {
            return $fail;
        }
        if ($fail = $this->checkCaptcha($request->captcha_input)) {
            return $fail;
        }

        $user = null;
        $saved = $this->runTransaction('사용자 - 회원가입', function () use ($request, &$user) {
            $this->releaseRetiredUid((string) $request->uid);

            $user = new User();
            $user->setByData($request);
            $user->level = 'W';
            $user->confirm_yn = 'N';
            $user->is_admin = 'N';
            $user->save();

            return $user;
        });

        if (!$saved instanceof User) {
            return $saved;
        }

        session(['join_name' => $user->name_kr]);

        $mailResult = (new MailRealSendServices())->sendTemplateMail(
            $user->name_kr ?? '',
            $user->email ?? '',
            'template.user-create',
            ['user' => $user, 'gubunLabel' => $this->joinGubunLabel($user)],
            'user-create'
        );

        if ($mailResult != 'suc') {
            return $mailResult;
        }

        return $this->returnJsonData('location', $this->ajaxActionLocation('replace', route('join.complete')));
    }

    private function checkJoin(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'gubun' => ['required', 'string'],
            'uid' => ['required', 'string'],
            'password' => ['required', 'string'],
            'name_kr' => ['required', 'string'],
            'name_eng' => ['required', 'string'],
            'birthday' => ['required', 'date_format:Y-m-d'],
            'sex' => ['required', 'in:M,F'],
            'phone' => ['required', 'string'],
            'email' => ['required', 'email'],
            'position' => ['required', 'string'],
            'license_number' => ['required', 'string', 'max:50'],
            'license_year' => ['required', 'digits:4'],
            'company' => ['required', 'string'],
            'company_name' => ['required', 'string'],
            'company_zipcode' => ['required', 'string'],
            'company_address' => ['required', 'string'],
            'company_tel' => ['required', 'string'],
            'mail_pickup' => ['required', 'in:C,H'],
            'origin_school' => ['required', 'string'],
            'final_degree' => ['required', 'string'],
            'major' => ['required', 'string'],
            'sms_yn' => ['required', 'in:Y,N'],
            'mail_yn' => ['required', 'in:Y,N'],
            'unique_yn' => ['required', 'in:Y,N'],
            'search_yn' => ['required', 'in:Y,N'],
        ]);

        if ($validator->fails()) {
            return $this->buildAlert($validator->errors()->first());
        }

        $parent = substr((string) $request->gubun, 0, 1);
        $child = substr((string) $request->gubun, 1);
        $gubunList = getConfig('user')['gubun'][$parent] ?? [];
        if (!array_key_exists($child, $gubunList)) {
            return $this->buildAlert('회원 구분을 선택해주세요.');
        }

        if ($parent == 'A' && ($request->special_number == '' || $request->special_year == '')) {
            return $this->buildAlert('정회원은 전문의번호와 취득년도를 입력해주세요.', ['focus' => '#special_number']);
        }
        if ($request->special_number != '' && mb_strlen((string) $request->special_number) > 50) {
            return $this->buildAlert('전문의번호는 50자 이내로 입력해주세요.', ['focus' => '#special_number']);
        }
        if ($request->special_year != '' && !preg_match('/^\d{4}$/', (string) $request->special_year)) {
            return $this->buildAlert('전문의 취득년도는 4자리로 입력해주세요.', ['focus' => '#special_year']);
        }
        if ($request->position == 'Z' && $request->position_etc == '') {
            return $this->buildAlert('직책 기타 내용을 입력해주세요.', ['focus' => '#position_etc']);
        }
        if ($fail = $this->checkUidFormat((string) $request->uid)) {
            return $fail;
        }
        if ($fail = $this->checkPasswordFormat($request)) {
            return $fail;
        }
        $takenUid = User::where('uid', $request->uid)->first();
        if (!empty($takenUid)) {
            $message = !empty($takenUid->out_at)
                ? '탈퇴한 아이디는 사용할 수 없습니다.'
                : '사용중인 ID입니다. 다른 ID를 입력해주세요.';

            return $this->buildAlert($message, ['focus' => '#uid']);
        }
        if (User::withTrashed()->where('email', $request->email)->exists()) {
            return $this->buildAlert('사용중인 E-Mail입니다. 다른 E-Mail을 입력해주세요.', ['focus' => '#email']);
        }
        if (User::withTrashed()->where('license_number', $request->license_number)->exists()) {
            return $this->buildAlert('사용중인 의사면허번호 입니다.', ['focus' => '#license_number']);
        }

        return null;
    }

    private function releaseRetiredUid(string $uid): void
    {
        $retiredList = User::onlyTrashed()->where('uid', $uid)->get();
        foreach ($retiredList as $retired) {
            $retired->timestamps = false;
            $retired->uid = $retired->uid.'_d'.$retired->sid;
            $retired->save();
        }
    }

    private function checkUidFormat(string $uid)
    {
        $lower = preg_match('/[a-z]/', $uid);
        $digit = preg_match('/[0-9]/', $uid);
        $symbol = preg_match('/[^a-z0-9]/', $uid);
        $allowed = preg_match('/^[a-z0-9!@#$%^&*()\-_=+\[\]{};:\'",.<>\/?\\\\|`~]+$/', $uid);
        $length = strlen($uid);

        if ($length < 5 || $length > 14) {
            return $this->buildAlert('아이디는 5~14자로 입력해주세요.', ['focus' => '#uid']);
        }
        if (!$allowed) {
            return $this->buildAlert('아이디는 영문 소문자, 숫자, 기호만 입력해주세요.', ['focus' => '#uid']);
        }
        if (($lower + $digit + $symbol) < 2) {
            return $this->buildAlert('영문 소문자와 숫자/기호 중 두가지 이상 혼합하여 입력 해주세요.', ['focus' => '#uid']);
        }

        return null;
    }

    private function checkPasswordFormat(Request $request)
    {
        $password = (string) $request->password;
        $length = strlen($password);
        $lower = preg_match('/[a-z]/', $password);
        $digit = preg_match('/[0-9]/', $password);
        $symbol = preg_match('/[^a-z0-9]/', $password);
        $allowed = preg_match('/^[a-z0-9!@#$%^&*()\-_=+\[\]{};:\'",.<>\/?\\\\|`~]+$/', $password);

        if ($length < 8) {
            return $this->buildAlert('비밀번호는 8자 이상 입력해주세요.', ['focus' => '#password']);
        }
        if ($length > 14) {
            return $this->buildAlert('비밀번호는 14자 이내로 입력해주세요.', ['focus' => '#password']);
        }
        if (!$allowed) {
            return $this->buildAlert('비밀번호는 영문 소문자, 숫자, 기호만 입력해주세요.', ['focus' => '#password']);
        }
        if (($lower + $digit + $symbol) < 2) {
            return $this->buildAlert('영문 소문자와 숫자/기호 중 두가지 이상 혼합하여 입력 해주세요.', ['focus' => '#password']);
        }
        if ($password != (string) $request->password_confirmation) {
            return $this->buildAlert('비밀번호가 일치하지 않습니다.', ['focus' => '#password_confirmation']);
        }

        return null;
    }

    private function uidCheckServices(Request $request)
    {
        $uid = (string) ($request->uid ?? $request->id);
        if ($fail = $this->checkUidFormat($uid)) {
            return $fail;
        }

        $user = User::where('uid', $uid)->first();

        if (empty($user)) {
            $this->setJsonData('data', [
                $this->ajaxActionData('#uid', 'chk', 'Y'),
                $this->ajaxActionData('#id', 'chk', 'Y'),
            ]);
            $this->setJsonData('prop', [
                $this->ajaxActionProp('#uid', 'readonly', true),
            ]);

            return $this->returnJsonData('alert', [
                'msg' => '사용가능한 아이디 입니다.',
            ]);
        }

        $message = !empty($user->out_at)
            ? '탈퇴한 아이디는 사용할 수 없습니다.'
            : '사용중인 ID입니다. 다른 ID를 입력해주세요.';

        $this->setJsonData('data', [
            $this->ajaxActionData('#uid', 'chk', 'N'),
        ]);
        $this->setJsonData('input', [
            $this->ajaxActionInput('#uid', ''),
        ]);
        $this->setJsonData('focus', '#uid');

        return $this->returnJsonData('alert', [
            'msg' => $message,
        ]);
    }
    private function emailCheckServices(Request $request)
    {
        $query = User::withTrashed()->where('email', $request->email);
        if ($request->sid > 0) {
            $query->whereNotIn('sid', [$request->sid]);
        }
        $user = $query->first();

        if (empty($user)) {
            $this->setJsonData('data', [
                $this->ajaxActionData('#email', 'chk', 'Y'),
            ]);

            return $this->returnJsonData('alert', [
                'msg' => '사용가능한 E-Mail 입니다.',
            ]);
        } else {
            $this->setJsonData('focus', '#email');

            return $this->returnJsonData('alert', [
                'msg' => '사용중인 E-Mail입니다. 다른 E-Mail을 입력해주세요.',
            ]);
        }
    }
    private function llicenseCheckServices(Request $request)
    {
        $query = User::withTrashed()->where('license_number', $request->license_number);
        if (($request->signup_yn ?? $request->create_status) == 'Y' && $request->sid > 0) {
            $query->whereNotIn('sid', [$request->sid]);
        }
        $user = $query->first();

        if (empty($user)) {
            $this->setJsonData('data', [
                $this->ajaxActionData('#license_number', 'chk', 'Y'),
            ]);

            return $this->returnJsonData('alert', [
                'msg' => '사용가능한 의사면허번호 입니다.',
            ]);
        } else {
            $this->setJsonData('focus', '#license_number');

            return $this->returnJsonData('alert', [
                'msg' => '사용중인 의사면허번호 입니다. 다른 의사면허번호을 입력해주세요.',
            ]);
        }
    }

    private function captchaCompareServices(Request $request)
    {
        if($request->captcha_input === session('captcha')){
            $this->setJsonData('log', 'suc');

            $this->setJsonData('data', [
                $this->ajaxActionData('#captcha_input', 'chk', 'Y'),
                'log' => 'suc',
            ]);

            return $this->returnJson();
        }
        $this->setJsonData('data', [
            $this->ajaxActionData('#captcha_input', 'chk', 'N'),
            'log' => 'fail',
        ]);

        return $this->returnJson();
    }

    private function forgetUid(Request $request)
    {
        $user = User::where(['name_kr' => $request->name_kr, 'email' => $request->email])->first();

        if (!empty($user)) {
            $html = '<div class="find-result-con">'.e($user->name_kr).'님의 아이디는 <span class="text-blue">'.e($user->uid).'</span>입니다.</div>';

            return $this->returnJsonData('html', [
                $this->ajaxActionHtml('#find-result', $html),
            ]);
        }

        $this->setJsonData('input', [
            $this->ajaxActionInput('#forget-frm input[name=name_kr]', ''),
            $this->ajaxActionInput('#forget-frm input[name=email]', ''),
        ]);

        return $this->returnJsonData('html', [
            $this->ajaxActionHtml('#find-result', $this->findEmptyHtml()),
        ]);
    }

    private function forgetPassword(Request $request)
    {
        $user = User::where(['uid' => $request->user_id, 'name_kr' => $request->name_kr])->first();

        if (empty($user)) {
            return $this->returnJsonData('result', [
                'res' => 'NOT',
            ]);
        } else {

            $this->transaction();

            try {
                $tempPassword = $this->tempPassword();
                $user->password = Hash::make($tempPassword);
                $user->password_at = date('Y-m-d H:i:s');
                $user->imsi_password = 'Y';
                $user->update();

                $user->tempPassword = $tempPassword;

                // 임시비밀번호 메일 발송
                $mailData = [
                    'receiver_name' => $user->name_kr,
                    'receiver_email' => $user->email,
                    'body' => view("template.forget-password", ['user' => $user, 'tempPassword'=>$tempPassword])->render(),
                    'etc' => null,
                ];

                $mailResult = (new MailRealSendServices())->mailSendService($mailData, 'forget-password');

                if ($mailResult != 'suc') {
                    DB::rollBack();

                    return $mailResult;
                }

                $this->dbCommit( ( checkUrl() == 'admin' ? '관리자 ' : '사용자' ).' - 비밀번호 찾기');

                return $this->returnJsonData('result', [
                    'res' => 'SUC',
                    'name' => $user->name_kr,
                    'password' => $tempPassword,
                ]);

            } catch (\Exception $e) {
                return $this->dbRollback($e);
            }
        }
    }
    private function tempPassword(): string
    {
        $letters = 'abcdefghijklmnopqrstuvwxyz';
        $digits = '0123456789';
        $pool = $letters.$digits;
        $password = $letters[random_int(0, strlen($letters) - 1)];
        $password .= $digits[random_int(0, strlen($digits) - 1)];

        for ($i = 0; $i < 6; $i++) {
            $password .= $pool[random_int(0, strlen($pool) - 1)];
        }

        return str_shuffle($password);
    }

    private function findEmptyHtml(): string
    {
        return '<div class="find-result-con no-result">'
            .'일치하는 정보가 없습니다. 가입 정보를 다시 확인 해주세요.'
            .'<div class="btn-wrap text-center">'
            .'<a href="'.e(route('join')).'" class="btn btn-signup">회원가입 <span class="icon"><i class="fa-solid fa-chevron-right"></i></span></a>'
            .'</div></div>';
    }

    private function userModifyServices(Request $request)
    {
        if (mb_strlen((string) $request->license_number) > 50) {
            return $this->buildAlert('의사면허번호는 50자 이내로 입력해주세요.', ['focus' => '#license_number']);
        }
        if (mb_strlen((string) $request->special_number) > 50) {
            return $this->buildAlert('전문의번호는 50자 이내로 입력해주세요.', ['focus' => '#special_number']);
        }

        $this->transaction();

        try {
            $user = User::findOrFail($request->sid);

            // 회원정보 없을때
            if (empty($user)) {
                return $this->returnJsonData('alert', [
                    'msg' => '일치하는 ID 가 없습니다.',
                ]);
            }
            $user->setByData($request);
            $user->update();

            $this->dbCommit( ( checkUrl() == 'admin' ? '관리자 ' : '사용자' ).' - 회원정보 수정');

            $location = checkUrl() == 'admin'
                ? $this->ajaxActionLocation('reload')
                : $this->ajaxActionLocation('replace', route('mypage.intro'));

            return $this->returnJsonData('alert', [
                'case' => true,
                'msg' => '수정 되었습니다.',
                'location' => $location,
            ]);
        } catch (\Exception $e) {
            return $this->dbRollback($e);
        }
    }

    private function joinGubunLabel(User $user): string
    {
        $code = (string) $user->gubun;
        $parent = substr($code, 0, 1);
        $child = substr($code, 1);
        $names = ['A' => '정회원', 'B' => '준회원'];
        $text = getConfig('user')['gubun'][$parent][$child] ?? '';
        $name = $names[$parent] ?? '';

        if ($name == '' || $text == '') {
            return $name.$text;
        }

        return $name.' ('.$text.')';
    }

}
