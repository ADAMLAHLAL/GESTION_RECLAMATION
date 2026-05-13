
@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="bi bi-pencil"></i> Modifier la réclamation</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('reclamations.update', $reclamation) }}">
                    @csrf @method('PUT')
                    <div class="mb-3">
                        <label class="form-label fw-bold">Titre <span class="text-danger">*</span></label>
                        <input type="text" name="titre"
                               value="{{ old('titre', $reclamation->titre) }}"
                               class="form-control @error('titre') is-invalid @enderror">
                        @error('titre')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Catégorie <span class="text-danger">*</span></label>
                        <select name="idCategorie" class="form-select @error('idCategorie') is-invalid @enderror">
                            <option value="">-- Sélectionner --</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->idCategorie }}"
                                    {{ old('idCategorie', $reclamation->idCategorie) == $cat->idCategorie ? 'selected' : '' }}>
                                    {{ $cat->nomCategorie }}
                                </option>
                            @endforeach
                        </select>
                        @error('idCategorie')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i> Mettre à jour
                        </button>
                        <a href="{{ route('reclamations.show', $reclamation) }}" class="btn btn-outline-secondary">
                            Annuler
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection