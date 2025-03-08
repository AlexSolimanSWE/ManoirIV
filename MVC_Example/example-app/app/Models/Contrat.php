<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Contrat extends Model
{
    //
    use HasFactory;
    public $timestamps = false;
    protected $table = 'contrat';

    protected $fillable = [
        'cpp_id',
        'imm_id',
        'app_id',
    ];

    public function coproprietaire()
    {
        return $this->belongsTo(Coproprietaire::class, 'cpp_id');
    }

    public function immeuble()
    {
        return $this->belongsTo(Immeuble::class, 'imm_id');
    }

    public function appartemen()
    {
        return $this->belongsTo(Appartement::class, 'app_id');
    }


}
