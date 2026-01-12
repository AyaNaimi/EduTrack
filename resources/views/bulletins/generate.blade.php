@extends('layouts.app')

@section('title', 'Générer des Bulletins - EduTrack')

@section('content')
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white">
                    <h4 class="mb-0">
                        <i class="bi bi-gear-fill text-primary me-2"></i>
                        Génération de Bulletins
                    </h4>
                </div>
                <div class="card-body">
                    <p class="text-muted mb-4">
                        Cette fonctionnalité permet de générer automatiquement les bulletins pour tous les élèves
                        d'une classe ou de toute l'école pour une période donnée.
                    </p>

                    <form action="{{ route('bulletins.generate') }}" method="POST">
                        @csrf

                        <!-- Academic Year -->
                        <div class="mb-4">
                            <label class="form-label">Année Scolaire <span class="text-danger">*</span></label>
                            <select name="annee_scolaire_id" class="form-select @error('annee_scolaire_id') is-invalid @enderror" required>
                                <option value="">Sélectionner une année...</option>
                                @foreach($annees as $annee)
                                    <option value="{{ $annee->id }}" {{ old('annee_scolaire_id') == $annee->id ? 'selected' : '' }}>
                                        {{ $annee->libelle }}
                                    </option>
                                @endforeach
                            </select>
                            @error('annee_scolaire_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Class (Optional) -->
                        <div class="mb-4">
                            <label class="form-label">Classe (optionnel)</label>
                            <select name="classe_id" class="form-select @error('classe_id') is-invalid @enderror">
                                <option value="">Toutes les classes</option>
                                @foreach($classes as $classe)
                                    @if($classe->eleves->count() > 0)
                                        <option value="{{ $classe->id }}" {{ old('classe_id') == $classe->id ? 'selected' : '' }}>
                                            {{ $classe->nom }} ({{ $classe->eleves->count() }} élèves)
                                        </option>
                                    @endif
                                @endforeach
                            </select>
                            @error('classe_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">Laissez vide pour générer les bulletins de toutes les classes</div>
                        </div>

                        <!-- Period -->
                        <div class="mb-4">
                            <label class="form-label">Période <span class="text-danger">*</span></label>
                            <div class="row g-2">
                                @foreach($periodes as $key => $label)
                                    <div class="col-6 col-md-4">
                                        <div class="form-check card p-3">
                                            <input class="form-check-input" type="radio" name="periode" id="periode_{{ $key }}" value="{{ $key }}" {{ old('periode') == $key ? 'checked' : '' }} required>
                                            <label class="form-check-label" for="periode_{{ $key }}">
                                                {{ $label }}
                                            </label>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            @error('periode')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Replace Existing -->
                        <div class="mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="replace_existing" id="replace_existing" value="1" {{ old('replace_existing') ? 'checked' : '' }}>
                                <label class="form-check-label" for="replace_existing">
                                    Remplacer les bulletins existants
                                </label>
                            </div>
                            <div class="form-text">Cochez cette case pour régénérer les bulletins qui existent déjà</div>
                        </div>

                        <!-- Info Box -->
                        <div class="alert alert-info d-flex align-items-center mb-4">
                            <i class="bi bi-info-circle-fill me-2 fs-5"></i>
                            <div>
                                La génération se fait en arrière-plan. Vous pourrez continuer à utiliser l'application
                                pendant le traitement. Vous recevrez une notification une fois terminée.
                            </div>
                        </div>

                        <!-- Submit -->
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('bulletins.index') }}" class="btn btn-outline-secondary">
                                <i class="bi bi-x-circle me-1"></i> Annuler
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-play-circle me-1"></i>
                                Lancer la Génération
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Progress Info -->
            <div class="card border-0 shadow-sm mt-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0">
                        <i class="bi bi-clock-history text-warning me-2"></i>
                        État de la Génération
                    </h5>
                </div>
                <div class="card-body">
                    <p class="mb-2">Vous pouvez vérifier l'état de la génération dans la file d'attente des travaux.</p>
                    <a href="#" class="btn btn-outline-primary btn-sm" onclick="alert('Fonctionnalité à venir: Affichage de la progression'); return false;">
                        <i class="bi bi-eye me-1"></i> Voir la progression
                    </a>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0">
                        <i class="bi bi-lightbulb text-success me-2"></i>
                        Conseils
                    </h5>
                </div>
                <div class="card-body">
                    <ul class="mb-0 ps-3">
                        <li class="mb-2">Générez les bulletins après avoir saisi toutes les notes de la période</li>
                        <li class="mb-2">Vérifiez les absences avant de générer</li>
                        <li class="mb-2">Vous pouvez générer classe par classe pour un meilleur suivi</li>
                        <li class="mb-2">Les bulletins générés peuvent être modifiés manuellement</li>
                    </ul>
                </div>
            </div>

            <div class="card border-0 shadow-sm mt-3">
                <div class="card-header bg-white">
                    <h5 class="mb-0">
                        <i class="bi bi-file-earmark-text text-info me-2"></i>
                        Bulletins Récents
                    </h5>
                </div>
                <div class="card-body p-0">
                    @php
                        $recentBulletins = \App\Models\Bulletin::with(['eleve.classe', 'anneeScolaire'])
                            ->orderBy('created_at', 'desc')
                            ->limit(5)
                            ->get();
                    @endphp
                    @if($recentBulletins->count() > 0)
                        <div class="list-group list-group-flush">
                            @foreach($recentBulletins as $bulletin)
                                <a href="{{ route('bulletins.show', $bulletin) }}" class="list-group-item list-group-item-action">
                                    <div class="d-flex w-100 justify-content-between">
                                        <h6 class="mb-1">{{ $bulletin->eleve->nomComplet }}</h6>
                                        <small class="text-muted">{{ $bulletin->created_at->diffForHumans() }}</small>
                                    </div>
                                    <small class="text-muted">{{ $bulletin->periode }} - {{ $bulletin->anneeScolaire->libelle }}</small>
                                </a>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-4 text-muted">
                            <i class="bi bi-inbox fs-1"></i>
                            <p class="mb-0 small">Aucun bulletin</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
