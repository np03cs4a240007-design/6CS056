<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    public function user()
{
    return $this->belongsTo(User::class);
}
    protected $fillable = [
        'title',
        'code',
        'description',
        'duration_weeks'
    ];
}
