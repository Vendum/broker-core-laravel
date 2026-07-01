<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Wallet extends Model
{
    use HasFactory;

    protected $fillable= [
        'user_id',
        'currency',
        'balance',
    ];

    protected $casts = [
        'balance' => 'integer',
    ];
}


// Нюанс котоырй я заметил, в гексагол. архитектуре слой Domain не должен знать про App\Models\Wallet, потому что App\Models зависит от фреймворка Eloquent. Но для моего уроня Eloq. буду использовать как транспорт данных, но всю бизнес логику оставлю в объекте Money.
