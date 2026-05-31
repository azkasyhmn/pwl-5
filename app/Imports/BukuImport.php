<?php

namespace App\Imports;

use App\Models\Book;
use Maatwebsite\Excel\Concerns\ToModel;

class BukuImport implements ToModel
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return new Book([
            'title' => $row[0],
            'author' => $row[1],
            'year' => $row[2],
            'publisher' => $row[3],
            'city' => $row[4],
            'cover' => $row[5],
        ]);
    }
}
