<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Role extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['name', 'description'];

    public function users()
    {
        return $this->hasMany(User::class);
    }

    // Role constants
    const SUPER_ADMIN = 'super_admin';
    const ADMIN = 'admin';
    const SUPER_USER = 'super_user';
    const CARE_STAFF = 'care';
    const PHYSIOTHERAPIST = 'physiotherapist';
    const CASHIER = 'cashier';
    const ACCOUNT = 'account';
}
