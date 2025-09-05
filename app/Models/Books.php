<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Books extends Model
{
    protected $fillable = [
        'user_id',
        'category_id',
        'publisher',
        'title',
        'description',
        'author',
        'publish_date'
    ];

    public function users(){ 
        return $this->belongsTo(User::class,'user_id');
    }

    public function categories() {
        return $this->belongsTo(Categories::class,'category_id');
    }
}
