<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DemoRequest extends Model
{
    protected $fillable = [
        'full_name',
        'company',
        'phone',
        'email',
        'product',
        'notes',
        'ip_address',
    ];
}
