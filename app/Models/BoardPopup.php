<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BoardPopup extends Model
{
    use HasFactory;

    protected $primaryKey = 'sid';

    protected $guarded = [
        'sid',
        'bsid',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function setByData($data, $b_sid)
    {
        if (empty($this->sid)) {
            $this->bsid = $b_sid;
            $this->u_sid = thisPK() ?? 0;
        }

        $popup_select = $data['popup_select'];
        $popup_detail = $data['popup_detail'] ?? 'N';
        $popup_contents = ($popup_select == '1') ? $data['contents'] : $data['popup_contents'];
        $popup_skin = $data['popup_skin'] ?? 'A';

        $this->width = $data['width'];
        $this->height = $data['height'];
        $this->position_x = $data['position_x'];
        $this->position_y = $data['position_y'];
        $this->popup_sDate = $data['popup_sDate'];
        $this->popup_eDate = $data['popup_eDate'];
        $this->popup_skin = ($popup_skin == 'none') ? 'N' : substr($popup_skin, 0, 1);
        $this->popup_link = ($popup_detail === 'N') ? null : $data['popup_link'];
        $this->popup_detail = $popup_detail;
        $this->popup_select = $popup_select;
        $this->popup_contents = $popup_contents;
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_sid');
    }

    public function board()
    {
        return $this->belongsTo(Board::class, 'bsid');
    }
}
