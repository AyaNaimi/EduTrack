@extends('layouts.dashboard')

@section('page-title', 'Saisie des Notes en Masse')
@section('page-description', 'Saisir les notes pour une évaluation')

@section('content')
<div class="space-y-6">
    <!-- Sélection de l'évaluation -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-xl font-bold text-gray-800 mb-4">
            <i class="fas fa-filter text-blue-600 mr-2"></i>
            Sélectionner l'évaluation
        </h2>
        
        <form method="GET" action="{{ route('notes.create.bulk') }}" class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-4 mb-6">
            <div>
                <label for="matiere_id" class="block text-sm font-medium text-gray-700 mb-2">Matière</label>
                <select name="matiere_id" id="matiere_id" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                    <option value="">Sélectionner une matière</option>
                    @foreach($matieres as $matiere)
                        <option value="{{ $matiere->id }}" {{ request('matiere_id') == $matiere->id ? 'selected' : '' }}>
                            {{ $matiere->libelle }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="classe_id" class="block text-sm font-medium text-gray-700 mb-2">Classe</label>
                <select name="classe_id" id="classe_id" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                    <option value="">Sélectionner une classe</option>
                    @foreach($classes as $classe)
                        <option value="{{ $classe->id }}" {{ request('classe_id') == $classe->id ? 'selected' : '' }}>
                            {{ $classe->libelle }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="annee_scolaire_id" class="block text-sm font-medium text-gray-700 mb-2">Année scolaire</label>
                <select name="annee_scolaire_id" id="annee_scolaire_id" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                    <option value="">Sélectionner une année</option>
                    @foreach($annees as $annee)
                        <option value="{{ $annee->id }}" {{ request('annee_scolaire_id') == $annee->id ? 'selected' : '' }}>
                            {{ $annee->libelle }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-end">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg transition duration-200 font-medium">
                    <i class="fas fa-search mr-2"></i>Charger les élèves
                </button>
            </div>
        </form>
        
        <!-- Quick Stats -->
        @if(request()->has(['matiere_id', 'classe_id', 'annee_scolaire_id']))
        <div class="bg-gray-50 rounded-lg p-4 mt-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-3">
                <i class="fas fa-chart-bar text-green-600 mr-2"></i>
                Statistiques de la classe
            </h3>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-center">
                <div>
                    <p class="text-sm text-gray-600 mb-1">Nombre d'élèves</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $eleves->count() }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600 mb-1">Notes existantes</p>
                    <p class="text-2xl font-bold text-blue-600">{{ $existingNotes->count() }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600 mb-1">Moyenne actuelle</p>
                    @php
                        $currentAverage = $existingNotes->avg() ?? 0;
                    @endphp
                    <p class="text-2xl font-bold {{ $currentAverage >= 10 ? 'text-green-600' : 'text-red-600' }}">
                        {{ number_format($currentAverage, 1) }}/20
                    </p>
                </div>
                <div>
                    <p class="text-sm text-gray-600 mb-1">À compléter</p>
                    <p class="text-2xl font-bold text-yellow-600">{{ $eleves->count() - $existingNotes->count() }}</p>
                </div>
            </div>
        </div>
        @endif
    </div>

    @if(request()->has(['matiere_id', 'classe_id', 'annee_scolaire_id']))
    @php
        // Find or create evaluation
        $professeur = auth()->user()->professeur;
        if (!$professeur) {
            abort(403, 'Professeur profile not found for the current user.');
        }
         
        $evaluation = \App\Models\Evaluation::firstOrCreate(
                [
                    'titre' => 'Évaluation - ' . $matieres->firstWhere('id', request('matiere_id'))->libelle . ' - ' . $classes->firstWhere('id', request('classe_id'))->nom,
                    'matiere_id' => request('matiere_id'),
                    'classe_id' => request('classe_id'),
                    'annee_scolaire_id' => request('annee_scolaire_id'),
                    'professeur_id' => auth()->user()->professeur->id,
                ],
                [
                    'type' => 'controle',
                    'date_evaluation' => now(),
                    'coefficient' => 1,
                    'max_note' => 20,
                    'periode' => 'semestre1',
                    'description' => 'Évaluation créée pour saisie des notes',
                ]
            );
        @endphp

        <!-- Formulaire de saisie des notes -->
        <form method="POST" action="{{ route('notes.store.bulk') }}" class="bg-white rounded-lg shadow-md p-6">
            @csrf
            <input type="hidden" name="evaluation_id" value="{{ $evaluation->id }}">
            
            <div class="mb-6 bg-gray-50 rounded-lg p-4">
                <h3 class="text-lg font-semibold text-gray-800 mb-2">
                    <i class="fas fa-info-circle text-blue-600 mr-2"></i>
                    Informations sur l'évaluation
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                    <div>
                        <strong class="text-gray-600">Matière:</strong>
                        <span class="ml-2">{{ $evaluation->matiere->libelle }}</span>
                    </div>
                    <div>
                        <strong class="text-gray-600">Classe:</strong>
                        <span class="ml-2">{{ $evaluation->classe->nom }}</span>
                    </div>
                    <div>
                        <strong class="text-gray-600">Année scolaire:</strong>
                        <span class="ml-2">{{ $evaluation->anneeScolaire->nom }}</span>
                    </div>
                    <div>
                        <strong class="text-gray-600">Type:</strong>
                        <span class="ml-2">{{ ucfirst($evaluation->type) }}</span>
                    </div>
                    <div>
                        <strong class="text-gray-600">Coefficient:</strong>
                        <span class="ml-2">{{ $evaluation->coefficient }}</span>
                    </div>
                    <div>
                        <strong class="text-gray-600">Note maximale:</strong>
                        <span class="ml-2">{{ $evaluation->max_note }}</span>
                    </div>
                </div>
            </div>

           <!-- Live Statistics Panel -->
           <div id="stats-panel" class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-lg p-4 mb-6 border border-blue-200">
               <h3 class="text-lg font-semibold text-gray-800 mb-3 flex items-center">
                   <i class="fas fa-chart-line text-blue-600 mr-2"></i>
                   Statistiques en temps réel
               </h3>
               <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                   <div class="text-center">
                       <p class="text-sm text-gray-600 mb-1">Notes saisies</p>
                       <p id="notes-entered" class="text-2xl font-bold text-blue-600">0</p>
                   </div>
                   <div class="text-center">
                       <p class="text-sm text-gray-600 mb-1">Moyenne</p>
                       <p id="average-grade" class="text-2xl font-bold text-green-600">0.00</p>
                   </div>
                   <div class="text-center">
                       <p class="text-sm text-gray-600 mb-1">Note max</p>
                       <p id="max-grade" class="text-2xl font-bold text-green-700">0.00</p>
                   </div>
                   <div class="text-center">
                       <p class="text-sm text-gray-600 mb-1">Note min</p>
                       <p id="min-grade" class="text-2xl font-bold text-red-600">0.00</p>
                   </div>
               </div>
               <div class="mt-4 flex items-center justify-center">
                   <div class="w-full bg-gray-200 rounded-full h-2">
                       <div id="completion-progress" class="bg-blue-600 h-2 rounded-full" style="width: 0%"></div>
                   </div>
                   <span id="completion-percent" class="ml-3 text-sm font-medium text-gray-700">0%</span>
               </div>
           </div>
           
           <!-- Tableau de saisie des notes -->
           <div class="overflow-x-auto">
               <table class="min-w-full divide-y divide-gray-200">
                   <thead class="bg-gray-50">
                       <tr>
                           <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">#</th>
                           <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Matricule</th>
                           <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nom et Prénom</th>
                           <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Note (/{{ $evaluation->max_note }})</th>
                           <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Commentaire</th>
                       </tr>
                   </thead>
                   <tbody class="bg-white divide-y divide-gray-200">
                       @foreach($eleves as $index => $eleve)
                           <tr class="hover:bg-gray-50 transition-colors">
                               <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $index + 1 }}</td>
                               <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $eleve->matricule }}</td>
                               <td class="px-6 py-4 text-sm text-gray-900">{{ $eleve->nom }} {{ $eleve->prenom }}</td>
                               <td class="px-6 py-4 whitespace-nowrap">
                                   <input type="number" name="notes[{{ $eleve->id }}]"
                                          value="{{ $existingNotes[$eleve->id] ?? '' }}"
                                          min="0" max="{{ $evaluation->max_note }}"
                                          step="0.01"
                                          class="w-20 px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm grade-input"
                                          data-max="{{ $evaluation->max_note }}">
                               </td>
                               <td class="px-6 py-4 whitespace-nowrap">
                                   <input type="text" name="commentaires[{{ $eleve->id }}]"
                                          value=""
                                          placeholder="Commentaire (optionnel)"
                                          class="w-48 px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                               </td>
                           </tr>
                       @endforeach
                   </tbody>
               </table>
           </div>

            <!-- Actions -->
            <div class="mt-6 flex justify-end gap-3">
                <a href="{{ route('notes.index') }}" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition duration-200 font-medium">
                    <i class="fas fa-times mr-2"></i>Annuler
                </a>
                <button type="submit" class="px-6 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg transition duration-200 font-medium">
                    <i class="fas fa-save mr-2"></i>Enregistrer les notes
                </button>
            </div>
        </form>
    @endif
</div>
@endsection

@push('scripts')
<script>
    // Enhanced statistics calculation with visual feedback
    function calculateStats() {
        const inputs = document.querySelectorAll('input.grade-input');
        let total = 0;
        let count = 0;
        let max = 0;
        let min = Infinity;
        let nonEmptyCount = 0;
        
        inputs.forEach(input => {
            const value = parseFloat(input.value);
            if (!isNaN(value)) {
                total += value;
                count++;
                nonEmptyCount++;
                max = Math.max(max, value);
                min = Math.min(min, value);
                
                // Add visual feedback to the input
                const maxNote = parseFloat(input.dataset.max) || 20;
                const percentage = (value / maxNote) * 100;
                
                if (value >= maxNote * 0.8) {
                    input.classList.remove('border-red-300', 'border-yellow-300');
                    input.classList.add('border-green-500', 'bg-green-50');
                } else if (value >= maxNote * 0.5) {
                    input.classList.remove('border-red-300', 'border-green-500');
                    input.classList.add('border-yellow-500', 'bg-yellow-50');
                } else if (value > 0) {
                    input.classList.remove('border-green-500', 'border-yellow-500');
                    input.classList.add('border-red-500', 'bg-red-50');
                } else {
                    input.classList.remove('border-green-500', 'border-yellow-500', 'border-red-500', 'bg-green-50', 'bg-yellow-50', 'bg-red-50');
                }
            }
        });
 
        const average = count > 0 ? (total / count).toFixed(2) : 0;
        const completionPercent = Math.round((nonEmptyCount / inputs.length) * 100);
        
        // Update statistics panel
        document.getElementById('notes-entered').textContent = nonEmptyCount;
        document.getElementById('average-grade').textContent = count > 0 ? average : '0.00';
        document.getElementById('max-grade').textContent = max > 0 ? max.toFixed(2) : '0.00';
        document.getElementById('min-grade').textContent = min < Infinity ? min.toFixed(2) : '0.00';
        document.getElementById('completion-percent').textContent = completionPercent + '%';
        document.getElementById('completion-progress').style.width = completionPercent + '%';
        
        // Color code average
        const averageElement = document.getElementById('average-grade');
        if (average >= 16) {
            averageElement.classList.remove('text-red-600', 'text-yellow-600');
            averageElement.classList.add('text-green-600');
        } else if (average >= 12) {
            averageElement.classList.remove('text-red-600', 'text-green-600');
            averageElement.classList.add('text-blue-600');
        } else if (average >= 10) {
            averageElement.classList.remove('text-green-600', 'text-red-600');
            averageElement.classList.add('text-yellow-600');
        } else {
            averageElement.classList.remove('text-green-600', 'text-blue-600');
            averageElement.classList.add('text-red-600');
        }
    }
    
    // Initialize with existing values
    document.addEventListener('DOMContentLoaded', function() {
        const inputs = document.querySelectorAll('input.grade-input');
        inputs.forEach(input => {
            input.addEventListener('input', calculateStats);
            input.addEventListener('change', calculateStats);
            input.addEventListener('blur', validateGrade);
        });
        
        // Calculate initial stats
        calculateStats();
        
        // Add keyboard navigation support
        inputs.forEach((input, index) => {
            input.addEventListener('keydown', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    const nextIndex = index + 1;
                    if (nextIndex < inputs.length) {
                        inputs[nextIndex].focus();
                        inputs[nextIndex].select();
                    }
                } else if (e.key === 'ArrowDown' && index < inputs.length - 1) {
                    e.preventDefault();
                    inputs[index + 1].focus();
                    inputs[index + 1].select();
                } else if (e.key === 'ArrowUp' && index > 0) {
                    e.preventDefault();
                    inputs[index - 1].focus();
                    inputs[index - 1].select();
                }
            });
        });
        
        // Form submission validation
        document.querySelector('form').addEventListener('submit', function(e) {
            let hasErrors = false;
            
            inputs.forEach(input => {
                if (validateGrade({ target: input }) === false) {
                    hasErrors = true;
                }
            });
            
            if (hasErrors) {
                e.preventDefault();
                alert('Veuillez corriger les erreurs de validation avant de soumettre.');
            }
        });
    });
    
    // Grade validation function
    function validateGrade(e) {
        const input = e.target;
        const value = parseFloat(input.value);
        const maxNote = parseFloat(input.dataset.max) || 20;
        
        // Clear previous validation
        input.classList.remove('border-red-500', 'bg-red-50');
        
        if (input.value === '') {
            return true; // Empty is allowed
        }
        
        if (isNaN(value)) {
            input.classList.add('border-red-500', 'bg-red-50');
            return false;
        }
        
        if (value < 0 || value > maxNote) {
            input.classList.add('border-red-500', 'bg-red-50');
            return false;
        }
        
        return true;
    }
</script>
@endpush