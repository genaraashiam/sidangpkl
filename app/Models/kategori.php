<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
protected $fillable = [
        'nama_kategori',
    ];
     public function templates()
    {
        return $this->hasMany(Template::class, 'id_kategori');
    }
}
