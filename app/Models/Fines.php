<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fines extends Model
{
    protected $fillable = [
        'orders_id',
        'amount',
        'paid_at'
    ];

    public function orders() {
        return $this->hasMany(Orders::class, 'orders_id');
    }
}
