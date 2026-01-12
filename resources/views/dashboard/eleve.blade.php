@extends('layouts.dashboard')

@section('title', 'Dashboard Élève - EduTrack')

@section('page-title')
<style>
    .glass-panel {
    background: rgba(255, 255, 255, 0.06);
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);

    /* BORDER */
    border: 1px solid rgba(255, 255, 255, 0.18);

    /* DEPTH */
    box-shadow:
        inset 0 1px 0 rgba(255,255,255,0.08),
        0 10px 30px rgba(0,0,0,0.15);

    transition: all 0.4s ease;
}

.glass-panel:hover {
    border-color: rgba(255,255,255,0.35);
    box-shadow:
        inset 0 1px 0 rgba(255,255,255,0.12),
        0 20px 40px rgba(0,0,0,0.25);
        outline: 1px solid rgba(99,102,241,0.35); /* blue glow */

}

    </style>
<div class="flex items-center gap-4">
    <div class="w-14 h-14 rounded-2xl glass-panel flex items-center justify-center">
        <i class="ph ph-student text-blue-400 text-2xl"></i>
    </div>
    <div>
        <h1 class="text-2xl font-black tracking-tight">Mon Espace Élève</h1>
        <p class="text-xs uppercase tracking-widest text-slate-500">
            Tableau de bord personnel
        </p>
    </div>
</div>
@endsection

@section('content')
<div class="space-y-10">

<!-- HERO -->
<div class="relative rounded-[3rem] p-10 glass-panel overflow-hidden">
    <div class="absolute -top-20 -right-20 w-72 h-72 bg-blue-600/20 blur-[80px]"></div>
    <div class="absolute -bottom-20 -left-20 w-72 h-72 bg-cyan-500/20 blur-[80px]"></div>

    <div class="relative z-10 flex flex-col lg:flex-row justify-between gap-6">
        <div>
            <h2 class="text-3xl font-black tracking-tight mb-2">
                Bonjour {{ $eleve->prenom }} 👋
            </h2>
            <p class="text-slate-500 text-sm">
                {{ $eleve->classe->nom ?? 'Classe non assignée' }} • {{ $eleve->matricule }}
            </p>
        </div>

        <div class="flex gap-3">
            <a href="{{ route('notes.index') }}"
               class="px-6 py-3 rounded-2xl bg-blue-600 text-white text-xs font-black uppercase tracking-widest shadow-lg shadow-blue-600/30 hover:scale-105 transition">
                Mes Notes
            </a>
            <a href="{{ route('emploi-du-temps.calendar') }}"
               class="px-6 py-3 rounded-2xl glass-panel text-xs font-black uppercase tracking-widest hover:bg-white/20 transition">
                Emploi du temps
            </a>
        </div>
    </div>
</div>

<!-- STATS -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

@php
$statsCards = [
 ['label'=>'Moyenne Générale','value'=>$stats['moyenne_generale'].' /20','percent'=>($stats['moyenne_generale']/20)*100,'icon'=>'ph-trend-up','color'=>'blue'],
 ['label'=>'Absences','value'=>$stats['total_absences'],'percent'=>min($stats['total_absences']*10,100),'icon'=>'ph-calendar-x','color'=>'orange'],
 ['label'=>'Non justifiées','value'=>$stats['absences_non_justifiees'],'percent'=>100,'icon'=>'ph-warning','color'=>'red'],
 ['label'=>'Évaluations','value'=>$stats['evaluations_a_venir'] ?? 0,'percent'=>100,'icon'=>'ph-clipboard-text','color'=>'purple'],
];
@endphp

@foreach($statsCards as $card)
<div class="group relative p-8 rounded-[2.5rem] glass-panel hover:-translate-y-2 transition-all duration-500">
    <div class="absolute -top-10 -right-10 w-32 h-32 bg-{{ $card['color'] }}-600/20 blur-[50px] opacity-0 group-hover:opacity-100 transition"></div>

    <div class="flex items-center justify-between mb-6">
        <div class="w-12 h-12 rounded-xl bg-white/10 flex items-center justify-center">
            <i class="ph {{ $card['icon'] }} text-{{ $card['color'] }}-400 text-xl"></i>
        </div>
    </div>

    <p class="text-[9px] font-black uppercase tracking-[0.35em] text-slate-500 mb-2">
        {{ $card['label'] }}
    </p>

    <p class="text-3xl font-black tracking-tight mb-4">
        {{ $card['value'] }}
    </p>

    <!-- progress -->
    <div class="w-full h-1.5 bg-white/10 rounded-full overflow-hidden">
        <div class="h-full bg-{{ $card['color'] }}-500 rounded-full transition-all duration-700"
             style="width: {{ $card['percent'] }}%"></div>
    </div>
</div>
@endforeach
</div>

<!-- NOTES & ABSENCES -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

<!-- NOTES -->
<div class="glass-panel rounded-[3rem] p-10">
    <div class="flex justify-between mb-8">
        <h3 class="text-xl font-black">Mes Notes</h3>
        <a href="{{ route('bulletins.index') }}" class="text-xs font-black text-blue-500 uppercase">
            Voir tout →
        </a>
    </div>

    @forelse($mesNotes as $note)
    <div class="p-4 mb-4 rounded-2xl bg-white/5 hover:bg-white/10 transition">
        <div class="flex justify-between">
            <div>
                <p class="font-bold">{{ $note->evaluation->matiere->nom }}</p>
                <p class="text-xs text-slate-500">{{ $note->evaluation->type }}</p>
            </div>
            <span class="text-2xl font-black text-blue-400">
                {{ $note->note }}/20
            </span>
        </div>
    </div>
    @empty
    <p class="text-slate-500 text-center py-10">Aucune note</p>
    @endforelse
</div>

<!-- ABSENCES -->
<div class="glass-panel rounded-[3rem] p-10">
    <div class="flex justify-between mb-8">
        <h3 class="text-xl font-black">Mes Absences</h3>
        <a href="{{ route('absences.index') }}" class="text-xs font-black text-orange-500 uppercase">
            Gérer →
        </a>
    </div>

    @forelse($mesAbsences->take(4) as $absence)
    <div class="p-4 mb-4 rounded-2xl border
        {{ $absence->est_justifie ? 'border-green-500/30 bg-green-500/5' : 'border-red-500/30 bg-red-500/5' }}">
        <p class="font-bold">{{ \Carbon\Carbon::parse($absence->date_absence)->format('d/m/Y') }}</p>
        <p class="text-xs text-slate-500">{{ $absence->type }} • {{ $absence->periode }}</p>
    </div>
    @empty
    <p class="text-green-500 text-center py-10 font-bold">
        🎉 Aucune absence
    </p>
    @endforelse
</div>

</div>
</div>
@endsection
