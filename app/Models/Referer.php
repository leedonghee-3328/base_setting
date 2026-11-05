<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Jenssegers\Agent\Agent;

class Referer extends Model
{
	use HasFactory;

	protected $primaryKey = 'sid';

	protected $guarded = [
		'sid',
	];

	private function getKeyWord($referer)
	{
		$query = [];
		parse_str((string) parse_url((string) $referer, PHP_URL_QUERY), $query);

		foreach (['q', 'query', 'keyword', 'kwd'] as $key) {
			if (!empty($query[$key]) && is_string($query[$key])) {
				return mb_substr(trim($query[$key]), 0, 255);
			}
		}

		return null;
	}

	public function setByData()
	{
		$agent = new Agent();
		$request = request();
		$referer = $request->headers->get('referer');

		$this->lang = 'ko';
		$this->ip = $request->ip();
		$this->u_sid = thisAuth()->check() ? thisPK() : null;
		$this->referer = $referer ? mb_substr($referer, 0, 255) : '직접접속';
		$this->browser = (string) ($agent->browser() ?: '-');
		$this->platform = (string) ($agent->platform() ?: '-');
		$this->keyword = $this->getKeyWord($referer);
	}
}
