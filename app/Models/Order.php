<?php

namespace App\Models;

use App\Enums\OrderStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['name', 'email', 'status', 'notes', 'total'];

    protected $casts = [
        'status' => OrderStatus::class,
        'total'  => 'decimal:2',
    ];
}
