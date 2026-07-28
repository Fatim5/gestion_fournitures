@extends('Base')

@section('titre', 'Modifier la demande')

@section('contenu')
<div class="card shadow-3 p-4">
    <h4 class="mb-4">Modification de la demande #{{ $fourniture->id }}</h4>

    <form action="{{ route('modifierFourniture.update', $fourniture->id) }}" method="POST">
        @csrf

        <div class="mb-4">
            <label class="form-label">Libellé de l'article</label>
            <input type="text" name="libelle_article"
                    value="{{ old('libelle_article', $fourniture->libelle_article) }}"
                    class="form-control @error('libelle_article') is-invalid @enderror" />
            @error('libelle_article')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-4">
            <label class="form-label">Quantité demandée</label>
            <input type="number" name="quantite"
                    value="{{ old('quantite', $fourniture->quantite) }}"
                    class="form-control @error('quantite') is-invalid @enderror" />
            @error('quantite')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-4">
            <label class="form-label">Département demandeur</label>
            <select name="departement" class="form-select @error('departement') is-invalid @enderror">
                @foreach (['Comptabilité', 'RH', 'Technique'] as $dep)
                    <option value="{{ $dep }}"
                        {{ old('departement', $fourniture->departement) == $dep ? 'selected' : '' }}>
                        {{ $dep }}
                    </option>
                @endforeach
            </select>
            @error('departement')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-4">
            <label class="form-label">Niveau d'urgence</label>
            <select name="urgence" class="form-select @error('urgence') is-invalid @enderror">
                @foreach (['Normal', 'Urgent'] as $niveau)
                    <option value="{{ $niveau }}"
                        {{ old('urgence', $fourniture->urgence) == $niveau ? 'selected' : '' }}>
                        {{ $niveau }}
                    </option>
                @endforeach
            </select>
            @error('urgence')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-warning">Mettre à jour</button>
        <a href="{{ route('afficherFournitures') }}" class="btn btn-outline-secondary">Annuler</a>
    </form>
</div>
@endsection
