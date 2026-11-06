<?php

namespace App\Models;

use App\Models\Traits\SiteTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BoardFile extends Model
{
	use SiteTrait, SoftDeletes;

	protected array|\Illuminate\Http\Request|null $pendingData = null;

	protected $guarded = [];

	protected static function booted()
	{
		static::creating(function ($file) {
			$file->{self::USER_FK} = $file->currentUserKey();
		});

		static::deleting(function ($file) {
			$file->fileDelete('filepath');
		});
	}

	public function setByData($data)
	{
		$this->pendingData = $data;

		$this->assignFields([
			'filepath' => 'upload_path',
			'filename' => 'original_name',
		], $data);
	}

	public function user()
	{
		return $this->belongsTo(User::class, self::USER_FK)->withTrashed();
	}

	public function board()
	{
		return $this->belongsTo(Board::class, self::BOARD_FK);
	}

	public function downloadUrl()
	{
		return $this->getDownloadUrl([
			'type' => 'only',
			'case' => 'board-file',
			'pk' => enCryptString($this->getKey()),
		]);
	}
}
