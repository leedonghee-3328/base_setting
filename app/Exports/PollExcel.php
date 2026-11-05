<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class PollExcel implements FromCollection, WithHeadings, ShouldAutoSize, WithEvents, WithMapping
{
    private $collection;

    public function __construct($data)
    {
        $this->collection = $data['collection'];
    }

    public function collection()
    {
        return $this->collection;
    }

    public function headings(): array
    {
        $groupRow = [];
        $labelRow = [];

        foreach (getConfig('poll')['groups'] as $group) {
            $labels = array_values($group['columns']);
            $groupRow[] = $group['title'];
            $labelRow[] = $labels[0];

            for ($i = 1; $i < count($labels); $i++) {
                $groupRow[] = '';
                $labelRow[] = $labels[$i];
            }
        }

        return [$groupRow, $labelRow];
    }

    public function map($data): array
    {
        $row = [];

        foreach (getConfig('poll')['groups'] as $group) {
            foreach (array_keys($group['columns']) as $column) {
                $row[] = $data->{$column};
            }
        }

        return $row;
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $start = 1;

                foreach (getConfig('poll')['groups'] as $group) {
                    $count = count($group['columns']);
                    $end = $start + $count - 1;
                    $from = Coordinate::stringFromColumnIndex($start) . '1';
                    $to = Coordinate::stringFromColumnIndex($end) . '1';
                    $event->sheet->mergeCells($from . ':' . $to);
                    $start = $end + 1;
                }

                $event->sheet->getStyle('A:AM')->getAlignment()->setWrapText(true);
                $event->sheet->getStyle('A:AM')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
                $event->sheet->getStyle('A:AM')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $event->sheet->getDelegate()->getStyle('A1:AM2')->getFont()->setBold(true)->setSize(10);
            },
        ];
    }
}
