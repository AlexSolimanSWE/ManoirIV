<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appartement extends Model
{
    
    use HasFactory;

    protected $fillable = [
        'name',
        'etage',
        'nb_pieces',
        'balcon',
        'immeuble_id',
    ];

    public function immeuble()
    {
        return $this->belongsTo(Immeuble::class, 'immeuble_id');
    }
    protected $casts = [
        'balcon' => 'boolean',
    ];



}
