<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PartnershipJob extends Model
{
    protected $table = 'partnership_jobs';
    protected $fillable = [
        'title',
        'company',
        'location',
        'category_id',
        'description',
        'contact_info',
        'logo',
        'is_active'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
