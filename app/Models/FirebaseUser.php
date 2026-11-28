<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FirebaseUser extends Model
{
    protected $table = 'firebase_users';

    protected $fillable = [
        'firebase_uid',
        'name',
        'email',
    ];
}