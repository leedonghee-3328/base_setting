<?php

namespace App\Http\Middleware\Site;

use Closure;
use Illuminate\Http\Request;

class BoardCheck
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        $code = $request->code; // 게시판 code
        if ($code == 'member-job') {
            return redirect(str_replace('/board/member-job', '/board/job', $request->fullUrl()));
        }
        $config = getConfig('board')[$code] ?? null; // 게시판 config

        if (is_null($config)) {
            return notFoundRedirect();
        }

        if ($config['use']['login'] && !thisAuth()->check()) {
            return $this->loginGuide($config);
        }

        // 관리자 계정이 아닐경우 권한체크
        if (!isAdmin()) {
            $userLevel = thisLevel(); // 회원 권한

            // 접근 권한이 설정되어있을 경우 해당 level 체크
            switch ($request->route()->getName()) {
                case 'board': // 리스트 권한
                case 'board.link': // 웹진 링크 이동. 목록과 같은 권한
                    $listPermission = $config['permission']['list'];

                    if (!empty($listPermission) && !in_array($userLevel, $listPermission)) {
                        return $this->denyOrGuide();
                    }
                    break;

                case 'board.upsert': // 작성·수정 화면은 관리자만
                    return $this->denyOrGuide($config);

                case 'board.view': // 상세페이지 권한
                    $viewPermission = $config['permission']['view'];

                    if (!empty($viewPermission) && !in_array($userLevel, $viewPermission)) {
                        return $this->denyOrGuide();
                    }
                    break;

                default:
                    break;
            }
        }

        return $next($request);
    }

    private function loginGuide(array $config)
    {
        if (request()->ajax() || !request()->isMethod('GET')) {
            return authRedirect();
        }

        session()->put('url.intended', request()->fullUrl());

        return response()->view('page.login-guide', [
            'main_menu' => $config['menu']['main'] ?? '',
            'sub_menu' => $config['menu']['sub'] ?? '',
        ]);
    }

    private function denyOrGuide(array $config = [])
    {
        if (!thisAuth()->check() && request()->isMethod('GET') && !request()->ajax()) {
            return $this->loginGuide($config);
        }

        return denyRedirect();
    }
}
