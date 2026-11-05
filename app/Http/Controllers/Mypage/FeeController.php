<?php

namespace App\Http\Controllers\Mypage;

use App\Http\Controllers\Controller;
use App\Services\Mypage\FeeServices;
use App\Services\Mypage\KcpServices;
use Illuminate\Http\Request;

class FeeController extends Controller
{
    private $feeServices;
    private $kcpServices;

    public function __construct()
    {
        $this->feeServices = (new FeeServices());
        $this->kcpServices = (new KcpServices());

        view()->share([
            'userConfig' => getConfig('user'),
            'feeConfig' => getConfig('fee'),
            'main_menu' => 'M7',
            'sub_menu' => 'S7',
        ]);
    }

    public function fee(Request $request)
    {
        return view('mypage.fee.list', $this->feeServices->listService($request));
    }

    public function upsert(Request $request)
    {
        return view('mypage.fee.upsert', $this->feeServices->upsertService($request));
    }


    public function csrf()
    {
        return response()->json(['token' => csrf_token()]);
    }

    public function receipt(Request $request)
    {
//        view()->share(['sub_menu' => 'S4']);
        return view('mypage.fee.popup.receipt', $this->feeServices->receiptService($request));
    }
    public function feeData(Request $request)
    {
        return $this->feeServices->dataAction($request);
    }

    public function kcp(Request $request)
    {
        return view('mypage.fee.kcp-result', $this->kcpServices->approveService($request));
    }

    public function kcpTrade(Request $request)
    {
        $data = $this->kcpServices->tradeService($request);
        if (empty($data['ok'])) {
            return view('mypage.fee.kcp-result', $data);
        }

        return view('mypage.fee.kcp-mobile', $data);
    }
}
