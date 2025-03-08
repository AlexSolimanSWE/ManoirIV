<?php

namespace App\Models;

use Illuminate\Cache\HasCacheLock;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Coproprietaire extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'casier',
        'stationnement',
    ];

        //
}
