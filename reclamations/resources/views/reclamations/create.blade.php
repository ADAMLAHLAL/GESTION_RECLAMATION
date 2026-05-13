
@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="bi bi-plus-circle"></i> Déposer une réclamation</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('reclamations.store') }}" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-bold">Titre <span class="text-danger">*</span></label>
                        <input type="text" name="titre" value="{{ old('titre') }}"
                               class="form-control @error('titre') is-invalid @enderror"
                               placeholder="Décrivez brièvement votre réclamation">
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
                                    {{ old('idCategorie') == $cat->idCategorie ? 'selected' : '' }}>
                                    {{ $cat->nomCategorie }}
                                </option>
                            @endforeach
                        </select>
                        @error('idCategorie')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Pièces jointes</label>
                        <input type="file" name="fichiers[]" multiple
                               class="form-control @error('fichiers.*') is-invalid @enderror"
                               accept=".pdf,.jpg,.jpeg,.png,.docx">
                        <div class="form-text">Formats acceptés : PDF, JPEG, PNG, DOCX — 5 Mo max par fichier</div>
                        @error('fichiers.*')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-send"></i> Soumettre
                        </button>
                        <a href="{{ route('reclamations.index') }}" class="btn btn-outline-secondary">
                            Annuler
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection