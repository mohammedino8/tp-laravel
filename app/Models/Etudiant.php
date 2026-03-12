<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Etudiant extends Model
{
    protected $primaryKey = 'idetudiant';

    protected $fillable = ['nom', 'prenom', 'cin'];

    public function cars()
    {
        return $this->hasMany(Car::class, 'idETUDIANT', 'idetudiant');
    }
}
