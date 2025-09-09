<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Law extends Model
{
    protected $table = 'ownership_laws';
    protected $fillable = ['title', 'path', 'file_data'];
    
    //
}
