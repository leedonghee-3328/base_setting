<?php

namespace App\Http\Middleware\Site;

use App\Models\OfficerMember;
use Closure;
use Illuminate\Http\Request;

class ViewShareMenu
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
        $menuHref = function ($item) use (&$menuHref) {
            if (!empty($item['route']) && \Illuminate\Support\Facades\Route::has($item['route'])) {
                $href = route($item['route'], $item['param'] ?? []);
            } else {
                $href = !empty($item['url']) ? $item['url'] : 'javascript:;';
            }

            if ($href == 'javascript:;' && !empty($item['child'])) {
                foreach ($item['child'] as $child) {
                    if (!empty($child['continue'])) {
                        continue;
                    }
                    $childHref = $menuHref($child);
                    if ($childHref != 'javascript:;') {
                        return $childHref;
                    }
                }
            }

            return $href;
        };

        $committeeSpace = false;
        if (checkUrl() == 'web' && thisPK()) {
            $committeeSpace = OfficerMember::hasCommitteeSpace(thisPK());
        }

        view()->share([
            'menu' => config('site.menu-' . checkUrl()) ?? [],
            'menuHref' => $menuHref,
            'committeeSpace' => $committeeSpace,
        ]);

        return $next($request);
    }
}
