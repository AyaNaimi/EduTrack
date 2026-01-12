@extends('layouts.dashboard')

@section('page-title', 'Emploi du Temps - Vue Calendrier')

@section('content')
<div class="space-y-6">
    <!-- Header with filters -->
    <div class="flex flex-col lg:flex-row lg:justify-between lg:items-center gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Emploi du Temps</h1>
            <p class="mt-1 text-sm text-gray-500">Vue hebdomadaire - {{ $seancesParJour->count() }} jours programmés</p>
        </div>
        
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('emploi-du-temps.index', ['view' => 'list', 'annee_scolaire_id' => $anneeId, 'classe_id' => $classeId]) }}"
                class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                <svg class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 6.75h12M8.25 12h12m-12 5.25h12M3.75 6.75h.007v.008H3.75V6.75zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zM3.75 12h.007v.008H3.75V12zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm-.375 5.25h.007v.008H3.75v-.008zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                </svg>
                Liste
            </a>
            <a href="{{ route('emploi-du-temps.create') }}"
                class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700">
                <svg class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                Ajouter séance
            </a>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white shadow rounded-lg p-4">
        <form method="GET" action="{{ route('emploi-du-temps.calendar') }}" class="flex flex-wrap gap-4 items-end">
            <input type="hidden" name="view" value="calendar">
            
            <div>
                <label for="annee_scolaire_id" class="block text-sm font-medium text-gray-700 mb-1">Année Scolaire</label>
                <select name="annee_scolaire_id" id="annee_scolaire_id" 
                    class="rounded-lg border-gray-300 border bg-gray-50 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="">Toutes les années</option>
                    @foreach(\App\Models\AnneeScolaire::all() as $annee)
                        <option value="{{ $annee->id }}" {{ $anneeId == $annee->id ? 'selected' : '' }}>
                            {{ $annee->intitule }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            <div>
                <label for="classe_id" class="block text-sm font-medium text-gray-700 mb-1">Classe</label>
                <select name="classe_id" id="classe_id" 
                    class="rounded-lg border-gray-300 border bg-gray-50 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="">Toutes les classes</option>
                    @foreach(\App\Models\Classe::with('specialite')->get() as $classe)
                        <option value="{{ $classe->id }}" {{ $classeId == $classe->id ? 'selected' : '' }}>
                            {{ $classe->nom }} @if($classe->specialite)({{ $classe->specialite->libelle }})@endif
                        </option>
                    @endforeach
                </select>
            </div>
            
            <button type="submit" 
                class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                <svg class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                </svg>
                Filtrer
            </button>
        </form>
    </div>

    <!-- Calendar Grid -->
    @php
        $jours = ['lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi'];
        $periodeLabels = [
            '08:00-09:00', '09:00-10:00', '10:00-11:00', '11:00-12:00',
            '14:00-15:00', '15:00-16:00', '16:00-17:00', '17:00-18:00'
        ];
    @endphp

    <div class="bg-white shadow rounded-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-24">
                            Séance
                        </th>
                        @foreach($jours as $jour)
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider capitalize">
                            {{ $jour }}
                        </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @for($i = 1; $i <= 8; $i++)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">N°{{ $i }}</div>
                            <div class="text-xs text-gray-500">{{ $periodeLabels[$i-1] }}</div>
                        </td>
                        @foreach($jours as $jour)
                        <td class="px-2 py-2 align-top">
                            @php
                                $seance = null;
                                foreach($seancesParJour->get($jour, []) as $s) {
                                    if ($s->numero_seance == $i) {
                                        $seance = $s;
                                        break;
                                    }
                                }
                            @endphp
                            @if($seance)
                            <div class="bg-indigo-50 border border-indigo-200 rounded-lg p-2 text-sm hover:bg-indigo-100 transition-colors">
                                <div class="font-medium text-indigo-900">{{ $seance->matiere->libelle }}</div>
                                <div class="text-xs text-indigo-700 mt-1">
                                    {{ $seance->professeur->user->name }}
                                </div>
                                @if($seance->salle)
                                <div class="text-xs text-indigo-600 mt-1">
                                    📍 {{ $seance->salle }}
                                </div>
                                @endif
                                <div class="mt-2 flex gap-1">
                                    <a href="{{ route('emploi-du-temps.edit', $seance->id) }}" 
                                        class="text-xs text-indigo-600 hover:text-indigo-900">
                                        Modifier
                                    </a>
                                </div>
                            </div>
                            @else
                            <div class="h-full min-h-[60px]"></div>
                            @endif
                        </td>
                        @endforeach
                    </tr>
                    @endfor
                </tbody>
            </table>
        </div>
    </div>

    <!-- Summary Stats -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        @foreach($jours as $jour)
        <div class="bg-white shadow rounded-lg p-4">
            <div class="text-sm font-medium text-gray-500 capitalize">{{ $jour }}</div>
            <div class="text-2xl font-bold text-gray-900 mt-1">
                {{ $seancesParJour->get($jour, collect())->count() }} séance(s)
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
