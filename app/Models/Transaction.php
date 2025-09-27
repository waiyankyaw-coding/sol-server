<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'note',
        'sender_id',
        'sender_name',
        'transaction_code',
        'amount',
        'receiver_id'
    ];
}
