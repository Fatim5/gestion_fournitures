@extends('Base')

@section('titre', 'Liste des demandes')

@section('contenu')
<div class="card shadow-3 p-4">
    <h4 class="mb-4">Liste des demandes de fournitures</h4>

    <div class="table-responsive">
        <!-- table-sm sur mobile (via style pour garder le hover propre) -->
        <table class="table table-striped table-hover align-middle table-sm table-md-normal">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Libellé</th>
                    <th>Qantité</th>
                    <th class="d-none d-md-table-cell">Département</th>
                    <th>Urgence</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($fournitures as $fourniture)
                    <tr>
                        <td>{{ $fourniture->id }}</td>
                        <td class="fw-bold text-wrap" style="max-width: 120px;">{{ $fourniture->libelle_article }}</td>
                        <td>{{ $fourniture->quantite }}</td>
                        <td class="d-none d-md-table-cell">{{ $fourniture->departement }}</td>
                        <td>
                            <span class="badge {{ $fourniture->urgence == 'Urgent' ? 'bg-danger' : 'bg-secondary' }}">
                                {{ $fourniture->urgence }}
                            </span>
                        </td>
                        <td class="text-end">
                            <!-- d-flex horizontal sur mobile aussi pour gagner de la hauteur -->
                            <div class="d-flex gap-1 justify-content-end">
                                <a href="{{ route('modifierFourniture', $fourniture->id) }}" class="btn btn-sm btn-warning px-2 py-1" title="Modifier">
                                    <i class="fas fa-pen"></i><span class="d-none d-md-inline ms-1">Modifier</span>
                                </a>
                                <button type="button" class="btn btn-sm btn-danger px-2 py-1"
                                        data-mdb-toggle="modal"
                                        data-mdb-target="#confirmSuppression{{ $fourniture->id }}" title="Supprimer">
                                    <i class="fas fa-trash"></i><span class="d-none d-md-inline ms-1">Supprimer</span>
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Aucune demande enregistrée.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Toutes les modales, en dehors du tableau --}}
@foreach ($fournitures as $fourniture)
    <div class="modal fade" id="confirmSuppression{{ $fourniture->id }}" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Confirmer la suppression</h5>
                    <button type="button" class="btn-close" data-mdb-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    Voulez-vous vraiment supprimer la demande
                    <strong>{{ $fourniture->libelle_article }}</strong> ?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-mdb-dismiss="modal">Annuler</button>
                    <form action="{{ route('supprimerFourniture', $fourniture->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Supprimer</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endforeach
@endsection
