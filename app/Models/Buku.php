<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['judul', 'harga', 'deskripsi', 'gambar_cover', 'genre_id'])]
class Buku extends Model
{
    public function genre()
    {
        return $this->belongsTo(Genre::class);
    }
}
