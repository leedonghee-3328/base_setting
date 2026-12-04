<?php

namespace App\Services\Admin\Stat;

use App\Services\AppServices;
use Illuminate\Http\Request;
use App\Models\Referer;
use App\Models\Counter;
use Carbon\Carbon;

/**
 * Class StatServices
 * @package App\Services
 */
class StatServices extends AppServices
{
    public function indexService(Request $request)
    {
        $period = $this->getIndexPeriod($request);

        $this->data['year'] = $period['year'];
        $this->data['month'] = $period['month'];
        $this->data['day'] = $period['day'];
        $this->data['years'] = $this->buildYearOptions();
        $this->data['monthRows'] = $this->buildMonthRows($period['year']);
        $this->data['dayRows'] = $this->buildDayRows($period['year'], $period['month']);
        $this->data['hourRows'] = $this->buildHourRows($period['year'], $period['month'], $period['day']);

        return $this->data;
    }

    public function refererService(Request $request)
    {
        $year = $request->year ?? now()->format('Y');
        $month = $request->month ?? now()->format('m');
        $day = $request->day ?? '';
        $query = $this->refererQuery($year, $month, $day);

        $this->applyRefererFilter($query, $request);
        $this->applyRefererSort($query, $request);

        $this->data['list'] = setListSeq($query->paginate($this->getRecnum($request)));
        $this->data['year'] = $year;
        $this->data['month'] = $month;
        $this->data['day'] = $day;
        $this->data['years'] = $this->buildYearOptions();
        $this->data['dayOptions'] = $this->buildDayOptions($year, $month);
        $this->data['sort'] = $request->sort ?? '';
        $this->data['orderby'] = $request->orderby ?? '';
        $this->data['recnum'] = $request->recnum ?? '';
        $this->data['search'] = $request->search ?? '';
        $this->data['keyword'] = $request->keyword ?? '';

        return $this->data;
    }

    public function setCountService()
    {
        $ip = request()->ip();
        $cookie_ip = request()->cookie('mylogip');

        if (request()->server('HTTP_REFERER') && $cookie_ip == $ip) {
//            Counter::whereDate('created_at', now()->toDateString())->increment('page');
        } else {
            if (is_null($cookie_ip)) {
//                $this->setCounter();
//                $this->setReferer();
            }
        }

        setcookie('mylogip', $ip, 0, '/');
    }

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

    private function getIndexPeriod(Request $request)
    {
        $year = $request->year ?? now()->year;
        $month = $request->month ?? now()->format('m');
        $isCurrent = now()->format('Ym') == ($year . $month);

        return [
            'year' => $year,
            'month' => $month,
            'day' => $request->day ?? ($isCurrent ? now()->format('d') : '01'),
        ];
    }

    private function refererQuery($year, $month, $day)
    {
        $query = Referer::whereYear('created_at', $year)->whereMonth('created_at', $month);

        if (!empty($day)) {
            $query->whereDay('created_at', $day);
        }

        return $query;
    }

    private function applyRefererFilter($query, Request $request)
    {
        $columns = array_keys(getConfig('stat.search'));

        if (!$request->search || !$request->keyword) {
            return;
        }

        if (!in_array($request->search, $columns, true)) {
            return;
        }

        $query->where($request->search, 'LIKE', '%' . $request->keyword . '%');
    }

    private function applyRefererSort($query, Request $request)
    {
        $columns = array_keys(getConfig('stat.sort'));
        $orders = array_keys(getConfig('stat.orderby'));

        if (!$request->sort || !in_array($request->sort, $columns, true)) {
            return;
        }

        $order = in_array($request->orderby, $orders, true) ? $request->orderby : 'DESC';
        $query->orderBy($request->sort, $order);
    }

    private function getRecnum(Request $request)
    {
        $allowed = array_map('strval', array_keys(getConfig('stat.recnum')));

        if (in_array((string) $request->recnum, $allowed, true)) {
            return $request->recnum;
        }

        return 10;
    }

    private function buildYearOptions()
    {
        $years = [];
        $start = (int) getConfig('stat.start_year');
        $end = (int) now()->format('Y');

        for ($year = $start; $year <= $end; $year++) {
            $years[] = $year;
        }

        return $years;
    }

    private function buildMonthRows($year)
    {
        $rows = [];
        $hitAcc = 0;
        $pageAcc = 0;
        $summary = Counter::getMonthlySummary($year);

        foreach (getConfig('stat.month') as $key => $label) {
            $hit = data_get($summary, $key . '.hit') ?? 0;
            $page = data_get($summary, $key . '.page') ?? 0;
            $hitAcc += $hit;
            $pageAcc += $page;
            $rows[] = [
                'label' => substr($label, 0, 3),
                'hit' => $this->formatCount($hit),
                'hitTotal' => $this->formatCount($hit, $hitAcc),
                'page' => $this->formatCount($page),
                'pageTotal' => $this->formatCount($page, $pageAcc),
            ];
        }

        return $rows;
    }

    private function buildDayRows($year, $month)
    {
        $rows = [];
        $hitAcc = 0;
        $pageAcc = 0;
        $summary = Counter::getDailySummary($year, $month);
        $days = Carbon::createFromDate($year, $month)->daysInMonth;

        for ($day = 1; $day <= $days; $day++) {
            $key = addZero($day, 2);
            $hit = data_get($summary, $key . '.hit') ?? 0;
            $page = data_get($summary, $key . '.page') ?? 0;
            $hitAcc += $hit;
            $pageAcc += $page;
            $rows[] = [
                'day' => $key,
                'yoil' => getYoil($year . '-' . $month . '-' . $key),
                'hit' => $this->formatCount($hit),
                'hitTotal' => $this->formatCount($hit, $hitAcc),
                'page' => $this->formatCount($page),
                'pageTotal' => $this->formatCount($page, $pageAcc),
            ];
        }

        return $rows;
    }

    private function buildDayOptions($year, $month)
    {
        $options = [];
        $days = Carbon::createFromDate($year, $month)->daysInMonth;

        for ($day = 1; $day <= $days; $day++) {
            $value = addZero($day, 2);
            $options[] = [
                'value' => $value,
                'yoil' => getYoil($year . '-' . $month . '-' . $value),
            ];
        }

        return $options;
    }

    private function buildHourRows($year, $month, $day)
    {
        $graph = Referer::getHourlySummary($year, $month, $day);
        $sum = 0;
        $max = 0;

        foreach ($graph as $row) {
            $count = $row->cnt ?? 0;
            $sum += $count;

            if ($max < $count) {
                $max = $count;
            }
        }

        return $this->mapHourRows($graph, $sum, $max);
    }

    private function mapHourRows($graph, $sum, $max)
    {
        $rows = [];

        for ($hour = 0; $hour < 24; $hour++) {
            $key = addZero($hour, 2);
            $count = data_get($graph, $key . '.cnt') ?? 0;
            $rows[] = [
                'hour' => $key,
                'period' => $this->getHourPeriod($hour),
                'count' => $this->formatCount($count),
                'percent' => $this->formatHourPercent($count, $sum),
                'width' => $this->getGraphWidth($count, $max, 100),
            ];
        }

        return $rows;
    }

    private function getHourPeriod($hour)
    {
        if ($hour == 0) {
            return 'AM';
        }

        if ($hour == 12) {
            return 'PM';
        }

        return '';
    }

    private function formatCount($source, $number = null)
    {
        if (empty($source)) {
            return '';
        }

        return number_format($number ?? $source);
    }

    private function formatHourPercent($count, $sum)
    {
        if (empty($count) || !$sum) {
            return '';
        }

        return round($count / $sum * 100);
    }

    private function getGraphWidth($count, $max, $width)
    {
        if (!$count || !$max) {
            return 0;
        }

        if ($count == $max) {
            return $width;
        }

        return (int) ($count / $max * $width);
    }
}
