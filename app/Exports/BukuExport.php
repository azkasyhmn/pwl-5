<?php

namespace App\Exports;

use App\Models\Book;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;

class BukuExport implements FromCollection, WithHeadings, ShouldAutoSize
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Book::select('title', 'author', 'year', 'publisher', 'city', 
        'cover')->get();
    }

    public function headings(): array
    {
        return [
            'Judul',
            'Penulis',
            'Tahun Terbit',
            'Penerbit',
            'Kota',
            'Sampul',
        ];
    }
}
