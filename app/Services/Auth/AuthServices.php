<?php

namespace App\Services\Auth;

use App\Models\User;
use App\Services\AppServices;
use App\Services\CommonServices;
use Illuminate\Http\Request;
use App\Services\MailRealSendServices;
use Illuminate\Support\Facades\Hash;

/**
 * Class AuthServices
 * @package App\Services
 */
class AuthServices extends AppServices
{
	public function signupAction(Request $request)
	{
		$this->data['captcha'] = (new CommonServices())->captchaMakeService();

		if(!empty($request->sid)){
			$this->data['user'] = User::findOrFail($request->sid);
			$this->data['target_name'] = $this->data['user']->name_kr ?? null;
			if($this->data['user']->gubun != 'N'){
				$this->data['target_name'] = $this->data['user']->manager ?? null;
			}
		}
		return $this->data;
	}

	public function dataAction(Request $request)
	{
		return match ($request->case) {
			'join-step1' => $this->joinStep1($request),
			'join-step2' => $this->joinStep2($request),
			'join-step3' => $this->joinStep3($request),
			'join-step4' => $this->joinStep4($request),
			'uid-check' => $this->uidCheckServices($request),
			'email-check' => $this->emailCheckServices($request),
			'license-check' => $this->llicenseCheckServices($request),
			'captcha-compare' => $this->captchaCompareServices($request),
			'forget-uid' => $this->forgetUid($request),
			'forget-password' => $this->forgetPassword($request),
			'user-modify' => $this->userModifyServices($request),
			default => notFoundRedirect(),
		};
	}

	private function joinStep1(Request $request)
	{
		if (empty($request->chk1)) {
			return $this->buildAlert('개인정보의 수집 및 이용 목적에 동의해주세요.');
		}

		session(['join_agree' => 'Y']);

		return $this->returnJsonData('location', $this->ajaxActionLocation('replace', route('join', ['step' => 2])));
	}

	private function joinStep2(Request $request)
	{
		return $this->runTransaction(( checkUrl() == 'admin' ? '관리자 ' : '사용자' ).' - 회원가입 step2', function () use ($request) {

			$user = new User();
			$user->setByData($request);

			$user->save(); // created_at만 생성됨
			return $this->returnJsonData('location', $this->ajaxActionLocation('replace', route('join', ['step' => 3, 'sid' => $user->sid ?? 0])));
		});
	}

	private function joinStep3(Request $request)
	{
		return $this->runTransaction(( checkUrl() == 'admin' ? '관리자 ' : '사용자' ).' - 회원가입 step3', function () use ($request) {

			$user = User::findOrFail($request->sid);

			if($request->companyTel){
				$companyTel = implode('-',$request->companyTel);
				$request->merge(['companyTel'=>$companyTel]);
			}

			$user->setByData($request);
			$user->timestamps = false; // updated_at 자동 갱신 비활성화
			$user->update();
			return $this->returnJsonData('location', $this->ajaxActionLocation('replace', route('join',['step'=>($request->step+1), 'sid'=>$user->sid ?? 0 ]) ));
		});
	}

	private function joinStep4(Request $request)
	{
		$this->transaction();

		try {
			$user = User::findOrFail($request->sid);
			$user->setByData($request);
			$user->timestamps = false; // updated_at 자동 갱신 비활성화
			$user->create_status = 'Y';
			$user->update();

			// 메일 발송
			$mailData = [
				'receiver_name' => $user->name_kr ?? '',
				'receiver_email' => $user->email ?? '',
				'body' => view("template.user-create", ['user' => $user])->render(),
			];

			$mailResult = (new MailRealSendServices())->mailSendService($mailData, 'user-create');

			if ($mailResult != 'suc') {
				return $mailResult;
			}
			// END 메일 발송

			$this->dbCommit( ( checkUrl() == 'admin' ? '관리자 ' : '사용자' ).' - 회원가입 step4');

			return $this->returnJsonData('location', $this->ajaxActionLocation('replace', route('join',['step'=>($request->step+1), 'sid'=>$user->sid ?? 0 ]) ));
		} catch (\Exception $e) {
			return $this->dbRollback($e);
		}
	}

	private function uidCheckServices(Request $request)
	{
		$user = User::withTrashed()->where(['uid' => $request->uid, 'del'=>'N', 'create_status'=>'N'])->first();

		if (empty($user)) {
			$this->setJsonData('data', [
				$this->ajaxActionData('#id', 'chk', 'Y'),
			]);

			return $this->returnJsonData('alert', [
				'msg' => '사용가능한 아이디 입니다.',
			]);
		} else {
			$this->setJsonData('focus', '#uid');

			return $this->returnJsonData('alert', [
				'msg' => '사용중인 ID입니다. 다른 ID를 입력해주세요.',
			]);
		}
	}
	private function emailCheckServices(Request $request)
	{
		if($request->sid > 0){
			$user = User::withTrashed()->where(['email' => $request->email, 'del'=>'N', 'create_status'=>'N'])->whereNotIn('sid',[$request->sid])->first();
		}else{
			$user = User::withTrashed()->where(['email' => $request->email, 'del'=>'N', 'create_status'=>'N'])->first();
		}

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
		if($request->create_status == 'Y'){
			$user = User::withTrashed()->where(['license_number' => $request->license_number, 'del'=>'N', 'create_status'=>'N'])->whereNotIn('sid',[$request->sid])->first();
		}else{
			$user = User::withTrashed()->where(['license_number' => $request->license_number, 'del'=>'N', 'create_status'=>'N'])->first();
		}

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
		$user = User::where(['name_kr' => $request->name_kr, 'email'=>$request->email, 'del'=>'N'])->first();

		$this->setJsonData('addCss', [
			$this->ajaxActionCss('.find-result-con', 'display', 'block'),
		]);

		if (empty($user)) {
			$this->setJsonData('input', [
				$this->ajaxActionInput('#forget-frm input[name=name_kr]', ''),
				$this->ajaxActionInput('#forget-frm input[name=email]', ''),
			]);
		}

		$html = view('auth.forget-id-result', [
			'user' => $user,
			'name' => $request->name_kr,
		])->render();

		return $this->returnJsonData('html', [
			$this->ajaxActionHtml('.find-result-con', $html),
		]);
	}

	private function forgetPassword(Request $request)
	{
		$user = User::where(['uid' => $request->uid, 'name_kr' => $request->name_kr, 'del'=>'N'])->first();

		if (empty($user)) {

			return $this->returnJsonData('result', [
				'res' => 'NOT',
				'html' => view('auth.forget-pw-result', [
					'user' => null,
					'tempPassword' => '',
				])->render(),
			]);

		} else {

			$this->transaction();

			try {
				$tempPassword = $this->tempPassword();
				$user->password = Hash::make($tempPassword);
				$user->imsi_password = 'Y';
				$user->password_at = date('Y-m-d H:i:s');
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
					return $mailResult;
				}

				$this->dbCommit( ( checkUrl() == 'admin' ? '관리자 ' : '사용자' ).' - 비밀번호 찾기');

				return $this->returnJsonData('result', [
					'res' => 'SUC',
					'html' => view('auth.forget-pw-result', [
						'user' => $user,
						'tempPassword' => $tempPassword,
					])->render(),
				]);

			} catch (\Exception $e) {
				return $this->dbRollback($e);
			}
		}
	}
	private function tempPassword()
	{
		$feed1 = "0123456789";
		$feed2 = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ";
		$tempPassword = '';

		for ($i = 0; $i < 3; $i++) {
			$tempPassword .= substr($feed1, rand(0, strlen($feed1) - 1), 1);
		}

		for ($i = 0; $i < 3; $i++) {
			$tempPassword .= substr($feed2, rand(0, strlen($feed2) - 1), 1);
		}

		return str_shuffle($tempPassword);
	}

	private function userModifyServices(Request $request)
	{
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
			$user->updated_at = now();
			$user->update();

			$this->dbCommit( ( checkUrl() == 'admin' ? '관리자 ' : '사용자' ).' - 회원정보 수정');

			return $this->returnJsonData('alert', [
				'case' => true,
				'msg' => '수정 되었습니다.',
				'location' => $this->ajaxActionLocation('reload'),
			]);
		} catch (\Exception $e) {
			return $this->dbRollback($e);
		}
	}
}