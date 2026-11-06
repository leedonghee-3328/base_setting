<?php

namespace App\Models;

use App\Models\Traits\SiteTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Board extends Model
{
	use SoftDeletes, SiteTrait;

	const NEW_EXPOSURE_DAYS = 7;

	const PERMISSION_WRITE = 'write';

	const PERMISSION_VIEW = 'view';

	const PERMISSION_LIST = 'list';

	const DATE_D = 'D';

	const DATE_L = 'L';

	protected array|\Illuminate\Http\Request|null $pendingData = null;

	protected $guarded = [];

	protected static function booted()
	{
		static::creating(function ($board) {
			static::syncCreate($board);
		});

		static::deleting(function ($board) {
			static::syncDelete($board);
		});

		static::saved(function ($board) {
			static::syncFile($board);
			static::syncThumbnail($board);
			static::syncPopup($board);
			static::syncPlupload($board);
		});
	}

	protected static function syncCreate($board): void
	{
		$data = $board->pendingData;
		$board->code = $data['code'] ?? $board->code;
		$board->{self::USER_FK} = $board->currentUserKey(is_array($data) ? $data : []);
	}

	protected static function syncDelete($board): void
	{
		$board->popup()->delete();

		$board->files()->each(function ($file) {
			$file->delete();
		});
	}

	protected static function syncPopup($board): void
	{
		$data = $board->pendingData;

		if (!$board->dataFilled($data, 'use_popup')) {
			return;
		}

		$popup = $board->popup;

		if ($board->use_popup == self::ENUM_Y) {
			if (!$popup) {
				$popup = $board->popup()->make();
			}

			$popup->setByData($data);
			$popup->save();
		} else {
			optional($popup)->delete();
		}
	}

	protected static function syncThumbnail($board): void
	{
		$data = $board->pendingData;

		if (!$board->isRequest($data)) {
			return;
		}

		$boardConfig = self::getBoardConfig($board->code);
		$nameField = $boardConfig['thumbnail']['name_field'] ?? null;
		$pathField = $boardConfig['thumbnail']['path_field'] ?? null;

		if (!$nameField || !$pathField) {
			return;
		}

		$thumbnail = $data->file('thumbnail');
		$shouldDelete = ($data['thumbnail_del'] ?? '') == self::ENUM_Y;

		if ($shouldDelete) {
			$board->fileDelete($pathField);

			if (!$thumbnail) {
				$board->{$nameField} = null;
				$board->{$pathField} = null;
			}
		}

		if ($thumbnail) {
			$board->fileUpload([
				'file' => $thumbnail,
				'directory' => "{$boardConfig['directory']}/thumbnail",
				'name_field' => $nameField,
				'path_field' => $pathField,
			]);
		}

		$board->saveQuietly();
	}

	protected static function syncFile($board): void
	{
		$data = $board->pendingData;

		if (!$board->isRequest($data)) {
			return;
		}

		$boardConfig = self::getBoardConfig($board->code);

		foreach ($boardConfig['file'] ?? [] as $key => $val) {
			$nameField = $val['name_field'];
			$pathField = $val['path_field'];
			$file = $data->file("file{$key}");
			$shouldDelete = ($data["file{$key}_del"] ?? '') == self::ENUM_Y;

			if ($shouldDelete) {
				$board->fileDelete($pathField);

				if (!$file) {
					$board->{$nameField} = null;
					$board->{$pathField} = null;
				}
			}

			if ($file) {
				$board->fileUpload([
					'file' => $file,
					'directory' => $boardConfig['directory'],
					'name_field' => $nameField,
					'path_field' => $pathField,
				]);
			}
		}

		$board->saveQuietly();
	}

	protected static function syncPlupload($board): void
	{
		$data = $board->pendingData;
		$plupload = $data['plupload'] ?? null;
		$shouldDelete = $data['plupload_del'] ?? [];
		$uploadFile = $plupload ? json_decode($plupload, true) : [];

		foreach ($uploadFile ?? [] as $fileInfo) {
			$file = $board->files()->make();
			$file->setByData($fileInfo);
			$file->save();
		}

		if ($shouldDelete) {
			$board->files()->whereKey($shouldDelete)->get()->each(function ($file) {
				$file->delete();
			});
		}
	}

	public static function getBoardConfig($code)
	{
		return config('site.board.' . $code, []);
	}

	public function getListUrl()
	{
		$code = $this->currentRequest()->code ?? $this->code;

		return route('board', ['code' => $code]);
	}

	public function scopeDefault($query, $code, $withCount = false)
	{
		$query->where('code', $code)
			->when(!isAdmin(), function ($q) {
				$q->where('use_hide', self::ENUM_N);
			});

		if ($withCount) {
			$query->withCount(['files']);
		}

		return $query;
	}

	public function scopeNotices($query, $withCount = false)
	{
		return $query->default('notice', $withCount)->where('use_notice', self::ENUM_Y);
	}

	public function scopePopups($query, $exception = [])
	{
		$today = now()->format('Y-m-d');

		return $query->whereKeyNot($exception)
			->where('use_popup', self::ENUM_Y)
			->withCount(['files'])
			->when(!isAdmin(), function ($q) {
				$q->where('use_hide', self::ENUM_N);
			})
			->whereHas('popup', function ($q) use ($today) {
				$q->where('popup_sDate', '<=', $today)
					->where('popup_eDate', '>=', $today);
			});
	}

	public function scopePrevOf($query, Board $board)
	{
		$keyName = $board->getKeyName();

		return $query->where($keyName, '>', $board->getKey())
			->orderBy($keyName, 'asc');
	}

	public function scopeNextOf($query, Board $board)
	{
		$keyName = $board->getKeyName();

		return $query->where($keyName, '<', $board->getKey())
			->orderBy($keyName, 'desc');
	}

	public function setByData($data)
	{
		$this->pendingData = $data;

		$matchingFields = [
			'writer' => 'writer',
			'email' => 'email',
			'gubun' => 'gubun',
			'category' => 'category',
			'subject' => 'subject',
			'content' => 'content',
			'link_url' => 'link_url',
			'notice_sDate' => 'notice_sDate',
			'notice_eDate' => 'notice_eDate',
			'event_sDate' => 'event_sDate',
			'event_eDate' => 'event_eDate',
			'place' => 'place',
		];

		$this->assignFields($matchingFields, $data);

		$this->date_type = $data['date_type'] ?? self::DATE_D;
		$this->use_hide = $data['use_hide'] ?? self::ENUM_N;
		$this->use_main = $data['use_main'] ?? self::ENUM_N;
		$this->use_popup = $data['use_popup'] ?? self::ENUM_N;
		$this->use_notice = $data['use_notice'] ?? self::ENUM_N;
		$this->use_secret = $data['use_secret'] ?? self::ENUM_N;
	}

	public function user()
	{
		return $this->belongsTo(User::class, self::USER_FK)->withTrashed();
	}

	public function files()
	{
		return $this->hasMany(BoardFile::class, self::BOARD_FK);
	}

	public function popup()
	{
		return $this->hasOne(BoardPopup::class, self::BOARD_FK);
	}

	public function logs()
	{
		return $this->hasMany(BoardHitLog::class, self::BOARD_FK);
	}

	public function hearts()
	{
		return $this->hasMany(Heart::class, 'bsid', 'sid');
	}

	public function getGubun()
	{
		$boardConfig = self::getBoardConfig($this->code);

		return $boardConfig['gubun']['item'][$this->gubun ?? ''] ?? '';
	}

	public function getCategory()
	{
		$boardConfig = self::getBoardConfig($this->code);

		return $boardConfig['category']['item'][$this->category ?? ''] ?? '';
	}

	public function eventPeriod($format, $yoil = false)
	{
		$sDate = $this->event_sDate;
		$eDate = $this->event_eDate;
		$period = empty($sDate) ? '' : convertDate($sDate, $format);

		if ($yoil && $sDate) {
			$period .= ' (' . getYoil($sDate) . ')';
		}

		if ($eDate && $this->date_type == self::DATE_L) {
			$period .= ' ~ ' . convertDate($eDate, $format);

			if ($yoil) {
				$period .= ' (' . getYoil($eDate) . ')';
			}
		}

		return $period;
	}

	public function isNew($day = self::NEW_EXPOSURE_DAYS)
	{
		if (!$this->created_at) {
			return '';
		}

		return $this->created_at->greaterThan(now()->subDays($day)) ? '<span class="ic-new">N</span>' : '';
	}

	public function downloadUrl($field)
	{
		return $this->getDownloadUrl([
			'type' => 'only',
			'case' => 'board',
			'pk' => enCryptString($this->getKey()),
			'param' => ['field' => $field],
		]);
	}

	public function plDownloadUrl()
	{
		$count = $this->files()->count();

		if ($count == 0) {
			return "javascript:alert('다운로드 가능한 파일이 없습니다.')";
		}

		if ($count == 1) {
			return $this->files[0]->downloadUrl();
		}

		return $this->getDownloadUrl([
			'type' => 'zip',
			'case' => 'board',
			'pk' => enCryptString($this->getKey()),
		]);
	}

	public function permissionCheck($code, $type)
	{
		$guard = checkUrl();
		$boardConfig = self::getBoardConfig($code);
		$permission = $boardConfig['permission'][$type] ?? [];
		$isAdminUser = isAdmin();
		$noPermission = empty($permission);
		$inPermission = in_array($guard, $permission);

		if ($type == self::PERMISSION_WRITE && $this->getKey() && !$isAdminUser) {
			return ($noPermission || $inPermission) && $this->{self::USER_FK} == $this->currentUserKey();
		}

		return ($isAdminUser || $noPermission || $inPermission);
	}
}
