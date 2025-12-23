<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Payment extends Model
{
    use SoftDeletes;
    protected $fillable = ['checkout_id', 'paid_date', 'method', 'status'];

    public function checkOut()
    {
        return $this->belongsTo(CheckOut::class, 'checkout_id');
    }
}
