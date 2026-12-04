<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable([
    'user_id',
    'pet_id',
])]
class Adoption extends Model
{
    # Relationship: One Adoption belongs to User
    public function user() {
        return $this->belongsTo(User::class);
    }

    # Relationship: One Adoption belongs to Pet
    public function pet() {
        return $this->belongsTo(Pet::class);
    }
}
