@extends('layouts.dashboard')

@section('title', 'Dashboard Professeur - EduTrack')

@section('page-title')
<div class="flex items-center gap-3">
    <div class="w-10 h-10 rounded-xl flex items-center justify-center shadow-lg hover-lift" style="background: linear-gradient(135deg, var(--accent), var(--accent-light)); box-shadow: 0 8px 24px rgba(139, 92, 246, 0.3)">
        <i class="ph ph-chalkboard-teacher text-white text-xl"></i>
    </div>
    <span class="font-semibold text-white font-jakarta">Dashboard Professeur</span>
</div>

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
         
            $notesStats[$classe->nom] = [
                'average' => $avg,
                'max' => $max,
                'min' => $min,
                'count' => $count
            ];
        }
    }
@endphp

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
                    data: @json(array_values(array_column($notesStats, 'average'))),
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
                studentsContainer.innerHTML = '<div class="text-center py-4" style="color: var(--text-muted)">Aucun élève trouvé</div>';
                return;
            }

            let html = '';
            eleves.forEach((eleve, index) => {
                html += `
                    <div class="flex items-center gap-3 p-3 rounded-xl hover-lift transition-all duration-300" style="background: var(--bg-primary); border: 1px solid var(--border-secondary)">
                        <span class="w-6 text-sm font-medium" style="color: var(--text-muted)">${index + 1}</span>
                        <span class="flex-1 font-semibold" style="color: var(--text-primary)">${eleve.nom} ${eleve.prenom}</span>
                        <div class="relative">
                            <input type="number" name="notes[${eleve.id}]"
                                   min="0" max="20" step="0.5"
                                   class="w-20 px-3 py-2 rounded-lg text-sm font-medium focus:outline-none focus:ring-2 transition-all duration-300 hover-lift"
                                   style="background: var(--input-bg); border: 1px solid var(--input-border); color: var(--text-primary)"
                                   placeholder="Note">
                            <div class="absolute inset-y-0 right-0 flex items-center pr-2">
                                <i class="ph ph-star text-xs" style="color: var(--text-muted)"></i>
                            </div>
                        </div>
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
            
            // Create evaluation via web route
            fetch('{{ route("evaluations.store") }}', {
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
<div id="quick-grade-modal" class="fixed inset-0 z-50 hidden overflow-y-auto" style="background: rgba(0, 0, 0, 0.6); backdrop-filter: blur(8px)">
    <div class="flex items-center justify-center min-h-screen px-4 py-8">
        <div class="glass-panel rounded-2xl shadow-2xl p-4 sm:p-6 m-4 max-w-2xl w-full relative animate-scale-in transform scale-95 transition-all duration-300" style="animation: scaleIn 0.3s ease-out forwards;">
            <!-- Modal Header -->
            <div class="flex justify-between items-start mb-4">
                <h3 class="text-xl font-bold flex items-center" style="color: var(--text-primary)">
                    <i class="ph ph-pencil-line mr-2" style="color: var(--success)"></i>
                    <span id="modal-classe-name">Saisie rapide de notes</span>
                </h3>
                <button id="close-quick-grade" class="rounded-xl p-2 hover-lift transition-all duration-300" style="color: var(--text-muted); background: var(--bg-tertiary)">
                    <i class="ph ph-x text-xl"></i>
                </button>
            </div>

            <!-- Modal Content -->
            <form id="quick-grade-form" method="POST" action="{{ route('notes.store.bulk') }}">
                @csrf
                <input type="hidden" name="evaluation_id" id="quick-evaluation-id">

                <div class="space-y-4">
                    <!-- Evaluation Info -->
                    <div class="rounded-xl p-4" style="background: var(--bg-hover); border: 1px solid var(--border-secondary)">
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                            <div class="space-y-2">
                                <label class="block text-sm font-semibold" style="color: var(--text-primary)">Matière</label>
                                <div class="relative">
                                    <select name="matiere_id" id="quick-matiere" class="block w-full rounded-xl px-4 py-3 text-sm font-medium focus:outline-none focus:ring-2 transition-all duration-300 hover-lift" style="background: var(--input-bg); border: 1px solid var(--input-border); color: var(--text-primary)" required>
                                        <option value="">Sélectionner une matière</option>
                                        @foreach(auth()->user()->professeur->matieres ?? collect() as $matiere)
                                            <option value="{{ $matiere->id }}">{{ $matiere->libelle }}</option>
                                        @endforeach
                                    </select>
                                    <div class="absolute inset-y-0 right-0 flex items-center pr-3">
                                        <i class="ph ph-book text-sm" style="color: var(--text-muted)"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="space-y-2">
                                <label class="block text-sm font-semibold" style="color: var(--text-primary)">Type d'évaluation</label>
                                <div class="relative">
                                    <select name="evaluation_type" id="quick-evaluation-type" class="block w-full rounded-xl px-4 py-3 text-sm font-medium focus:outline-none focus:ring-2 transition-all duration-300 hover-lift" style="background: var(--input-bg); border: 1px solid var(--input-border); color: var(--text-primary)">
                                        <option value="controle">Contrôle</option>
                                        <option value="devoir">Devoir</option>
                                        <option value="examen">Examen</option>
                                        <option value="tp">TP</option>
                                    </select>
                                    <div class="absolute inset-y-0 right-0 flex items-center pr-3">
                                        <i class="ph ph-list text-sm" style="color: var(--text-muted)"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="space-y-2">
                                <label class="block text-sm font-semibold" style="color: var(--text-primary)">Coefficient</label>
                                <div class="relative">
                                    <input type="number" name="coefficient" value="1" min="0.5" max="5" step="0.5" class="block w-full rounded-xl px-4 py-3 text-sm font-medium focus:outline-none focus:ring-2 transition-all duration-300 hover-lift" style="background: var(--input-bg); border: 1px solid var(--input-border); color: var(--text-primary)">
                                    <div class="absolute inset-y-0 right-0 flex items-center pr-3">
                                        <i class="ph ph-percent text-sm" style="color: var(--text-muted)"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Grade Entry -->
                    <div class="space-y-2">
                        <label class="block text-sm font-semibold" style="color: var(--text-primary)">Notes rapides</label>
                        <div class="space-y-2 max-h-64 overflow-y-auto rounded-xl p-4" style="background: var(--bg-hover); border: 1px solid var(--border-secondary)">
                            <!-- Students will be loaded here via JavaScript -->
                            <div id="quick-grade-students"></div>
                        </div>
                    </div>

                    <!-- Modal Footer -->
                    <div class="flex justify-end gap-3 mt-6 pt-4" style="border-top: 1px solid var(--border-secondary)">
                        <button type="button" id="cancel-quick-grade" class="btn-secondary px-6 py-2 rounded-xl text-sm font-medium hover-lift transition-all duration-300">
                            <i class="ph ph-x mr-2"></i>
                            Annuler
                        </button>
                        <button type="submit" class="btn-primary px-6 py-2 rounded-xl text-sm font-medium hover-lift transition-all duration-300">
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
<!-- Welcome Banner -->
<div class="relative overflow-hidden rounded-3xl p-8 mb-8 text-white animate-fadeInUp shadow-futuristic"
     style="background: linear-gradient(135deg, #0a0e1a 0%, #161b22 50%, #0f1419 100%); border: 1px solid rgba(0, 245, 255, 0.1);">
    <!-- Futuristic Background Elements -->
    <div class="absolute top-0 left-0 w-full h-full">
        <div class="absolute top-10 right-10 w-32 h-32 rounded-full opacity-20 animate-float" style="background: radial-gradient(circle, rgba(0, 245, 255, 0.3) 0%, transparent 70%);"></div>
        <div class="absolute bottom-10 left-10 w-24 h-24 rounded-full opacity-15 animate-float" style="background: radial-gradient(circle, rgba(168, 85, 247, 0.2) 0%, transparent 70%); animation-delay: 1s;"></div>
        <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-64 h-64 rounded-full opacity-5 animate-pulse-slow" style="background: radial-gradient(circle, rgba(236, 72, 153, 0.1) 0%, transparent 70%);"></div>
    </div>

    <!-- Grid Pattern Overlay -->
    <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(circle at 1px 1px, rgba(0, 245, 255, 0.3) 1px, transparent 0); background-size: 20px 20px;"></div>

    <div class="relative z-10">
        <div class="flex items-center gap-4 mb-4">
            <div class="w-12 h-12 rounded-2xl flex items-center justify-center animate-glow-pulse" style="background: linear-gradient(135deg, rgba(0, 245, 255, 0.2), rgba(168, 85, 247, 0.2)); border: 1px solid rgba(0, 245, 255, 0.3);">
                <i class="ph ph-chalkboard-teacher text-2xl" style="color: #00f5ff;"></i>
            </div>
            <div>
                <h1 class="text-3xl font-bold mb-1 font-jakarta tracking-tight" style="background: linear-gradient(135deg, #00f5ff, #a855f7, #ec4899); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">
                    Bienvenue, {{ auth()->user()->name }}
                </h1>
                <p class="text-lg opacity-80" style="color: #94a3b8;">Interface de Gestion Pédagogique</p>
            </div>
        </div>

        <p class="text-xl mb-8 opacity-90 leading-relaxed max-w-2xl" style="color: #e2e8f0;">
            Contrôlez vos cours, évaluations et performances avec précision et élégance
        </p>

        <div class="flex flex-col sm:flex-row flex-wrap gap-4">
            <a href="{{ route('evaluations.create') }}"
               class="group relative inline-flex items-center px-6 py-3 rounded-2xl font-semibold transition-all duration-300 overflow-hidden"
               style="background: linear-gradient(135deg, rgba(0, 245, 255, 0.1), rgba(168, 85, 247, 0.1)); border: 1px solid rgba(0, 245, 255, 0.3); color: #00f5ff;">
                <div class="absolute inset-0 opacity-0 group-hover:opacity-100 transition-opacity duration-300" style="background: linear-gradient(135deg, rgba(0, 245, 255, 0.2), rgba(168, 85, 247, 0.2));"></div>
                <i class="ph ph-notebook-plus mr-3 text-lg relative z-10"></i>
                <span class="relative z-10">Nouvelle Évaluation</span>
                <div class="absolute inset-0 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-300" style="box-shadow: 0 0 30px rgba(0, 245, 255, 0.4);"></div>
            </a>

            <a href="{{ route('notes.create.bulk') }}"
               class="group relative inline-flex items-center px-6 py-3 rounded-2xl font-semibold transition-all duration-300 overflow-hidden"
               style="background: linear-gradient(135deg, rgba(168, 85, 247, 0.1), rgba(236, 72, 153, 0.1)); border: 1px solid rgba(168, 85, 247, 0.3); color: #a855f7;">
                <div class="absolute inset-0 opacity-0 group-hover:opacity-100 transition-opacity duration-300" style="background: linear-gradient(135deg, rgba(168, 85, 247, 0.2), rgba(236, 72, 153, 0.2));"></div>
                <i class="ph ph-pencil-line mr-3 text-lg relative z-10"></i>
                <span class="relative z-10">Saisie Rapide</span>
                <div class="absolute inset-0 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-300" style="box-shadow: 0 0 30px rgba(168, 85, 247, 0.4);"></div>
            </a>

            <a href="{{ route('absences.create') }}"
               class="group relative inline-flex items-center px-6 py-3 rounded-2xl font-semibold transition-all duration-300 overflow-hidden"
               style="background: linear-gradient(135deg, rgba(236, 72, 153, 0.1), rgba(16, 185, 129, 0.1)); border: 1px solid rgba(236, 72, 153, 0.3); color: #ec4899;">
                <div class="absolute inset-0 opacity-0 group-hover:opacity-100 transition-opacity duration-300" style="background: linear-gradient(135deg, rgba(236, 72, 153, 0.2), rgba(16, 185, 129, 0.2));"></div>
                <i class="ph ph-x-circle mr-3 text-lg relative z-10"></i>
                <span class="relative z-10">Marquer Absence</span>
                <div class="absolute inset-0 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-300" style="box-shadow: 0 0 30px rgba(236, 72, 153, 0.4);"></div>
            </a>
        </div>
    </div>
</div>

<!-- Stats -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 lg:gap-6 mb-8 animate-fadeInUp" style="animation-delay: 0.1s;">
    <div class="group relative overflow-hidden rounded-3xl p-6 transition-all duration-500 hover:scale-105 animate-fadeInUp"
         style="background: linear-gradient(135deg, rgba(0, 245, 255, 0.05) 0%, rgba(168, 85, 247, 0.05) 100%); border: 1px solid rgba(0, 245, 255, 0.2); backdrop-filter: blur(20px);">
        <div class="absolute inset-0 opacity-0 group-hover:opacity-100 transition-opacity duration-500" style="background: linear-gradient(135deg, rgba(0, 245, 255, 0.1) 0%, rgba(168, 85, 247, 0.1) 100%);"></div>
        <div class="absolute top-0 right-0 w-20 h-20 rounded-full opacity-10 group-hover:opacity-20 transition-opacity duration-500" style="background: radial-gradient(circle, #00f5ff 0%, transparent 70%);"></div>
        <div class="relative z-10">
            <div class="flex items-start justify-between mb-4">
                <div>
                    <p class="text-sm font-medium mb-2 opacity-80" style="color: #94a3b8;">Mes Classes</p>
                    <h4 class="text-4xl font-bold tracking-tight" style="background: linear-gradient(135deg, #00f5ff, #a855f7); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">
                        {{ $stats['mes_classes'] ?? 0 }}
                    </h4>
                </div>
                <div class="w-14 h-14 rounded-2xl flex items-center justify-center transition-all duration-300 group-hover:scale-110 group-hover:rotate-12"
                     style="background: linear-gradient(135deg, rgba(0, 245, 255, 0.2), rgba(168, 85, 247, 0.2)); border: 1px solid rgba(0, 245, 255, 0.4); box-shadow: 0 0 20px rgba(0, 245, 255, 0.3);">
                    <i class="ph ph-users-three text-2xl" style="color: #00f5ff;"></i>
                </div>
            </div>
            <div class="w-full h-1 rounded-full overflow-hidden" style="background: rgba(0, 245, 255, 0.1);">
                <div class="h-full rounded-full transition-all duration-1000" style="width: 75%; background: linear-gradient(90deg, #00f5ff, #a855f7);"></div>
            </div>
        </div>
    </div>

    <div class="group relative overflow-hidden rounded-3xl p-6 transition-all duration-500 hover:scale-105 animate-fadeInUp" style="animation-delay: 0.2s;"
         style="background: linear-gradient(135deg, rgba(168, 85, 247, 0.05) 0%, rgba(236, 72, 153, 0.05) 100%); border: 1px solid rgba(168, 85, 247, 0.2); backdrop-filter: blur(20px);">
        <div class="absolute inset-0 opacity-0 group-hover:opacity-100 transition-opacity duration-500" style="background: linear-gradient(135deg, rgba(168, 85, 247, 0.1) 0%, rgba(236, 72, 153, 0.1) 100%);"></div>
        <div class="absolute top-0 right-0 w-20 h-20 rounded-full opacity-10 group-hover:opacity-20 transition-opacity duration-500" style="background: radial-gradient(circle, #a855f7 0%, transparent 70%);"></div>
        <div class="relative z-10">
            <div class="flex items-start justify-between mb-4">
                <div>
                    <p class="text-sm font-medium mb-2 opacity-80" style="color: #94a3b8;">Évaluations</p>
                    <h4 class="text-4xl font-bold tracking-tight" style="background: linear-gradient(135deg, #a855f7, #ec4899); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">
                        {{ $stats['mes_evaluations'] ?? 0 }}
                    </h4>
                </div>
                <div class="w-14 h-14 rounded-2xl flex items-center justify-center transition-all duration-300 group-hover:scale-110 group-hover:rotate-12"
                     style="background: linear-gradient(135deg, rgba(168, 85, 247, 0.2), rgba(236, 72, 153, 0.2)); border: 1px solid rgba(168, 85, 247, 0.4); box-shadow: 0 0 20px rgba(168, 85, 247, 0.3);">
                    <i class="ph ph-notebook text-2xl" style="color: #a855f7;"></i>
                </div>
            </div>
            <div class="w-full h-1 rounded-full overflow-hidden" style="background: rgba(168, 85, 247, 0.1);">
                <div class="h-full rounded-full transition-all duration-1000" style="width: 60%; background: linear-gradient(90deg, #a855f7, #ec4899);"></div>
            </div>
        </div>
    </div>

    <div class="group relative overflow-hidden rounded-3xl p-6 transition-all duration-500 hover:scale-105 animate-fadeInUp" style="animation-delay: 0.3s;"
         style="background: linear-gradient(135deg, rgba(236, 72, 153, 0.05) 0%, rgba(239, 68, 68, 0.05) 100%); border: 1px solid rgba(236, 72, 153, 0.2); backdrop-filter: blur(20px);">
        <div class="absolute inset-0 opacity-0 group-hover:opacity-100 transition-opacity duration-500" style="background: linear-gradient(135deg, rgba(236, 72, 153, 0.1) 0%, rgba(239, 68, 68, 0.1) 100%);"></div>
        <div class="absolute top-0 right-0 w-20 h-20 rounded-full opacity-10 group-hover:opacity-20 transition-opacity duration-500" style="background: radial-gradient(circle, #ec4899 0%, transparent 70%);"></div>
        <div class="relative z-10">
            <div class="flex items-start justify-between mb-4">
                <div>
                    <p class="text-sm font-medium mb-2 opacity-80" style="color: #94a3b8;">Absences Aujourd'hui</p>
                    <h4 class="text-4xl font-bold tracking-tight" style="background: linear-gradient(135deg, #ec4899, #ef4444); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">
                        {{ $stats['absences_aujourdhui'] ?? 0 }}
                    </h4>
                </div>
                <div class="w-14 h-14 rounded-2xl flex items-center justify-center transition-all duration-300 group-hover:scale-110 group-hover:rotate-12"
                     style="background: linear-gradient(135deg, rgba(236, 72, 153, 0.2), rgba(239, 68, 68, 0.2)); border: 1px solid rgba(236, 72, 153, 0.4); box-shadow: 0 0 20px rgba(236, 72, 153, 0.3);">
                    <i class="ph ph-x-circle text-2xl" style="color: #ec4899;"></i>
                </div>
            </div>
            <div class="w-full h-1 rounded-full overflow-hidden" style="background: rgba(236, 72, 153, 0.1);">
                <div class="h-full rounded-full transition-all duration-1000" style="width: 25%; background: linear-gradient(90deg, #ec4899, #ef4444);"></div>
            </div>
        </div>
    </div>
</div>

<!-- Mes Classes avec Accès Rapide aux Notes -->
<div class="relative overflow-hidden rounded-3xl p-8 mb-8 animate-fadeInUp" style="animation-delay: 0.2s; background: linear-gradient(135deg, #161b22 0%, #0f1419 100%); border: 1px solid rgba(0, 245, 255, 0.1);">
    <!-- Subtle Grid Pattern -->
    <div class="absolute inset-0 opacity-5" style="background-image: radial-gradient(circle at 1px 1px, #00f5ff 1px, transparent 0); background-size: 30px 30px;"></div>

    <div class="relative z-10">
        <div class="flex items-center gap-3 mb-6">
            <div class="w-10 h-10 rounded-2xl flex items-center justify-center" style="background: linear-gradient(135deg, rgba(0, 245, 255, 0.2), rgba(168, 85, 247, 0.2)); border: 1px solid rgba(0, 245, 255, 0.3);">
                <i class="ph ph-users-three" style="color: #00f5ff;"></i>
            </div>
            <h3 class="text-xl font-bold font-jakarta" style="background: linear-gradient(135deg, #00f5ff, #a855f7); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">
                Mes Classes
            </h3>
        </div>

        @if($mesClasses->isNotEmpty())
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 lg:gap-6">
                @foreach($mesClasses as $classe)
                    <div class="group relative overflow-hidden rounded-2xl p-6 transition-all duration-500 hover:scale-105 hover:-translate-y-2 animate-fadeInUp"
                         style="background: linear-gradient(135deg, rgba(22, 27, 34, 0.8) 0%, rgba(15, 20, 25, 0.8) 100%); border: 1px solid rgba(0, 245, 255, 0.2); backdrop-filter: blur(20px); box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);">
                        <!-- Hover Glow Effect -->
                        <div class="absolute inset-0 opacity-0 group-hover:opacity-100 transition-opacity duration-500 rounded-2xl" style="box-shadow: inset 0 0 30px rgba(0, 245, 255, 0.1), 0 0 40px rgba(0, 245, 255, 0.2);"></div>

                        <!-- Floating Accent Elements -->
                        <div class="absolute top-4 right-4 w-8 h-8 rounded-full opacity-20 group-hover:opacity-40 transition-opacity duration-500" style="background: radial-gradient(circle, #00f5ff 0%, transparent 70%);"></div>
                        <div class="absolute bottom-4 left-4 w-6 h-6 rounded-full opacity-10 group-hover:opacity-30 transition-opacity duration-500" style="background: radial-gradient(circle, #a855f7 0%, transparent 70%);"></div>

                        <div class="relative z-10">
                            <div class="flex items-start justify-between mb-4">
                                <div>
                                    <h4 class="text-lg font-bold font-jakarta mb-1" style="color: #e2e8f0;">
                                        {{ $classe->nom }}
                                    </h4>
                                    <p class="text-sm opacity-70" style="color: #94a3b8;">
                                        {{ $classe->niveau ?? 'N/A' }}
                                    </p>
                                </div>
                                <div class="flex items-center gap-2">
                                    <div class="px-3 py-1 rounded-full text-xs font-semibold" style="background: linear-gradient(135deg, rgba(0, 245, 255, 0.2), rgba(168, 85, 247, 0.2)); color: #00f5ff; border: 1px solid rgba(0, 245, 255, 0.3);">
                                        {{ $classe->eleves->count() }} élèves
                                    </div>
                                </div>
                            </div>

                            <div class="flex flex-col sm:flex-row gap-3">
                                <a href="{{ route('classes.show', ['class' => $classe->id]) }}"
                                   class="group/btn relative inline-flex items-center px-4 py-2 rounded-xl text-sm font-medium transition-all duration-300 overflow-hidden"
                                   style="background: linear-gradient(135deg, rgba(71, 85, 105, 0.8), rgba(51, 65, 85, 0.8)); border: 1px solid rgba(71, 85, 105, 0.5); color: #e2e8f0;">
                                    <div class="absolute inset-0 opacity-0 group-hover/btn:opacity-100 transition-opacity duration-300" style="background: linear-gradient(135deg, rgba(0, 245, 255, 0.1), rgba(168, 85, 247, 0.1));"></div>
                                    <i class="ph ph-eye mr-2 relative z-10"></i>
                                    <span class="relative z-10">Voir</span>
                                </a>

                                <a href="{{ route('notes.create.bulk', ['classe_id' => $classe->id]) }}"
                                   class="group/btn relative inline-flex items-center px-4 py-2 rounded-xl text-sm font-medium transition-all duration-300 overflow-hidden"
                                   style="background: linear-gradient(135deg, rgba(16, 185, 129, 0.1), rgba(5, 150, 105, 0.1)); border: 1px solid rgba(16, 185, 129, 0.3); color: #10b981;">
                                    <div class="absolute inset-0 opacity-0 group-hover/btn:opacity-100 transition-opacity duration-300" style="background: linear-gradient(135deg, rgba(16, 185, 129, 0.2), rgba(5, 150, 105, 0.2));"></div>
                                    <i class="ph ph-pencil-line mr-2 relative z-10"></i>
                                    <span class="relative z-10">Saisie</span>
                                </a>

                                <button class="group/btn relative inline-flex items-center px-4 py-2 rounded-xl text-sm font-medium transition-all duration-300 overflow-hidden quick-grade-btn"
                                        style="background: linear-gradient(135deg, rgba(168, 85, 247, 0.1), rgba(147, 51, 234, 0.1)); border: 1px solid rgba(168, 85, 247, 0.3); color: #a855f7;"
                                        data-classe-id="{{ $classe->id }}"
                                        data-classe-nom="{{ $classe->nom }}">
                                    <div class="absolute inset-0 opacity-0 group-hover/btn:opacity-100 transition-opacity duration-300" style="background: linear-gradient(135deg, rgba(168, 85, 247, 0.2), rgba(147, 51, 234, 0.2));"></div>
                                    <i class="ph ph-plus-circle mr-2 relative z-10"></i>
                                    <span class="relative z-10">Rapide</span>
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-12">
                <div class="w-16 h-16 rounded-3xl flex items-center justify-center mx-auto mb-4 animate-bounce-subtle" style="background: linear-gradient(135deg, rgba(0, 245, 255, 0.1), rgba(168, 85, 247, 0.1)); border: 1px solid rgba(0, 245, 255, 0.2);">
                    <i class="ph ph-users-three text-3xl" style="color: #64748b;"></i>
                </div>
                <p class="text-lg opacity-70" style="color: #94a3b8;">Aucune classe assignée</p>
                <p class="text-sm opacity-50 mt-1" style="color: #64748b;">Vos classes apparaîtront ici une fois assignées</p>
            </div>
        @endif
    </div>
</div>

<!-- Statistiques des Notes -->
<div class="glass-panel p-6 mb-6 rounded-2xl animate-fadeInUp" style="animation-delay: 0.3s;">
    <h3 class="text-lg font-semibold mb-4 flex items-center font-jakarta" style="color: var(--text-primary)">
        <i class="ph ph-chart-bar mr-2" style="color: var(--accent)"></i>
        Statistiques des Notes
    </h3>

    @if(!empty($notesStats))
        <!-- Chart Visualization -->
        <div class="glass-panel rounded-xl p-4 mb-6" style="background: var(--bg-hover); border: 1px solid var(--border-secondary)">
            <div class="h-64">
                <canvas id="grade-chart"></canvas>
            </div>
        </div>

        <!-- Detailed Statistics -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($notesStats as $classeNom => $stat)
                <div class="glass-panel rounded-xl p-4 hover-lift transition-all duration-300" style="border: 1px solid var(--border-secondary)">
                    <div class="flex items-start justify-between mb-2">
                        <h4 class="font-semibold font-jakarta" style="color: var(--text-primary)">{{ $classeNom }}</h4>
                        <span class="text-xs px-2 py-1 rounded-full" style="color: var(--text-muted); background: var(--bg-tertiary)">{{ $stat['count'] }} notes</span>
                    </div>
                    <div class="flex justify-between items-end mb-3">
                        <div>
                            <p class="text-sm mb-1" style="color: var(--text-muted)">Moyenne</p>
                            <p class="text-2xl font-bold" style="color: {{ $stat['average'] >= 10 ? 'var(--success)' : 'var(--error)' }}">
                                {{ $stat['average'] }}/20
                            </p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm mb-1" style="color: var(--text-muted)">Max/Min</p>
                            <p class="text-lg font-semibold" style="color: var(--text-primary)">
                                {{ $stat['max'] }}/{{ $stat['min'] }}
                            </p>
                        </div>
                    </div>
                    <div class="w-full rounded-full h-2" style="background: var(--bg-tertiary)">
                        <div class="h-2 rounded-full transition-all duration-500" style="width: {{ min(100, ($stat['average'] / 20) * 100) }}%; background: {{ $stat['average'] >= 10 ? 'var(--success)' : 'var(--accent)' }}"></div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="text-center py-8">
            <div class="flex h-12 w-12 items-center justify-center rounded-full mx-auto mb-3" style="background: var(--bg-tertiary); color: var(--text-muted)">
                <i class="ph ph-chart-bar text-xl"></i>
            </div>
            <p class="text-sm" style="color: var(--text-muted)">Aucune statistique de notes disponible</p>
        </div>
    @endif
</div>

<!-- Évaluations Récentes -->
<div class="glass-panel p-6 rounded-2xl animate-fadeInUp" style="animation-delay: 0.4s;">
    <h3 class="text-lg font-semibold mb-4 flex items-center font-jakarta" style="color: var(--text-primary)">
        <i class="ph ph-notebook mr-2" style="color: var(--success)"></i>
        Évaluations Récentes
    </h3>

    @if($mesEvaluations->isNotEmpty())
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr style="border-bottom: 2px solid var(--border-primary)">
                        <th class="py-3 px-4 text-left text-xs font-bold uppercase tracking-wider" style="color: var(--text-tertiary)">Date</th>
                        <th class="py-3 px-4 text-left text-xs font-bold uppercase tracking-wider" style="color: var(--text-tertiary)">Matière</th>
                        <th class="py-3 px-4 text-left text-xs font-bold uppercase tracking-wider" style="color: var(--text-tertiary)">Classe</th>
                        <th class="py-3 px-4 text-left text-xs font-bold uppercase tracking-wider" style="color: var(--text-tertiary)">Type</th>
                        <th class="py-3 px-4 text-right text-xs font-bold uppercase tracking-wider" style="color: var(--text-tertiary)">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($mesEvaluations as $evaluation)
                        <tr style="border-bottom: 1px solid var(--border-secondary)" class="hover-lift transition-all duration-300" style="background: var(--bg-primary)">
                            <td class="py-3 px-4 text-sm font-medium" style="color: var(--text-secondary)">
                                {{ \Carbon\Carbon::parse($evaluation->date_evaluation)->format('d/m/Y') }}
                            </td>
                            <td class="py-3 px-4 text-sm font-semibold" style="color: var(--text-primary)">
                                {{ $evaluation->matiere->nom }}
                            </td>
                            <td class="py-3 px-4 text-sm" style="color: var(--text-secondary)">
                                <span class="px-2 py-1 rounded-lg text-xs font-medium" style="background: var(--bg-tertiary); color: var(--accent)">{{ $evaluation->classe->nom }}</span>
                            </td>
                            <td class="py-3 px-4 text-sm" style="color: var(--text-secondary)">
                                <span class="px-2 py-1 rounded-lg text-xs font-medium" style="background: var(--bg-tertiary); color: var(--text-primary)">{{ $evaluation->type }}</span>
                            </td>
                            <td class="py-3 px-4 text-right">
                                <a href="{{ route('evaluations.show', $evaluation->id) }}"
                                   class="inline-flex items-center gap-1 px-3 py-1 rounded-lg text-xs font-medium hover-lift transition-all duration-300"
                                   style="color: var(--success); background: rgba(16, 185, 129, 0.1)">
                                    <i class="ph ph-eye"></i>
                                    Voir
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="text-center py-8">
            <div class="flex h-12 w-12 items-center justify-center rounded-full mx-auto mb-3" style="background: var(--bg-tertiary); color: var(--text-muted)">
                <i class="ph ph-notebook text-xl"></i>
            </div>
            <p class="text-sm" style="color: var(--text-muted)">Aucune évaluation récente</p>
        </div>
    @endif
</div>

@endsection
