<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = ['wallet_id', 'type', 'amount', 'currency', 'idempotency_key', 'exchange_details'];
    protected $casts = ['exchange_details' => 'array'];
}
