<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categorie extends Model
{
    protected $primaryKey = 'idCategorie';
    protected $fillable = ['nomCategorie', 'description'];

    public function reclamations()
    {
        return $this->hasMany(Reclamation::class, 'idCategorie', 'idCategorie');
    }
}