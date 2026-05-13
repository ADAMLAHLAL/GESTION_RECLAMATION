<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Traitement extends Model
{
    protected $primaryKey = 'idTraitement';
    protected $fillable = ['actionEffectuee', 'commentaire', 'idReclamation', 'user_id'];

    public function reclamation()
    {
        return $this->belongsTo(Reclamation::class, 'idReclamation', 'idReclamation');
    }

    public function agent()
    {
        return $this->belongsTo(User::class);
    }
}