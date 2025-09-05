<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Orders extends Model
{
    protected $fillable = [
        'user_id',
        'book_id',
        'order_date',
        'status',
        'return_date'
    ];

    public function users()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function books() {
        return $this->belongsTo(Books::class, 'book_id');
    }

}
