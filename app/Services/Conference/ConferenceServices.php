<?php

namespace App\Services\Conference;

use App\Models\Conference;
use App\Services\AppServices;
use Illuminate\Http\Request;

class ConferenceServices extends AppServices
{
	public function pastService(Request $request)
	{
		return $this->listService('past');
	}

	public function currentService(Request $request)
	{
		return $this->listService('current');
	}

	private function listService(string $case)
	{
		$query = Conference::publicList();

		if ($case == 'past') {
			$query->past()->orderByDesc('event_end')->orderByDesc('sid');
		} else {
			$query->current()->orderBy('event_start')->orderByDesc('sid');
		}

		return [
			'list' => $query->get(),
			'case' => $case,
		];
	}
}
