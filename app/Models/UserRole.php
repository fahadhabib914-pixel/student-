<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserRole extends Model
{
    protected $table = 'user_roles';
    protected $fillable = ['user_id', 'name', 'slug', 'is_active'];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}