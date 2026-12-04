<?php

namespace App\Services\Conference;

use Illuminate\Http\Request;

class ProgramServices extends EventServices
{
	public function indexService(Request $request)
	{
		return $this->page($request, 'Program Detail', 'program', 'detail');
	}

	public function introService(Request $request)
	{
		return $this->page($request, '', '');
	}

	public function greetingService(Request $request)
	{
		return $this->page($request, '인사말', 'greeting', 'greeting');
	}

	public function mapService(Request $request)
	{
		return $this->page($request, '오시는 길', 'map', 'map');
	}

	private function page(Request $request, string $title, string $active, string $sub = '')
	{
		$conference = $this->conference((string) $request->code);
		if (!is_object($conference)) {
			return $conference;
		}

		return $this->shell($conference, $title, $active, $sub);
	}
}
