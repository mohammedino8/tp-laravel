<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Car extends Model
{
    protected $fillable = ['marque', 'model', 'type', 'color', 'idETUDIANT'];

    public function etudiant()
    {
        return $this->belongsTo(Etudiant::class, 'idETUDIANT', 'idetudiant');
    }
}
