<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $table = 'categories';
    public $timestamps = false;
    protected $fillable = ['nama_kategori', 'deskripsi', 'image_url'];

    public function pertanyaan()
    {
        return $this->hasMany(Pertanyaan::class);
    }
    public function hasilSurvei()
    {
        return $this->hasMany(HasilSurvei::class);
    }
    public function petunjukKarir()
    {
        return $this->hasMany(PetunjukKarir::class);
    }
}
