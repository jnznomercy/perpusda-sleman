<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
#[Fillable(['bio', 'country', 'birth_date', 'user_id'])]
class UserProfile extends Model
{
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
