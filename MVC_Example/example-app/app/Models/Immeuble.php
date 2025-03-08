<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Immeuble extends Model
{
    use HasFactory;

    protected $table = 'immeubles';

    protected $primaryKey = 'id';

    public $incrementing = true;

    protected $fillable = [
        'etages',
        'adresse',
        'population',
        'nom',
        'garages',
    ];

    public $timestamps = false;


    //
}
