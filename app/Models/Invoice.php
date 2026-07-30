<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Invoice extends Model
{
    use HasFactory;

    protected $fillable = ['number', 'customer_name', 'customer_email', 'amount', 'status', 'due_date', 'paid_at', 'notes'];

    protected $casts = [
        'amount'  => 'decimal:2',
        'due_date' => 'date',
        'paid_at' => 'datetime',
    ];
}
