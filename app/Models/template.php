<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Template extends Model
{

    protected $fillable = [
        'nama_template',
        'link_canva',
        'doctype',
        'tanggal_upload',
        'gambar',
        'id_kategori',
        'id_admin',
        'link_canva'
    ];

    // 🔥 RELASI KE KATEGORI
    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'id_kategori');
    }

    // 🔥 RELASI KE ADMIN
    public function admin()
    {
        return $this->belongsTo(Admin::class, 'id_admin');
    }
}
