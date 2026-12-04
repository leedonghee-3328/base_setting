<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class ConferenceEntryExcel implements FromCollection, WithHeadings, ShouldAutoSize, WithEvents, WithMapping
{
    private $config;
    private $collection;
    private $total;
    private $kind;
    private $row = 0;

    public function __construct($data)
    {
        $this->config = $data['config'];
        $this->collection = $data['collection'];
        $this->total = $data['total'];
        $this->kind = $data['kind'];
    }

    public function collection()
    {
        return $this->collection;
    }

    public function headings(): array
    {
        if ($this->kind == ($this->config['kind']['abs'] ?? '')) {
            return [
                'No',
                '접수번호',
                '접수 상태',
                '초록제목',
                '접수자',
                '발표자',
                '발표자 소속',
                '초록접수일',
                '메모',
            ];
        }

        return [
            'No',
            '접수번호',
            '회원구분',
            '등록구분',
            '회원인증',
            '아이디',
            '이름',
            '면허번호',
            '소속',
            '휴대폰번호',
            '총금액',
            '결제수단',
            '결제상태',
            '입금자명',
            '송금 예정일',
            '결제완료일',
            '등록일',
            '메모',
        ];
    }

    public function map($data): array
    {
        $no = $this->total - ($this->row++);

        if ($this->kind == ($this->config['kind']['abs'] ?? '')) {
            $status = $data->submit_status ?? ($this->config['code']['draft'] ?? '');

            return [
                $no,
                $data->receipt_no,
                $this->config['submit_status'][$status] ?? '',
                $data->subject,
                $data->presenter_name,
                $data->pickedPresenterName(),
                $data->pickedPresenterOrg(),
                optional($data->created_at)->format('Y-m-d H:i:s'),
                $data->memo,
            ];
        }

        $draft = ($data->submit_status ?? '') == ($this->config['code']['draft'] ?? '');

        return [
            $no,
            $draft ? '작성중' : $data->receipt_no,
            $this->config['member_type'][$data->member_type] ?? '',
            $this->config['category'][$data->category] ?? '',
            $data->certified_yn == 'Y' ? '인증' : '',
            $data->certified_yn == 'Y' ? $data->uid : '',
            $data->name_kr,
            $data->license_number,
            $data->company,
            $data->phone,
            number_format((int) $data->amount),
            $draft ? '' : ($this->config['payment_method'][$data->payment_method] ?? ''),
            $draft ? '' : ($this->config['payment_status'][$data->payment_status] ?? ''),
            $data->depositor,
            optional($data->deposit_due)->format('Y-m-d'),
            optional($data->paid_at)->format('Y-m-d H:i:s'),
            optional($data->created_at)->format('Y-m-d H:i:s'),
            $data->memo,
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $event->sheet->getStyle('A:ZZ')->getAlignment()->setWrapText(true);
                $event->sheet->getStyle('A:ZZ')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
                $event->sheet->getStyle('A:ZZ')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $event->sheet->getDelegate()->getStyle('A1:ZZ1')->getFont()->setBold(true)->setSize(10);
            },
        ];
    }
}
