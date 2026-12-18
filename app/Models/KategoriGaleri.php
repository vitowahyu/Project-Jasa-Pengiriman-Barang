<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KategoriGaleri extends Model
{
    protected $table = 'kategori_galeri';

    protected $fillable = ['nama', 'slug', 'urutan'];

    public function galeri()
    {
        return $this->hasMany(Galeri::class, 'kategori_id');
    }

    public function testimoni()
    {
        return $this->hasMany(Testimonial::class, 'kategori_id');
    }
}
