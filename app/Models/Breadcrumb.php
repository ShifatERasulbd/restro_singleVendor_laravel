<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Breadcrumb extends Model
{
    protected $fillable = [
        'page_name',
        'image',
        'status',
    ];
}
