<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Admin extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'niveau_acces', 'est_super_admin',
        'departement', 'permissions_speciales'
    ];

    protected $casts = ['est_super_admin' => 'boolean'];

    public function user() { return $this->belongsTo(User::class); }
}