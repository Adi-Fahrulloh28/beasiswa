<?php

namespace App\Exports;
use App\Models\FuzzyMamdani;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use Maatwebsite\Excel\Concerns\WithDrawings;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;

class FuzzyExport implements FromView, WithDrawings, WithEvents
{
    protected $fuzzy;
    public function __construct() {
        $this->fuzzy = FuzzyMamdani::with('sosial_ekonomi.siswa')->orderBy('status', 'asc')->get();
    }
    public function view(): View
    {
        return view('operator.laporan.excel',[
            'fuzzy' => $this->fuzzy
        ]);
    }

    public function drawings():array {
        $drawings = [];
        $row = 3;

        foreach ($this->fuzzy as $i =>$data) {
            $basePath = storage_path('app/public/');

            if ($data->sosial_ekonomi->slip_gaji ?? false) {
                $drawing = new Drawing();
                $drawing->setPath($basePath . $data->sosial_ekonomi->slip_gaji);
                $drawing->setCoordinates('F'.($row + $i));
                $drawing->setHeight(80);
                $drawings[] = $drawing;
            }

            if ($data->sosial_ekonomi->fc_kk ?? false) {
                $drawing = new Drawing();
                $drawing->setPath($basePath . $data->sosial_ekonomi->fc_kk);
                $drawing->setCoordinates('H'.($row + $i));
                $drawing->setHeight(80);
                $drawings[] = $drawing;
            }
            
            if ($data->sosial_ekonomi->rumah ?? false) {
                $drawing = new Drawing();
                $drawing->setPath($basePath . $data->sosial_ekonomi->rumah);
                $drawing->setCoordinates('J'.($row + $i));
                $drawing->setHeight(80);
                $drawings[] = $drawing;
            }

            if ($data->sosial_ekonomi->pkh ?? false) {
                $drawing = new Drawing();
                $drawing->setPath($basePath . $data->sosial_ekonomi->pkh);
                $drawing->setCoordinates('L'.($row + $i));
                $drawing->setHeight(80);
                $drawings[] = $drawing;
            }

            if ($data->sosial_ekonomi->dtks ?? false) {
                $drawing = new Drawing();
                $drawing->setPath($basePath . $data->sosial_ekonomi->dtks);
                $drawing->setCoordinates('M'.($row + $i));
                $drawing->setHeight(80);
                $drawings[] = $drawing;
            }

            if ($data->sosial_ekonomi->sktm ?? false) {
                $drawing = new Drawing();
                $drawing->setPath($basePath . $data->sosial_ekonomi->sktm);
                $drawing->setCoordinates('N'.($row + $i));
                $drawing->setHeight(80);
                $drawings[] = $drawing;
            }
        }
        return $drawings;
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                // Set lebar kolom
                $sheet->getColumnDimension('F')->setWidth(20);
                $sheet->getColumnDimension('H')->setWidth(20);
                $sheet->getColumnDimension('J')->setWidth(20);
                $sheet->getColumnDimension('L')->setWidth(20);
                $sheet->getColumnDimension('M')->setWidth(20);
                $sheet->getColumnDimension('N')->setWidth(20);

                // Atur tinggi baris supaya muat gambar
                foreach (range(3, 3 + count($this->fuzzy)) as $row) {
                    $sheet->getRowDimension($row)->setRowHeight(70);
                }
            },
        ];
    }
}