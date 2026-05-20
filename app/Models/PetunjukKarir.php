<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PetunjukKarir extends Model
{
	protected $table = 'petunjuk_karir';
	public $timestamps = false;
	protected $fillable = ['category_id', 'nama_karir'];

	public function category()
	{
		return $this->belongsTo(Category::class);
	}
}
