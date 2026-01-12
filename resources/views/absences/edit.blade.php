@extends('layouts.dashboard')

@section('page-title', 'Modifier une absence')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white shadow rounded-lg p-6">
        <div class="mb-6">
            <h2 class="text-xl font-bold text-gray-900">Modifier l'Absence</h2>
            <p class="mt-1 text-sm text-gray-500">Modifier les détails de l'absence.</p>
        </div>

        <form action="{{ route('absences.update', $absence->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 gap-6">
                <!-- Élève -->
                <div>
                    <label for="eleve_id" class="block text-sm font-medium text-gray-700">Élève</label>
                    <select name="eleve_id" id="eleve_id" required
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                    >
                        <option value="">Sélectionner un élève</option>
                        @foreach($eleves as $eleve)
                            <option value="{{ $eleve->id }}" {{ old('eleve_id', $absence->eleve_id) == $eleve->id ? 'selected' : '' }}>
                                {{ $eleve->nom }} {{ $eleve->prenom }}
                            </option>
                        @endforeach
                    </select>
                    @error('eleve_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Séance -->
                <div>
                    <label for="seance_id" class="block text-sm font-medium text-gray-700">Séance / Cours</label>
                    <select name="seance_id" id="seance_id" required
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                    >
                        <option value="">Sélectionner une séance</option>
                        @foreach($seances as $seance)
                            <option value="{{ $seance->id }}" {{ old('seance_id', $absence->seance_id) == $seance->id ? 'selected' : '' }}>
                                {{ $seance->matiere->libelle ?? 'Matière inconnue' }} - {{ $seance->classe->nom ?? 'Classe inconnue' }}
                            </option>
                        @endforeach
                    </select>
                    @error('seance_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Date -->
                <div>
                    <label for="date_absence" class="block text-sm font-medium text-gray-700">Date</label>
                    <input type="date" name="date_absence" id="date_absence" value="{{ old('date_absence', $absence->date_absence->format('Y-m-d')) }}" required
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                    >
                    @error('date_absence')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-2 gap-6">
                    <!-- Type -->
                    <div>
                        <label for="type" class="block text-sm font-medium text-gray-700">Type</label>
                        <select name="type" id="type" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                        >
                            <option value="absence" {{ old('type', $absence->type) == 'absence' ? 'selected' : '' }}>Absence</option>
                            <option value="retard" {{ old('type', $absence->type) == 'retard' ? 'selected' : '' }}>Retard</option>
                        </select>
                        @error('type')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Durée -->
                    <div>
                        <label for="duree_minutes" class="block text-sm font-medium text-gray-700">Durée (minutes)</label>
                        <input type="number" name="duree_minutes" id="duree_minutes" value="{{ old('duree_minutes', $absence->duree_minutes) }}" min="1" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                        >
                        @error('duree_minutes')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Justifiée -->
                <div class="flex items-start">
                    <div class="flex items-center h-5">
                        <input id="justifiee" name="justifiee" type="checkbox" value="1" {{ old('justifiee', $absence->justifiee) ? 'checked' : '' }}
                            class="focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300 rounded"
                        >
                    </div>
                    <div class="ml-3 text-sm">
                        <label for="justifiee" class="font-medium text-gray-700">Absence justifiée ?</label>
                        <p class="text-gray-500">Cochez si l'élève a fourni un justificatif.</p>
                    </div>
                </div>

                <!-- Commentaire -->
                <div>
                    <label for="commentaire" class="block text-sm font-medium text-gray-700">Commentaire</label>
                    <textarea name="commentaire" id="commentaire" rows="3"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                    >{{ old('commentaire', $absence->commentaire) }}</textarea>
                    @error('commentaire')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex justify-end">
                    <a href="{{ route('absences.index') }}" class="bg-white py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 mr-3">
                        Annuler
                    </a>
                    <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        Mettre à jour
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection                        <p class="text-gray-500">Cochez si l'élève a fourni un justificatif.</p>
                    </div>
                </div>

                <!-- Commentaire -->
                <div>
                    <label for="commentaire" class="block text-sm font-medium text-gray-700">Commentaire / Motif</label>
                    <textarea name="commentaire" id="commentaire" rows="3"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                    >{{ old('commentaire', $absence->commentaire) }}</textarea>
                    @error('commentaire')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="mt-6 flex justify-end space-x-3">
                <a href="{{ route('absences.index') }}" class="inline-flex justify-center py-2 px-4 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    Annuler
                </a>
                <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    Mettre à jour
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
