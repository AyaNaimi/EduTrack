@extends('layouts.dashboard')

@section('title', 'Dashboard Parent - EduTrack')

@section('page-title')
<div class="flex items-center gap-3">
    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center shadow-lg shadow-indigo-500/30">
        <i class="ph ph-users text-white text-xl"></i>
    </div>
    Espace Parent
</div>
@endsection

@section('content')
<!-- Welcome Banner -->
<div class="relative overflow-hidden bg-gradient-to-r from-indigo-600 to-purple-500 rounded-2xl p-6 mb-6 text-white">
    <div class="relative z-10">
        <h2 class="text-2xl font-bold mb-2">Bienvenue, {{ auth()->user()->name }} !</h2>
        <p class="text-white/80 mb-4">Suivez la scolarité de vos enfants</p>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('messages.create') }}" class="inline-flex items-center px-4 py-2 bg-white/20 hover:bg-white/30 rounded-lg backdrop-blur-sm transition-colors">
                <i class="ph ph-chat-circle mr-2"></i> Envoyer un message
            </a>
        </div>
    </div>
</div>

<!-- Mes Enfants -->
@foreach($enfantsStats as $stat)
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 mb-6">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h3 class="text-xl font-bold text-slate-900">{{ $stat['eleve']->prenom }} {{ $stat['eleve']->nom }}</h3>
                <p class="text-sm text-slate-600">{{ $stat['eleve']->classe->nom ?? 'Non assigné' }} - Matricule: {{ $stat['eleve']->matricule }}</p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('eleves.show', $stat['eleve']->id) }}" class="px-4 py-2 bg-primary-50 text-primary-600 rounded-lg hover:bg-primary-100 transition-colors">
                    Voir Détails
                </a>
            </div>
        </div>

        <!-- Stats de l'enfant -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
            <div class="p-4 bg-gradient-to-br from-green-50 to-emerald-50 rounded-xl border border-green-100">
                <p class="text-sm text-slate-600 mb-1">Moyenne Générale</p>
                <p class="text-3xl font-bold text-green-700">{{ $stat['moyenne'] }}/20</p>
            </div>

            <div class="p-4 bg-gradient-to-br from-orange-50 to-amber-50 rounded-xl border border-orange-100">
                <p class="text-sm text-slate-600 mb-1">Total Absences</p>
                <p class="text-3xl font-bold text-orange-700">{{ $stat['absences'] }}</p>
            </div>

            <div class="p-4 bg-gradient-to-br from-red-50 to-rose-50 rounded-xl border border-red-100">
                <p class="text-sm text-slate-600 mb-1">Non Justifiées</p>
                <p class="text-3xl font-bold text-red-700">{{ $stat['absences_non_justifiees'] }}</p>
            </div>
        </div>

        <!-- Notes récentes -->
        <div class="mb-4">
            <h4 class="font-semibold text-slate-900 mb-3 flex items-center">
                <i class="ph ph-notebook mr-2 text-primary-500"></i> Notes Récentes
            </h4>
            @php
                $notesRecentes = $stat['eleve']->notes()->with('evaluation.matiere')->orderBy('created_at', 'desc')->limit(5)->get();
            @endphp
            @if($notesRecentes->isNotEmpty())
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                    @foreach($notesRecentes as $note)
                        <div class="p-3 border border-slate-200 rounded-lg hover:bg-slate-50">
                            <div class="flex items-center justify-between">
                                <p class="text-sm font-medium text-slate-900">{{ $note->evaluation->matiere->nom }}</p>
                                <span class="text-lg font-bold
                                    @if($note->note >= 16) text-green-600
                                    @elseif($note->note >= 12) text-blue-600
                                    @elseif($note->note >= 10) text-orange-600
                                    @else text-red-600
                                    @endif">
                                    {{ $note->note }}/20
                                </span>
                            </div>
                            <p class="text-xs text-slate-500 mt-1">{{ \Carbon\Carbon::parse($note->created_at)->format('d/m/Y') }}</p>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-sm text-slate-500 text-center py-4">Aucune note récente</p>
            @endif
        </div>

        <!-- Absences récentes -->
        <div>
            <h4 class="font-semibold text-slate-900 mb-3 flex items-center">
                <i class="ph ph-calendar-x mr-2 text-orange-500"></i> Absences Récentes
            </h4>
            @php
                $absencesRecentes = $stat['eleve']->absences()->orderBy('date_absence', 'desc')->limit(3)->get();
            @endphp
            @if($absencesRecentes->isNotEmpty())
                <div class="space-y-2">
                    @foreach($absencesRecentes as $absence)
                        <div class="flex items-center justify-between p-3 border border-slate-200 rounded-lg hover:bg-slate-50">
                            <div>
                                <p class="text-sm font-medium text-slate-900">{{ \Carbon\Carbon::parse($absence->date_absence)->format('d/m/Y') }}</p>
                                <p class="text-xs text-slate-600">{{ $absence->type }} - {{ $absence->periode }}</p>
                            </div>
                            <span class="px-2 py-1 rounded-full text-xs font-medium
                                {{ $absence->est_justifie ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                {{ $absence->est_justifie ? 'Justifiée' : 'Non justifiée' }}
                            </span>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-sm text-slate-500 text-center py-4">Aucune absence récente</p>
            @endif
        </div>
    </div>
@endforeach
@endsection
