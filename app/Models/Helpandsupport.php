<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Helpandsupport extends Model
{
    protected $fillable = [
        'phone',
        'account_id',
        'message'
    ];
}
