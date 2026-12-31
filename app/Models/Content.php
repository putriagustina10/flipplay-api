<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Content extends Model
{
    protected $fillable = ['user_id', 'title', 'description', 'thumbnail_path'];

    public function creator()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}