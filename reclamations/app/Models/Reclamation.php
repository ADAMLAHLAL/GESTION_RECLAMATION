<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reclamation extends Model
{
    protected $primaryKey = 'idReclamation';
    protected $fillable = ['titre', 'statut', 'user_id', 'idCategorie'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function categorie()
    {
        return $this->belongsTo(Categorie::class, 'idCategorie', 'idCategorie');
    }

    public function piecesJointes()
    {
        return $this->hasMany(PieceJointe::class, 'idReclamation', 'idReclamation');
    }

    public function traitements()
    {
        return $this->hasMany(Traitement::class, 'idReclamation', 'idReclamation');
    }

    public function modifierStatut(string $statut): void
    {
        $this->update(['statut' => $statut]);
    }
}