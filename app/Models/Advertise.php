<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Advertise extends Model
{
    protected $fillable = [
        'company_name',
        'banner',
        'redirect_url',
        'contact_no',
        'content',
        'status',
    ];
}

