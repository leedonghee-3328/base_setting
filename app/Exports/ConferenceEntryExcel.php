<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ConferenceEntryExcel implements FromCollection, WithHeadings, ShouldAutoSize, WithMapping
{
    private $collection;
    private $config;
    private $row = 0;
    private $total;

    public function __construct($data)
    {
        $this->collection = $data['collection'];
        $this->config = $data['config'];
        $this->total = $data['total'];
    }

    public function collection()
    {
        return $this->collection;
    }

    public function headings(): array
    {
        return [
            'No',
            '접수번호',
            '회원구분',
            '등록구분',
            '아이디',
            '이름',
            '면허번호',
            '소속',
            '휴대폰번호',
            '총금액',
            '결제수단',
            '결제상태',
            '입금자명',
            '송금예정일',
            '결제완료일',
            '등록일',
            '메모',
        ];
    }

    public function map($data): array
    {
        $config = $this->config;

        return [
            $this->total - ($this->row++),
            $data->receipt_no,
            $config['member_type'][$data->member_type] ?? '',
            $config['category'][$data->category] ?? '',
            $data->uid,
            $data->name_kr,
            $data->license_number,
            $data->company,
            $data->phone,
            number_format($data->amount ?? 0),
            $config['payment_method'][$data->payment_method] ?? '',
            $config['payment_status'][$data->payment_status] ?? '',
            $data->depositor,
            optional($data->deposit_due)->format('Y-m-d'),
            optional($data->paid_at)->format('Y-m-d H:i:s'),
            optional($data->created_at)->format('Y-m-d H:i:s'),
            $data->memo,
        ];
    }
}
