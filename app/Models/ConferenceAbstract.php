<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;

class ConferenceAbstract extends Model
{
	protected $primaryKey = 'sid';

	protected $guarded = [
		'sid',
	];

	protected $casts = [
		'created_at' => 'datetime',
		'updated_at' => 'datetime',
		'affiliations' => 'array',
		'authors' => 'array',
	];

	public function conference()
	{
		return $this->belongsTo(Conference::class, 'conference_sid', 'sid');
	}

	public function setByData($data)
	{
		$dataArr = is_array($data) ? $data : $data->all();

		if (empty($this->sid)) {
			$this->conference_sid = $dataArr['conference_sid'];
			$this->submit_status = Conference::code('draft');
		}

		foreach ([
			'present_type', 'subject',
			'presenter_name', 'presenter_org', 'presenter_email', 'presenter_phone',
			'corresponding_name', 'corresponding_org', 'corresponding_email', 'corresponding_phone',
		] as $column) {
			$this->{$column} = $dataArr[$column] ?? null;
		}
		foreach (array_keys(getConfig('conference')['content_section']) as $no) {
			$this->{'content' . $no} = $dataArr['content' . $no] ?? null;
		}
		$this->affiliations = $dataArr['affiliations'] ?? [];
		$this->authors = $dataArr['authors'] ?? [];
		if (array_key_exists('memo', $dataArr)) {
			$this->memo = $dataArr['memo'];
		}
		// 값이 있을 때만 갱신한다. 관리자 수정에서 비우면 기존 비밀번호가 유지된다.
		if (!empty($dataArr['password'])) {
			$this->password = Hash::make($dataArr['password']);
		}
	}

	public static function blankAffiliation(): array
	{
		return ['no' => 1, 'affiliation' => '', 'department' => ''];
	}

	public static function blankAuthor(): array
	{
		return ['no' => 1, 'first' => '', 'last' => '', 'presenter' => '', 'aff1' => '', 'aff2' => ''];
	}

	public static function plainText(string $html): string
	{
		$text = html_entity_decode(strip_tags($html), ENT_QUOTES, 'UTF-8');

		return str_replace(["\r", "\n"], '', $text);
	}

	public static function plainLength(string $html): int
	{
		return mb_strlen(self::plainText($html));
	}

	public static function validPassword(string $password): bool
	{
		$pattern = (string) (getConfig('conference')['password']['pattern'] ?? '');

		return $pattern != '' && (bool) preg_match('#' . str_replace('#', '\#', $pattern) . '#', $password);
	}

	public function bodyLength(): int
	{
		$sum = 0;
		foreach (array_keys(getConfig('conference')['content_section']) as $no) {
			$sum += self::plainLength((string) $this->{'content' . $no});
		}

		return $sum;
	}

	public function pickedAuthor(): ?array
	{
		foreach ($this->authors ?? [] as $row) {
			if (($row['presenter'] ?? '') == 'Y') {
				return $row;
			}
		}

		return null;
	}

	public function pickedPresenterName(): string
	{
		$row = $this->pickedAuthor();
		if (!$row) {
			return (string) $this->presenter_name;
		}

		return trim((string) ($row['first'] ?? '') . ' ' . (string) ($row['last'] ?? ''));
	}

	public function pickedPresenterOrg(): string
	{
		$row = $this->pickedAuthor();
		$no = (string) ($row['aff1'] ?? '');
		foreach ($this->affiliations ?? [] as $aff) {
			if ($no != '' && (string) ($aff['no'] ?? '') == $no) {
				return trim((string) ($aff['affiliation'] ?? '') . ' ' . (string) ($aff['department'] ?? ''));
			}
		}

		return (string) $this->presenter_org;
	}
}
