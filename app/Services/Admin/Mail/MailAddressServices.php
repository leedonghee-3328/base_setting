<?php

namespace App\Services\Admin\Mail;

use App\Models\MailAddress;
use App\Models\MailAddressDetail;
use App\Services\AppServices;
use Illuminate\Http\Request;

/**
 * Class MailAddressServices
 * @package App\Services
 */
class MailAddressServices extends AppServices
{
    public function indexService(Request $request)
    {
        $query = MailAddress::withCount('list')->orderByDesc('sid');

        if($request->title) {
            $query->where('title', 'LIKE', "%{$request->title}%");
        }

        $list = $query->paginate(20);
        $this->data['list'] = setListSeq($list);

        return $this->data;
    }

    public function upsertService(Request $request)
    {
        $sid = $request->sid;
        $this->data['address'] = empty($sid) ? [] : MailAddress::findOrFail($sid);

        return $this->data;
    }

    public function detailService(Request $request)
    {
        $this->data['address'] = MailAddress::findOrFail($request->ma_sid);

        $query = $this->data['address']->list()->orderByDesc('sid');

        if (!empty($request->field) && !empty($request->keyword)) {
            $query->where($request->field, 'LIKE', "%{$request->keyword}%");
        }

        $list = $query->paginate(20)->appends(request()->except(['page']));
        $this->data['list'] = setListSeq($list);

        return $this->data;
    }

    public function detailUpsertService(Request $request)
    {
        $sid = $request->sid;

        $this->data['addressDetail'] = empty($sid)
            ? null
            : MailAddressDetail::findOrFail($sid);

        return $this->data;
    }

    public function dataAction(Request $request)
    {
        return match ($request->case) {
            'address-create' => $this->addressCreateService($request),
            'address-update' => $this->addressUpdateService($request),
            'address-delete' => $this->addressDeleteService($request),
            'collective-create' => $this->collectiveCreateService($request),
            'individual-create' => $this->individualCreateService($request),
            'individual-update' => $this->individualUpdateService($request),
            'addressDetail-delete' => $this->addressDetailDeleteService($request),
            default => notFoundRedirect(),
        };
    }

    private function addressCreateService(Request $request)
    {
        return $this->runTransaction('관리자 메일 주소록 생성', function () use ($request) {

            $address = (new MailAddress());
            $address->setByData($request);
            $address->save();
			return $this->returnJsonData('alert', [
                'case' => true,
                'msg' => "생성 되었습니다.",
                'winClose' => $this->ajaxActionWinClose(true)
            ]);
		});
    }

    private function addressUpdateService(Request $request)
    {
        return $this->runTransaction('관리자 메일 주소록 수정', function () use ($request) {

            $address = MailAddress::findOrFail($request->sid);
            $address->setByData($request);
            $address->update();
			return $this->returnJsonData('alert', [
                'case' => true,
                'msg' => "수정 되었습니다.",
                'winClose' => $this->ajaxActionWinClose(true)
            ]);
		});
    }

    private function addressDeleteService(Request $request)
    {
        return $this->runTransaction('관리자 메일 주소록 삭제', function () use ($request) {

            $address = MailAddress::findOrFail($request->sid);
            $address->delete();
			return $this->returnJsonData('alert', [
                'case' => true,
                'msg' => "삭제 되었습니다.",
                'location' => $this->ajaxActionLocation('reload')
            ]);
		});
    }

    private function collectiveCreateService(Request $request)
    {
        $this->transaction();
        
        try {
            foreach (json_decode($request->data) ?? [] as $data) {
                if (!empty($data->name) && !empty($data->email)) {
                    $data->ma_sid = $request->ma_sid;

                    $addressDetail = (new MailAddressDetail());
                    $addressDetail->setByData($data);
                    $addressDetail->save();
                }
            }

            $this->dbCommit('관리자 - 주소록 일괄 등록');

            return $this->returnJsonData('alert', [
                'case' => true,
                'msg' => "등록 되었습니다.",
                'winClose' => $this->ajaxActionWinClose(true)
            ]);
        } catch (\Exception $e) {
            return $this->dbRollback($e);
        }
    }

    private function individualCreateService(Request $request)
    {
        return $this->runTransaction('관리자 - 주소록 개별 등록', function () use ($request) {

            $addressDetail = (new MailAddressDetail());
            $addressDetail->setByData($request);
            $addressDetail->save();
			return $this->returnJsonData('alert', [
                'case' => true,
                'msg' => "등록 되었습니다.",
                'winClose' => $this->ajaxActionWinClose(true)
            ]);
		});
    }

    private function individualUpdateService(Request $request)
    {
        return $this->runTransaction('관리자 - 주소록 개별 수정', function () use ($request) {

            $addressDetail = MailAddressDetail::findOrFail($request->sid);
            $addressDetail->setByData($request);
            $addressDetail->save();
			return $this->returnJsonData('alert', [
                'case' => true,
                'msg' => "수정 되었습니다.",
                'winClose' => $this->ajaxActionWinClose(true)
            ]);
		});
    }

    private function addressDetailDeleteService(Request $request)
    {
        return $this->runTransaction('관리자 - 주소록 명단 삭제', function () use ($request) {

            $addressDetail = MailAddressDetail::findOrFail($request->sid);
            $addressDetail->delete();
			return $this->returnJsonData('alert', [
                'case' => true,
                'msg' => "삭제 되었습니다.",
                'location' => $this->ajaxActionLocation('reload')
            ]);
		});
    }
}
