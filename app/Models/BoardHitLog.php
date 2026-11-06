<?php

namespace App\Models;

use App\Models\Traits\SiteTrait;
use Illuminate\Database\Eloquent\Model;

class BoardHitLog extends Model
{
	use SiteTrait;

	protected array|\Illuminate\Http\Request|null $pendingData = null;

	protected $guarded = [];

	protected static function booted()
	{
		static::creating(function ($log) {
			$data = $log->pendingData;
			$log->{self::USER_FK} = $log->currentUserKey(is_array($data) ? $data : []);
			$log->ip = $log->currentRequest()->ip();
		});
	}

	public function setByData($data)
	{
		$this->pendingData = $data;
	}

	public function user()
	{
		return $this->belongsTo(User::class, self::USER_FK)->withTrashed();
	}

	public function board()
	{
		return $this->belongsTo(Board::class, self::BOARD_FK)->withTrashed();
	}
}
