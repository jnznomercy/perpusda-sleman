<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
#[Fillable(['name'])]
class Genre extends Model
{
    public function bukus()
    {
        return $this->hasMany(Buku::class);
    }
}
