<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use SoftDeletes;
    protected $fillable = ['name', 'category', 'description', 'image', 'actived'];

    public function specification()
    {
        return $this->hasMany(Specification::class);
    }
}
