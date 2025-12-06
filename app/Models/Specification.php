<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Specification extends Model
{
    use SoftDeletes;
    protected $fillable = ['store_id', 'product_id', 'price', 'color', 'capacity'];

        protected function casts()
    {
        return [
            'color' => 'array',
            'capacity' => 'array'
        ];
    }

    public function store()
    {
        return $this->belongsTo(Store::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
