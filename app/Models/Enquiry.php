<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Enquiry extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'service',
        'details',
        'lang',
        'status',
        'ip_address',
        'user_agent',
        'notes',
    ];
}
