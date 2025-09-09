<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model; 

class Place extends Model
{
    protected $table = 'places_of_interest';
    protected $fillable = ['name', 'description', 'path', 'address'];
    
    public $timestamps = false;
}