<?php

namespace App\Exports;

use App\Models\Report;
use Maatwebsite\Excel\Concerns\FromCollection;

class ReportExport implements FromCollection
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Report::with('user')->get();
    }

    public function headings(): array {
        return[
            '#',
            'Email Pelapor',
            'Dilaporkan Pada Tanggal',
            'Deskripsi Penjelasan',
            'URL Gambar',
            'Lokasi',
            'Jumlah Voting',    
            'Status Pengaduan',
            'Progress Tanggapan',
            'Staff terikat',
        ];
    }

    // map 
    public function map($report): array {
        return [
            $report->id,
            $report->user->email,
            $report->date,
            $report->description,
            $report->image,
            $report->village,
            $report->subdistrict,
            $report->regency,
            $report->province,
            $report->voting,
            $report->response_status,

        ];
    }
}
