<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;

class MailAddressFailExcel implements FromArray, WithHeadings, ShouldAutoSize
{
    private $rows;

    public function __construct(array $rows)
    {
        $this->rows = $rows;
    }

    public function headings(): array
    {
        return ['이름', '이메일', '휴대폰번호', '등록실패이유'];
    }

    public function array(): array
    {
        return $this->rows;
    }
}
