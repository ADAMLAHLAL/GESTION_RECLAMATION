<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class PieceJointe extends Model
{
    protected $primaryKey = 'idPiece';
    protected $table = 'pieces_jointes'; // ← ajouter cette ligne
    protected $fillable = ['nomFichier', 'typeFichier', 'cheminFichier', 'idReclamation'];

    public function reclamation()
    {
        return $this->belongsTo(Reclamation::class, 'idReclamation', 'idReclamation');
    }

    public function supprimerFichier(): void
    {
        Storage::disk('public')->delete($this->cheminFichier);
        $this->delete();
    }
}