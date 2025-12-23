<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CheckOut extends Model
{
    use SoftDeletes;
    protected $fillable = ['user_id', 'specification_id', 'promo_id', 'quantity', 'total_price'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function specification()
    {
        return $this->belongsTo(Specification::class);
    }

    public function promo()
    {
        return $this->belongsTo(Promo::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class, 'checkout_id');
    }
}
