<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HasilSurvei extends Model
{
    protected $table = 'hasil_survei';
    protected $fillable = ['user_id', 'category_id', 'total_skor'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
