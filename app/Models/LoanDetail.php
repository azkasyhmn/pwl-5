<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LoanDetail extends Model
{
    public function loan(){
        return $this->belongsTo(Loan::class);
    }

    public function book(){
        return $this->belongsTo(Book::class);
    }

    public function returnBook(){
        return $this->hasOne(ReturnBook::class, 'loan_detail_id');
    }
}
