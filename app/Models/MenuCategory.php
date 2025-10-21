<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MenuCategory extends Model
{
    protected $fillable = ['name', 'slug', 'image', 'status'];

    public function foods()
    {
        return $this->hasMany(Food::class, 'category', 'id');
    }
}
