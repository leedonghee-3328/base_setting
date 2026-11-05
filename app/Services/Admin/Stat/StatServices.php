<?php

namespace App\Services\Admin\Stat;

use App\Services\AppServices;
use Illuminate\Http\Request;
use App\Models\Referer;
use App\Models\Counter;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Class StatServices
 * @package App\Services
 */
class StatServices extends AppServices
{
	// 방문 통계
	public function indexService(Request $request)
	{
		$year = $request->year ?? now()->year;
		$month = $request->month ?? now()->format('m');
		$day = $request->day ?? (now()->format('Ym') === ($year . $month) ? now()->format('d') : '01');

		// 월별 데이터
		$monthData = Counter::selectRaw("
				SUM(hit) AS hit, 
				SUM(page) AS page, 
				LPAD(MONTH(created_at), 2, '0') AS month
			")
			->whereYear('created_at', $year)
			->groupBy(DB::raw('MONTH(created_at)'))
			->get()
			->keyBy('month');

		// 일별 데이터
		$dayData = Counter::selectRaw("
				SUM(hit) AS hit, 
				SUM(page) AS page, 
				LPAD(DAY(created_at), 2, '0') AS day
			")
			->whereYear('created_at', $year)
			->whereMonth('created_at', $month)
			->groupBy(DB::raw('DAY(created_at)'))
			->get()
			->keyBy('day');

		// 시간별 데이터 (그래프)
		$graphData = Referer::selectRaw("
				COUNT(sid) AS cnt, 
				LPAD(HOUR(created_at), 2, '0') AS hour
			")
			->whereYear('created_at', $year)
			->whereMonth('created_at', $month)
			->whereDay('created_at', $day)
			->groupBy(DB::raw('HOUR(created_at)'))
			->get()
			->keyBy('hour');

		$this->data['year'] = $year;
		$this->data['month'] = $month;
		$this->data['day'] = $day;
		$this->data['daysInMonth'] = Carbon::createFromDate($year, $month)->daysInMonth;

		$this->data['stat'] = [
			'graph' => $graphData,
			'month' => $monthData,
			'day' => $dayData,
		];

		return $this->data;
	}

	// 유입 경로 목록
	public function refererService(Request $request)
	{
		$year = $request->year ?? date('Y');
		$month = $request->month ?? date('m');
		$day = $request->day ?? '';

		$query = empty($day)
			? Referer::whereYear('created_at', $year)->whereMonth('created_at', $month)
			: Referer::whereYear('created_at', $year)->whereMonth('created_at', $month)->whereDay('created_at', $day);

		$searchFields = ['referer', 'keyword', 'ip'];
		if (in_array($request->search, $searchFields, true) && $request->filled('keyword')) {
			$query->where($request->search, 'LIKE', '%' . trim((string) $request->keyword) . '%');
		}

		$sortMap = [
			'sid' => 'sid',
			'ip' => 'ip',
			'search' => 'browser',
			'keyword' => 'keyword',
			'os' => 'platform',
			'agent' => 'browser',
		];
		$sort = $sortMap[$request->sort] ?? 'sid';
		$order = $request->orderby == 'asc' ? 'asc' : 'desc';
		$query->orderBy($sort, $order);

		$recnums = array_map('strval', array_keys(getConfig('stat')['recnum']));
		$recnum = in_array((string) $request->recnum, $recnums, true) ? (int) $request->recnum : 10;

		$list = $query->paginate($recnum)->appends($request->query());

		$this->data['list'] = setListSeq($list);
		$this->data['year'] = $year;
		$this->data['month'] = $month;
		$this->data['day'] = $day;

		return $this->data;
	}

	// 방문 수 기록
	public function setCountService()
	{
		$ip = request()->ip();
		$cookie_ip = request()->cookie('mylogip');

		if (request()->headers->get('referer') && $cookie_ip == $ip) {
			Counter::whereDate('created_at', now()->toDateString())->increment('page');
		} elseif (is_null($cookie_ip)) {
			$this->setCounter();
			$this->setReferer();
		}

		cookie()->queue(cookie('mylogip', $ip, 0));
	}

	// 일별 방문 수 증가
	private function setCounter()
	{
		$counter = Counter::whereDate('created_at', now()->toDateString())->first();

		if (is_null($counter)) {
			$counter = new Counter();
			$counter->setByData();
			$counter->save();
		} else {
			$counter->increment('hit');
			$counter->increment('page');
		}
	}

	// 유입 경로 저장
	private function setReferer()
	{
		$referer = new Referer();
		$referer->setByData();
		$referer->save();
	}

	public function dataAction(Request $request)
	{
		switch ($request->case) {
			default:
				return notFoundRedirect();
		}
	}
}
