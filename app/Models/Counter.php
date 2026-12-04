<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Counter extends Model
{
    use HasFactory;

    protected $primaryKey = 'sid';

    protected $guarded = [
        'sid',
    ];

    public function setByData()
    {
        $this->lang = 'ko';
        $this->week = Carbon::today()->dayOfWeek;
    }

    public static function getMonthlySummary($year)
    {
        return self::selectRaw("
                SUM(hit) AS hit,
                SUM(page) AS page,
                LPAD(MONTH(created_at), 2, '0') AS month
            ")
            ->whereYear('created_at', $year)
            ->groupByRaw('MONTH(created_at)')
            ->get()
            ->keyBy('month');
    }

    public static function getDailySummary($year, $month)
    {
        return self::selectRaw("
                SUM(hit) AS hit,
                SUM(page) AS page,
                LPAD(DAY(created_at), 2, '0') AS day
            ")
            ->whereYear('created_at', $year)
            ->whereMonth('created_at', $month)
            ->groupByRaw('DAY(created_at)')
            ->get()
            ->keyBy('day');
    }
}
