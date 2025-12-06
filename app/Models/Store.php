<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Store extends Model
{
    use SoftDeletes;
    protected $fillable = ['name', 'location'];

        public function specification()
    {
        return $this->hasMany(Specification::class);
    }
}
