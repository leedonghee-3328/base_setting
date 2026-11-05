<?php

namespace App\Models;

use App\Services\CommonServices;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Board extends Model
{
    use HasFactory, SoftDeletes;

    protected $primaryKey = 'sid';

    protected $guarded = [
        'sid',
        'code',
        'user_sid',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'event_sDate' => 'datetime',
        'event_eDate' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    protected static function booted()
    {
        parent::boot();

        static::forceDeleting(function ($board) {
            $board->popups()->delete();

            // 첨부파일 (plupload) 있을경우 하나씩 삭제
            $board->files()->each(function ($file) {
                $file->delete();
            });

            // 썸네일 있을경우 경로에 있는 실제 파일 삭제
            if (!is_null($board->thumbnail_realfile)) {
                (new CommonServices())->fileDeleteService($board->thumbnail_realfile);
            }

            // 게시판 데이터 삭제시 첨부파일(단일파일) 있을경우 경로에 있는 실제 파일 삭제
            foreach(self::boardConfig()['file'] as $key => $val) {
                $pathField = 'realfile' . $key; // 파일 경로 데이터 저장 컬럼

                if (!empty($board->{$pathField})) {
                    (new CommonServices())->fileDeleteService($board->{$pathField});
                }
            }
        });

        static::saved(function ($board) {
            $data = request();
            $bsid = $board->sid;
            $plupload_file = $data->plupload_file;
            $plupload_file_del = $data->plupload_file_del;

            /* popup */
            $popup = $board->popups; // 기존 팝업 불러오기

            /* 팝업 사용시 정보 생성 */
            if ($board->popup === 'Y') {
                if (is_null($popup)) {
                    // 팝업 정보 없을경우 생성
                    $popup = new BoardPopup();
                    $popup->setByData($data, $bsid);
                    $popup->save();
                } else {
                    // 팝업 정보 있을경우 업데이트
                    $popup->setByData($data, $bsid);
                    $popup->update();
                }
            } else {
                if (!is_null($popup)) {
                    // 팝업 설정 아닐경우 팝업 데이터 있으면 삭제
                    $popup->delete();
                }
            }

            /* 첨부파일 (plupload) */
            if (!empty($plupload_file)) {
                foreach (json_decode($plupload_file, true) as $row) { // 첨부파일 (plupload) 등록
                    $file = new BoardFile();
                    $file->setByData($row, $bsid);
                    $file->save();
                }
            }

            // 첨부파일 (plupload) 삭제
            if (!empty($plupload_file_del)) {
				foreach ($board->files()->whereIn('sid', (array) $plupload_file_del)->get() as $plFile) {
                    $plFile->delete();
                }
            }
        });
    }

    protected static function boardConfig()
    {
        return getConfig("board")[request()->code];
    }

    public function setByData($data)
    {
        $boardConfig = self::boardConfig();

        if (empty($this->sid)) {
            $this->code = $data['code'];
            $this->u_sid = thisPK() ?? 0;
        }

        $gubun = $data['gubun'] ?? null;
        $this->gubun = is_array($gubun) ? '|'.implode('|', $gubun).'|' : $gubun;
        $this->category = $data['category'] ?? null;
        $this->subject = $data['subject'];
        $this->contents = $data['contents'] ?? null;
        $this->link_url = $data['link_url'] ?? null;
        $this->date_type = $data['date_type'] ?? 'D';
        $this->event_sDate = $this->joinEventDateTime($data['event_sDate'] ?? null, $data['event_sTime'] ?? null);
        $this->event_eDate = ($this->date_type == 'D') ? null : $this->joinEventDateTime($data['event_eDate'] ?? null, $data['event_eTime'] ?? null);
        $this->place = $data['place'] ?? null;
        $this->notice = $data['notice'] ?? 'N';
        $this->popup = $data['popup'] ?? 'N';
        $this->main = $data['main'] ?? 'N';
        $this->hide = $data['hide'] ?? 'N';
//        $this->secret = $data['secret'] ?? 'N';

        /* 첨부파일 업로드 or 삭제 */
        foreach($boardConfig['file'] as $key => $val) {
            $file = $data->file("file" . $key) ?? null; // 첨부파일
            $fileDel = $data->{"file" . $key . '_del'} ?? null; // 파일삭제
            $pathField = 'realfile' . $key; // 파일 경로 데이터 저장 컬럼
            $nameField = 'filename' . $key; // 파일 이름 데이터 저장 컬럼

            // 파일 삭제이면서 기존 첨부파일 있을경우 경로에 있는 실제 파일 삭제
            if ($fileDel && !is_null($this->{$pathField})) {
                (new CommonServices())->fileDeleteService($this->{$pathField});

                // 첨부파일이 없다면 기존 파일경로 및 파일명 초기화
                if (is_null($file)) {
                    $this->{$pathField} = null;
                    $this->{$nameField} = null;
                }
            }

            // 첨부파일 있을경우 업로드후 경로 저장
            if ($file) {
                $directory = $boardConfig['directory'];
                $uploadFile = (new CommonServices())->fileUploadService($file, $directory);
                $this->{$pathField} = $uploadFile['realfile'];
                $this->{$nameField} = $uploadFile['filename'];
            }
        }

        /* 썸네일 파일 업로드 or 삭제 */
        $thumbnail = $data->file("thumbnail") ?? null; // 썸네일 첨부파일
        $thumbnailDel = $data->thumbnail_del ?? null; // 썸네일 파일삭제

        // 파일 삭제이면서 기존 썸네일 있을경우 경로에 있는 실제 파일 삭제
        if ($thumbnailDel && !is_null($this->thumbnail_realfile)) {
            (new CommonServices())->fileDeleteService($this->thumbnail_realfile);

            // 썸네일 없다면 기존 파일경로 및 파일명 초기화
            if (is_null($thumbnail)) {
                $this->thumbnail_realfile = null;
                $this->thumbnail_filename = null;
            }
        }

        // 썸네일 있을경우 업로드후 경로 저장
        if ($thumbnail) {
            $directory = $boardConfig['directory'] . '/thumbnail';
            $uploadFile = (new CommonServices())->fileUploadService($thumbnail, $directory);
            $this->thumbnail_realfile = $uploadFile['realfile'];
            $this->thumbnail_filename = $uploadFile['filename'];
        }
    }

    private function joinEventDateTime($date, $time)
    {
        if (empty($date)) {
            return null;
        }

        $date = substr((string) $date, 0, 10);
        if (empty($time)) {
            return $date;
        }

        return $date.' '.substr((string) $time, 0, 5).':00';
    }

    public function getUserSidAttribute()
    {
        return $this->attributes['u_sid'] ?? 0;
    }

    public function files()
    {
        return $this->hasMany(BoardFile::class, 'bsid');
    }

    public function popups()
    {
        return $this->hasOne(BoardPopup::class, 'bsid');
    }

    public static function activePopups()
    {
        $except = [];
        foreach ($_COOKIE as $key => $val) {
            if (strpos($key, 'board-popup-') === 0 && $val == 'done') {
                $except[] = (int) str_replace('board-popup-', '', $key);
            }
        }

        $today = now()->format('Y-m-d');

        return self::with(['popups', 'files'])
            ->where('popup', 'Y')
            ->where('hide', 'N')
            ->whereHas('popups', function ($query) use ($today) {
                $query->where('popup_sDate', '<=', $today)
                    ->where('popup_eDate', '>=', $today)
                    ->where('popup_skin', '!=', 'N');
            })
            ->when($except, function ($query) use ($except) {
                $query->whereNotIn('sid', $except);
            })
            ->orderByDesc('sid')
            ->get();
    }

    public function downloadUrl($field) // 게시판 첨부 파일 다운로드
    {
        return route('download', [
            'type' => 'only',
            'tbl' => 'board',
            'sid' => enCryptString($this->sid),
            'field' => $field,
        ]);
    }

    public function plDownloadUrl() // 게시판 plupload 전체 파일 다운로드
    {
        switch ($this->files()->count()) {
            case 0: // 파일이 없을경우 (그럴일 없겠지만 혹시나)
                return 'javascript:void(0);';

            case 1: // 게시판 plupload 파일이 하나일 경우 파일만 다운로드
                return $this->files[0]->download();

            default: // 게시판 plupload 파일이 여러개일 경우 압축 파일로 다운로드
                return route('download', ['type' => 'zip', 'tbl' => 'board', 'sid' => enCryptString($this->sid)]);
        }
    }

    public function isNew($hour = 72) // 기본 72 시간 or 변수시간 기준으로 신규게시글 체크
    {
        return (now() <= $this->created_at->addHour($hour)) ? '<span class="ic-new">N</span>' : '';
    }

    public function gubunTxt()
    {
        return self::boardConfig()['gubun']['item'][$this->gubun];
    }

    public function categoryTxt()
    {
        return self::boardConfig()['category']['item'][$this->category];
    }

    public function eventPeriod()
    {
        $sDate = date('Y.m.d', strtotime($this->event_sDate));
        $sYoil = getYoil($this->event_sDate);

        $txt = "{$sDate} ({$sYoil})";

        if ($this->date_type === 'L') {
            $eDate = date('m.d', strtotime($this->event_eDate));
            $eYoil = getYoil($this->event_eDate);

            $txt .= " ~ {$eDate} ({$eYoil})";
        }

        return $txt;
    }

    public function isHeart($u_sid = null)
    {
        return Heart::where(['bsid'=>$this->sid, 'user_sid'=>$u_sid])->exists();
    }

    // Board 모델에서
    public function hearts()
    {
        return $this->hasMany(Heart::class, 'bsid');
    }
}
