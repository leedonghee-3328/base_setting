<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class OutMemberExcel implements FromCollection, WithHeadings, ShouldAutoSize, WithMapping
{
    private $collection;
    private $total;
    private $row = 0;

    public function __construct($data)
    {
        $this->collection = $data['collection'];
        $this->total = $data['total'];
    }

    public function collection()
    {
        return $this->collection;
    }

    public function headings(): array
    {
        return ['No', '아이디', '성명(국문)', '성명(영문)', '자격구분', '소속', '탈퇴 신청일', '탈퇴 완료일'];
    }

    public function map($data): array
    {
        return [
            $this->total - ($this->row++),
            $data->uid,
            $data->name_kr ?? '',
            $data->name_eng ?? '',
            $data->qualificationLabel(),
            $data->company_name ?? '',
            empty($data->requested_at) ? '' : $data->requested_at->format('Y-m-d'),
            empty($data->completed_at) ? '' : $data->completed_at->format('Y-m-d'),
        ];
    }
}
