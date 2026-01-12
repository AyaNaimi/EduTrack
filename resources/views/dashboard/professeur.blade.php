@extends('layouts.dashboard')

@section('title', 'Dashboard Professeur - EduTrack')

@section('page-title')
<div class="flex items-center gap-3">
    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-green-500 to-emerald-600 
                flex items-center justify-center shadow-lg shadow-green-500/30
                ring-1 ring-white/40">
        <i class="ph ph-chalkboard-teacher text-white text-xl"></i>
    </div>
    <span class="font-semibold text-slate-900">Dashboard Professeur</span>
</div>
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Quick Grade Modal Functionality
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize grade statistics chart
        initGradeChart();
        
        function initGradeChart() {
            const ctx = document.getElementById('grade-chart');
            if (!ctx) return;
            
            const data = {
                labels: @json(array_keys($notesStats)),
                datasets: [{
                    label: 'Moyenne des notes',
                    data: @json(array_column($notesStats, 'average')),
                    backgroundColor: 'rgba(59, 130, 246, 0.7)',
                    borderColor: 'rgba(59, 130, 246, 1)',
                    borderWidth: 2,
                    borderRadius: 4
                }]
            };
            
            new Chart(ctx, {
                type: 'bar',
                data: data,
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            max: 20,
                            title: {
                                display: true,
                                text: 'Note moyenne /20'
                            }
                        },
                        x: {
                            title: {
                                display: true,
                                text: 'Classes'
                            }
                        }
                    },
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return context.parsed.y + '/20';
                                }
                            }
                        }
                    }
                }
            });
        }
        const modal = document.getElementById('quick-grade-modal');
        const openButtons = document.querySelectorAll('.quick-grade-btn');
        const closeButton = document.getElementById('close-quick-grade');
        const cancelButton = document.getElementById('cancel-quick-grade');
        const classeNameElement = document.getElementById('modal-classe-name');
        const studentsContainer = document.getElementById('quick-grade-students');
        const matiereSelect = document.getElementById('quick-matiere');
        const evaluationTypeSelect = document.getElementById('quick-evaluation-type');
        const coefficientInput = document.querySelector('input[name="coefficient"]');
        const evaluationIdInput = document.getElementById('quick-evaluation-id');
        
        let currentClasseId = null;
        
        // Open modal
        openButtons.forEach(button => {
            button.addEventListener('click', function() {
                currentClasseId = this.dataset.classeId;
                classeNameElement.textContent = 'Saisie rapide - ' + this.dataset.classeNom;
                
                // Load students for this class
                loadStudents(currentClasseId);
                
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            });
        });
        
        // Close modal
        function closeModal() {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
        
        closeButton.addEventListener('click', closeModal);
        cancelButton.addEventListener('click', closeModal);
        
        // Close when clicking outside
        modal.addEventListener('click', function(e) {
            if (e.target === modal) {
                closeModal();
            }
        });
        
        // Load students via AJAX
        function loadStudents(classeId) {
            studentsContainer.innerHTML = '<div class="text-center py-4"><i class="ph ph-spinner gap-2 animate-spin"></i> Chargement...</div>';
            
            fetch(`/api/classes/${classeId}/eleves`)
                .then(response => response.json())
                .then(data => {
                    if (data.success && data.eleves) {
                        displayStudents(data.eleves);
                    } else {
                        studentsContainer.innerHTML = '<div class="text-red-500 py-2">Erreur de chargement des élèves</div>';
                    }
                })
                .catch(error => {
                    console.error('Error loading students:', error);
                    studentsContainer.innerHTML = '<div class="text-red-500 py-2">Erreur de connexion</div>';
                });
        }
        
        // Display students in the modal
        function displayStudents(eleves) {
            if (eleves.length === 0) {
                studentsContainer.innerHTML = '<div class="text-slate-500 py-2">Aucun élève trouvé</div>';
                return;
            }
            
            let html = '';
            eleves.forEach((eleve, index) => {
                html += `
                    <div class="flex items-center gap-3 p-2 bg-white rounded-lg border border-slate-200">
                        <span class="w-6 text-sm text-slate-500">${index + 1}</span>
                        <span class="flex-1 font-medium text-slate-800">${eleve.nom} ${eleve.prenom}</span>
                        <input type="number" name="notes[${eleve.id}]"
                               min="0" max="20" step="0.5"
                               class="w-20 px-2 py-1 border border-slate-300 rounded text-sm focus:border-blue-500 focus:ring-blue-500"
                               placeholder="Note">
                    </div>
                `;
            });
            
            studentsContainer.innerHTML = html;
        }
        
        // Form submission handling
        document.getElementById('quick-grade-form').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Create or find evaluation
            const formData = {
                matiere_id: matiereSelect.value,
                classe_id: currentClasseId,
                type: evaluationTypeSelect.value,
                coefficient: coefficientInput.value,
                annee_scolaire_id: {{ \App\Models\AnneeScolaire::where('est_active', true)->first()->id ?? 1 }},
                professeur_id: {{ auth()->user()->professeur->id }},
                titre: `Évaluation rapide - ${matiereSelect.selectedOptions[0].text} - ${evaluationTypeSelect.selectedOptions[0].text}`,
                date_evaluation: new Date().toISOString().split('T')[0],
                max_note: 20,
                periode: 'semestre1'
            };
            
            // Create evaluation via API
            fetch('{{ route("api.evaluations.store") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify(formData)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success && data.evaluation) {
                    evaluationIdInput.value = data.evaluation.id;
                    
                    // Submit the form with notes
                    const notesData = new FormData(e.target);
                    notesData.append('evaluation_id', data.evaluation.id);
                    
                    return fetch(e.target.action, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        },
                        body: notesData
                    });
                } else {
                    throw new Error('Failed to create evaluation');
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    closeModal();
                    // Show success message
                    alert('Notes enregistrées avec succès !');
                    // Refresh page to show updated data
                    window.location.reload();
                } else {
                    throw new Error('Failed to save notes');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Erreur lors de l\'enregistrement: ' + error.message);
            });
        });
    });
</script>
@endpush

@endsection

<!-- Quick Grade Entry Modal -->
<div id="quick-grade-modal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen px-4">
        <div class="bg-white rounded-2xl shadow-2xl p-6 m-4 max-w-2xl w-full relative">
            <!-- Modal Header -->
            <div class="flex justify-between items-start mb-4">
                <h3 class="text-xl font-bold text-slate-900 flex items-center">
                    <i class="ph ph-pencil-line mr-2 text-green-600"></i>
                    <span id="modal-classe-name">Saisie rapide de notes</span>
                </h3>
                <button id="close-quick-grade" class="text-slate-400 hover:text-slate-600 transition">
                    <i class="ph ph-x text-2xl"></i>
                </button>
            </div>
            
            <!-- Modal Content -->
            <form id="quick-grade-form" method="POST" action="{{ route('notes.store.bulk') }}">
                @csrf
                <input type="hidden" name="evaluation_id" id="quick-evaluation-id">
                
                <div class="space-y-4">
                    <!-- Evaluation Info -->
                    <div class="bg-slate-50 rounded-lg p-4">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-slate-600 mb-1">Matière</label>
                                <select name="matiere_id" id="quick-matiere" class="w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                                    <option value="">Sélectionner une matière</option>
                                    @foreach(auth()->user()->professeur->matieres ?? collect() as $matiere)
                                        <option value="{{ $matiere->id }}">{{ $matiere->libelle }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-600 mb-1">Type d'évaluation</label>
                                <select name="evaluation_type" id="quick-evaluation-type" class="w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    <option value="controle">Contrôle</option>
                                    <option value="devoir">Devoir</option>
                                    <option value="examen">Examen</option>
                                    <option value="tp">TP</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-600 mb-1">Coefficient</label>
                                <input type="number" name="coefficient" value="1" min="0.5" max="5" step="0.5"
                                       class="w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            </div>
                        </div>
                    </div>
                    
                    <!-- Quick Grade Entry -->
                    <div>
                        <label class="block text-sm font-medium text-slate-600 mb-2">Notes rapides</label>
                        <div class="space-y-2 max-h-64 overflow-y-auto">
                            <!-- Students will be loaded here via JavaScript -->
                            <div id="quick-grade-students"></div>
                        </div>
                    </div>
                    
                    <!-- Modal Footer -->
                    <div class="flex justify-end gap-3 mt-6 pt-4 border-t border-slate-200">
                        <button type="button" id="cancel-quick-grade"
                                class="px-4 py-2 border border-slate-300 rounded-lg text-slate-700 hover:bg-slate-50 transition">
                            Annuler
                        </button>
                        <button type="submit"
                                class="px-6 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg transition font-medium">
                            <i class="ph ph-check mr-2"></i>
                            Enregistrer les notes
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

@section('content')
<style>
    .glass-panel {
    background: rgba(255,255,255,0.96);
    border: 1px solid rgba(15,23,42,0.10);
    border-radius: 1rem;
    box-shadow:
        inset 0 1px 0 rgba(255,255,255,0.6),
        0 10px 30px rgba(15,23,42,0.08);
    transition: all .35s ease;
}

.glass-panel:hover {
    border-color: rgba(16,185,129,0.45);
    box-shadow:
        inset 0 1px 0 rgba(255,255,255,0.8),
        0 18px 45px rgba(15,23,42,0.15);
        outline: 1px solid rgba(99,102,241,0.35); /* blue glow */

}

    </style>
<!-- Welcome Banner -->
<div class="relative overflow-hidden bg-gradient-to-r from-green-600 to-emerald-500
            rounded-2xl p-6 mb-6 text-white
            ring-1 ring-white/25 shadow-xl">

    <h2 class="text-2xl font-bold mb-2">
        Bienvenue, {{ auth()->user()->name }} !
    </h2>
    <p class="text-white/80 mb-4">
        Gérez vos cours, évaluations et notes
    </p>

    <div class="flex flex-wrap gap-3">
        <a href="{{ route('evaluations.create') }}"
           class="inline-flex items-center px-4 py-2 bg-white/20 hover:bg-white/30
                  rounded-lg backdrop-blur-sm transition">
            <i class="ph ph-notebook-plus mr-2"></i>
            Nouvelle Évaluation
        </a>

        <a href="{{ route('notes.create.bulk') }}"
           class="inline-flex items-center px-4 py-2 bg-white/20 hover:bg-white/30
                  rounded-lg backdrop-blur-sm transition">
            <i class="ph ph-pencil-line mr-2"></i>
            Saisie des Notes
        </a>

        <a href="{{ route('absences.create') }}"
           class="inline-flex items-center px-4 py-2 bg-white/20 hover:bg-white/30
                  rounded-lg backdrop-blur-sm transition">
            <i class="ph ph-x-circle mr-2"></i>
            Marquer Absence
        </a>
    </div>
</div>

<!-- Stats -->
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">

    <div class="glass-panel p-5 hover:-translate-y-1">
        <div class="flex items-start justify-between">
            <div>
                <p class="text-sm text-slate-500 mb-1 ">Mes Classes</p>
                <h4 class="text-3xl font-bold text-slate-900">
                    {{ $stats['mes_classes'] ?? 0 }}
                </h4>
            </div>
            <div class="w-12 h-12 rounded-xl bg-blue-50 flex items-center justify-center ring-1 ring-blue-200">
                <i class="ph ph-users-three text-blue-500 text-2xl"></i>
            </div>
        </div>
    </div>

    <div class="glass-panel p-5 hover:-translate-y-1">
        <div class="flex items-start justify-between">
            <div >
                <p class="text-sm text-slate-500 mb-1">Évaluations</p>
                <h4 class="text-3xl font-bold text-slate-900">
                    {{ $stats['mes_evaluations'] ?? 0 }}
                </h4>
            </div>
            <div class="w-12 h-12 rounded-xl bg-green-50 flex items-center justify-center ring-1 ring-green-200">
                <i class="ph ph-notebook text-green-500 text-2xl"></i>
            </div>
        </div>
    </div>

    <div class="glass-panel p-5 hover:-translate-y-1 bg-blue-600/10">
        <div class="flex items-start justify-between ">
            <div>
                <p class="text-sm text-slate-500 mb-1">Absences Aujourd'hui</p>
                <h4 class="text-3xl font-bold text-slate-900">
                    {{ $stats['absences_aujourdhui'] ?? 0 }}
                </h4>
            </div>
            <div class="w-12 h-12 rounded-xl bg-red-50 flex items-center justify-center ring-1 ring-red-200">
                <i class="ph ph-x-circle text-red-500 text-2xl"></i>
            </div>
        </div>
    </div>

</div>

<!-- Mes Classes avec Accès Rapide aux Notes -->
<div class="glass-panel p-6 mb-6">
    <h3 class="text-lg font-semibold text-slate-900 mb-4 flex items-center">
        <i class="ph ph-users-three mr-2 text-green-600"></i>
        Mes Classes
    </h3>

    @if($mesClasses->isNotEmpty())
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($mesClasses as $classe)
                <div class="block p-4 rounded-xl border border-slate-200
                          hover:border-green-500 hover:ring-1 hover:ring-green-400/30
                          hover:bg-green-50 transition-all">
                    <div class="flex items-center justify-between mb-1">
                        <h4 class="font-semibold text-slate-900">
                            {{ $classe->nom }}
                        </h4>
                        <span class="text-sm text-slate-500">
                            {{ $classe->eleves->count() }} élèves
                        </span>
                    </div>
                    <p class="text-sm text-slate-600 mb-3">
                        {{ $classe->niveau ?? 'N/A' }}
                    </p>
                    <div class="flex gap-2">
                        <a href="{{ route('classes.show', ['class' => $classe->id]) }}"
                           class="inline-flex items-center px-3 py-1 bg-slate-100 hover:bg-slate-200
                                  rounded-md text-xs font-medium text-slate-700 transition">
                            <i class="ph ph-eye mr-1"></i>
                            Voir
                        </a>
                        <a href="{{ route('notes.create.bulk', ['classe_id' => $classe->id]) }}"
                           class="inline-flex items-center px-3 py-1 bg-green-100 hover:bg-green-200
                                  rounded-md text-xs font-medium text-green-700 transition">
                            <i class="ph ph-pencil-line mr-1"></i>
                            Saisie Notes
                        </a>
                        <button
                           class="inline-flex items-center px-3 py-1 bg-blue-100 hover:bg-blue-200
                                  rounded-md text-xs font-medium text-blue-700 transition quick-grade-btn"
                           data-classe-id="{{ $classe->id }}"
                           data-classe-nom="{{ $classe->nom }}">
                            <i class="ph ph-plus-circle mr-1"></i>
                            Note Rapide
                        </button>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <p class="text-slate-500 text-center py-8">
            Aucune classe assignée
        </p>
    @endif
</div>

<!-- Statistiques des Notes -->
<div class="glass-panel p-6 mb-6">
    <h3 class="text-lg font-semibold text-slate-900 mb-4 flex items-center">
        <i class="ph ph-chart-bar mr-2 text-blue-600"></i>
        Statistiques des Notes
    </h3>

    @php
        // Calculate grade statistics for teacher's classes
        $notesStats = [];
        foreach($mesClasses as $classe) {
            $classNotes = \App\Models\Note::whereHas('evaluation', function($q) use ($classe) {
                    $q->where('classe_id', $classe->id);
                })->whereHas('evaluation.professeur', function($q) {
                    $q->where('id', auth()->user()->professeur->id);
                })->get();
                
            if ($classNotes->isNotEmpty()) {
                $avg = round($classNotes->avg('valeur'), 2);
                $max = round($classNotes->max('valeur'), 2);
                $min = round($classNotes->min('valeur'), 2);
                $count = $classNotes->count();
                
                $notesStats[$classe->id] = [
                    'classe' => $classe,
                    'average' => $avg,
                    'max' => $max,
                    'min' => $min,
                    'count' => $count
                ];
            }
        }
    @endphp

    @if(!empty($notesStats))
        <!-- Chart Visualization -->
        <div class="bg-white rounded-lg p-4 mb-6 border border-slate-200">
            <div class="h-64">
                <canvas id="grade-chart"></canvas>
            </div>
        </div>
        
        <!-- Detailed Statistics -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($notesStats as $stat)
                <div class="border-2 border-blue-100 rounded-xl p-4 bg-blue-50">
                    <div class="flex items-start justify-between mb-2">
                        <h4 class="font-semibold text-slate-900">{{ $stat['classe']->nom }}</h4>
                        <span class="text-xs text-slate-500 bg-white px-2 py-1 rounded-full">{{ $stat['count'] }} notes</span>
                    </div>
                    <div class="flex justify-between items-end mb-3">
                        <div>
                            <p class="text-sm text-slate-600 mb-1">Moyenne</p>
                            <p class="text-2xl font-bold {{ $stat['average'] >= 10 ? 'text-green-600' : 'text-red-600' }}">
                                {{ $stat['average'] }}/20
                            </p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm text-slate-600 mb-1">Max/Min</p>
                            <p class="text-lg font-semibold text-slate-800">
                                {{ $stat['max'] }}/{{ $stat['min'] }}
                            </p>
                        </div>
                    </div>
                    <div class="w-full bg-slate-200 rounded-full h-2">
                        <div class="bg-blue-600 h-2 rounded-full" style="width: {{ min(100, ($stat['average'] / 20) * 100) }}%"></div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <p class="text-slate-500 text-center py-8">
            Aucune statistique de notes disponible
        </p>
    @endif
</div>

<!-- Évaluations Récentes -->
<div class="glass-panel p-6">
    <h3 class="text-lg font-semibold text-slate-900 mb-4 flex items-center">
        <i class="ph ph-notebook mr-2 text-green-600"></i>
        Évaluations Récentes
    </h3>

    @if($mesEvaluations->isNotEmpty())
        <div class="overflow-x-auto">
            <table class="w-full border-collapse">
                <thead>
                    <tr class="border-b border-slate-200">
                        <th class="py-3 px-4 text-left text-sm font-medium text-slate-600">Date</th>
                        <th class="py-3 px-4 text-left text-sm font-medium text-slate-600">Matière</th>
                        <th class="py-3 px-4 text-left text-sm font-medium text-slate-600">Classe</th>
                        <th class="py-3 px-4 text-left text-sm font-medium text-slate-600">Type</th>
                        <th class="py-3 px-4 text-right text-sm font-medium text-slate-600">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($mesEvaluations as $evaluation)
                        <tr class="border-b border-slate-100 hover:bg-slate-50 transition">
                            <td class="py-3 px-4 text-sm text-slate-700">
                                {{ \Carbon\Carbon::parse($evaluation->date_evaluation)->format('d/m/Y') }}
                            </td>
                            <td class="py-3 px-4 text-sm font-medium text-slate-900">
                                {{ $evaluation->matiere->nom }}
                            </td>
                            <td class="py-3 px-4 text-sm text-slate-700">
                                {{ $evaluation->classe->nom }}
                            </td>
                            <td class="py-3 px-4 text-sm text-slate-700">
                                {{ $evaluation->type }}
                            </td>
                            <td class="py-3 px-4 text-right">
                                <a href="{{ route('evaluations.show', $evaluation->id) }}"
                                   class="text-green-600 hover:text-green-700">
                                    <i class="ph ph-eye"></i>
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <p class="text-slate-500 text-center py-8">
            Aucune évaluation récente
        </p>
    @endif
</div>

@endsection
