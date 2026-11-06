<?php

namespace App\Models;

use App\Models\Traits\SiteTrait;
use Illuminate\Database\Eloquent\Model;

class BoardPopup extends Model
{
	use SiteTrait;

	protected array|\Illuminate\Http\Request|null $pendingData = null;

	protected $guarded = [];

	public function setByData($data)
	{
		$board = $this->board;
		$boardConfig = Board::getBoardConfig($board->code);
		$this->pendingData = $data;

		$this->assignFields([
			'popup_skin' => 'popup_skin',
			'popup_select' => 'popup_select',
			'popup_sDate' => 'popup_sDate',
			'popup_eDate' => 'popup_eDate',
		], $data);

		$popupDetail = $data['popup_detail'] ?? self::ENUM_N;
		$popupLink = $popupDetail == self::ENUM_N ? null : ($data['popup_link'] ?? null);
		$popupContent = ($this->popup_select == '1') ? ($data['content'] ?? '') : ($data['popup_content'] ?? '');

		$this->popup_detail = $popupDetail;
		$this->popup_link = $popupLink;
		$this->popup_content = trim((string) $popupContent);
		$this->width = $data['width'] ?? ($boardConfig['popup_width'] ?? 600);
		$this->height = $data['height'] ?? ($boardConfig['popup_height'] ?? 700);
		$this->position_x = $data['position_x'] ?? 0;
		$this->position_y = $data['position_y'] ?? 0;
	}

	public function additionalData()
	{
		$board = $this->board;
		$this->display_style = $board->use_popup == self::ENUM_Y ? '' : 'none';
		$this->detail_display_style = $this->popup_detail == self::ENUM_Y ? '' : 'none';
		$this->content_display_style = $this->popup_select == '2' ? '' : 'none';

		return $this;
	}

	public function user()
	{
		return $this->belongsTo(User::class, self::USER_FK)->withTrashed();
	}

	public function board()
	{
		return $this->belongsTo(Board::class, self::BOARD_FK);
	}
}
