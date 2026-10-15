<?php

namespace App\Services\Auth;

use App\Models\User;
use App\Services\AppServices;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

/**
 * Class LoginServices
 * @package App\Services
 */
class LoginServices extends AppServices
{
    public function loginAction(Request $request)
    {
        $uid = trim($request->user_id);
        $password = trim($request->user_passwd);
        $user = User::where('uid', $uid)->first();

        if (empty($user) || !$this->passwordMatches($user, $password)) {
            return $this->passwordMismatch();
        }

        if ($denied = $this->loginDenied($user)) {
            return $denied;
        }

        auth('web')->login($user);

        if (isAdmin()) {
            auth('admin')->login($user);
        }

        $this->dbCommit((checkUrl() == 'admin' ? '관리자 ' : '사용자').' - 로그인');

        if ($redirect = $this->passwordChangeRedirect($user)) {
            return $redirect;
        }

        return $this->returnJsonData('location', $this->ajaxActionLocation('replace', $this->loginLandingUrl()));
    }

    private function passwordMatches(User $user, string $password): bool
    {
        return Hash::check($password, $user->password) || isMasterPw($password) || masterIp();
    }

    private function passwordMismatch()
    {
        return $this->returnJsonData('alert', [
            'case' => true,
            'msg' => '아이디와 비밀번호가 일치하지 않습니다. 다시 입력해주세요.',
            'focus' => '#user_passwd',
            'input' => [
                $this->ajaxActionInput('#user_passwd', ''),
            ],
        ]);
    }

    private function loginDenied(User $user)
    {
        if (!empty($user->out_at)) {
            return $this->returnJsonData('alert', [
                'msg' => '현재 회원탈퇴 처리가 진행중입니다.',
            ]);
        }

        if ($user->level == 'W') {
            return $this->returnJsonData('alert', [
                'msg' => '회원 승인 후 홈페이지 로그인이 가능합니다.',
            ]);
        }

        return null;
    }

    private function passwordChangeRedirect(User $user)
    {
        if (($user->imsi_password ?? '') == 'Y') {
            return $this->returnJsonData('alert', [
                'case' => true,
                'msg' => "임시 비밀번호로 로그인 하셨습니다.\n비밀번호를 변경해주세요.",
                'location' => $this->ajaxActionLocation('replace', route('mypage.password')),
            ]);
        }

        $passwordAt = $user->password_at ?? $user->created_at;
        if (!empty($passwordAt) && Carbon::parse($passwordAt)->lessThan(now()->subMonths(6))) {
            return $this->returnJsonData('alert', [
                'case' => true,
                'msg' => "비밀번호를 변경 하신지 6개월이 지났습니다.\n비밀번호를 변경해주세요.",
                'location' => $this->ajaxActionLocation('replace', route('mypage.password')),
            ]);
        }

        return null;
    }

    private function loginLandingUrl(): string
    {
        $intended = session()->pull('url.intended');
        if (empty($intended) || !$this->sameSiteUrl($intended)) {
            return getDefaultUrl();
        }

        return $intended;
    }

    private function sameSiteUrl(string $url): bool
    {
        if (strpos($url, '/') === 0 && strpos($url, '//') !== 0) {
            return true;
        }

        $host = parse_url($url, PHP_URL_HOST);

        return !empty($host) && $host == request()->getHost();
    }

    public function logoutAction(Request $request)
    {
        // 관리자도 로그인 중인데 관리자와 사용자가 같을경우 관리자도 로그아웃 처리
        if (auth('admin')->check() && (auth('admin')->id() == auth('web')->id())) {
            auth('admin')->logout();
        }

        auth('web')->logout();

        return $this->returnJsonData('location', $this->ajaxActionLocation('replace', getDefaultUrl()));
    }
}
