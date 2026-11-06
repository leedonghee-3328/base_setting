<?php

namespace App\Http\Middleware\Site;

use App\Models\Board;
use Closure;
use Illuminate\Http\Request;

class BoardCheck
{
	public function handle(Request $request, Closure $next)
	{
		$code = $request->code;
		$config = Board::getBoardConfig($code);

		if (empty($config)) {
			return notFoundRedirect();
		}

		if (!empty($config['use']['login']) && !thisAuth()->check()) {
			return authRedirect();
		}

		if (!isAdmin()) {
			$board = new Board();

			$allowed = match ($request->route()->getName()) {
				'board' => $board->permissionCheck($code, Board::PERMISSION_LIST),
				'board.view' => $board->permissionCheck($code, Board::PERMISSION_VIEW),
				'board.upsert' => $board->permissionCheck($code, Board::PERMISSION_WRITE),
				default => true,
			};

			if (!$allowed) {
				return denyRedirect();
			}
		}

		return $next($request);
	}
}
