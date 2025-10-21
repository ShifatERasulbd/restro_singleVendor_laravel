<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'header_logo',
        'footer_logo',
        'preloader_logo',
        'theme_color',
        'button_color',
        'text_color',
        'currency',
        'email',
        'phone',
        'facebook',
        'twitter',
        'instagram',
        'linkedin',
        'address',
        'backend_logo',
        'admin_email',
        'admin_phone',
        'delivery_fee',
        'tax_rate'
    ];

    protected $casts = [
        'delivery_fee' => 'decimal:2',
        'tax_rate' => 'decimal:2',
    ];
}
