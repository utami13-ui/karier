<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pertanyaan extends Model
{
	protected $table = 'pertanyaan';
	public $timestamps = false;
	protected $fillable = ['category_id', 'teks_pertanyaan'];

	public function category()
	{
		return $this->belongsTo(Category::class);
	}
}
