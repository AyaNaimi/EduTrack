@extends('layouts.dashboard')

@section('page-title', 'Modifier le Bulletin')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="md:flex md:items-center md:justify-between mb-6">
        <div class="min-w-0 flex-1">
            <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:truncate sm:text-3xl sm:tracking-tight">
                Modifier le Bulletin
            </h2>
        </div>
        <div class="mt-4 flex md:ml-4 md:mt-0">
            <a href="{{ route('bulletins.index') }}" class="inline-flex items-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">
                Retour
            </a>
        </div>
    </div>

    <div class="bg-white shadow sm:rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <form action="{{ route('bulletins.update', $bulletin) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-6">
                    <!-- Élève -->
                    <div class="sm:col-span-3">
                        <label for="eleve_id" class="block text-sm font-medium leading-6 text-gray-900">Élève *</label>
                        <div class="mt-2">
                            <select id="eleve_id" name="eleve_id" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                                <option value="">Sélectionnez un élève</option>
                                @foreach($eleves as $eleve)
                                    <option value="{{ $eleve->id }}" {{ old('eleve_id', $bulletin->eleve_id) == $eleve->id ? 'selected' : '' }}>
                                        {{ $eleve->user->name }} ({{ $eleve->classe->nom }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        @error('eleve_id')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Année Scolaire -->
                    <div class="sm:col-span-3">
                        <label for="annee_scolaire_id" class="block text-sm font-medium leading-6 text-gray-900">Année Scolaire *</label>
                        <div class="mt-2">
                            <select id="annee_scolaire_id" name="annee_scolaire_id" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                                @foreach($anneeScolaires as $annee)
                                    <option value="{{ $annee->id }}" {{ old('annee_scolaire_id', $bulletin->annee_scolaire_id) == $annee->id ? 'selected' : '' }}>
                                        {{ $annee->libelle }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        @error('annee_scolaire_id')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Période -->
                    <div class="sm:col-span-3">
                        <label for="periode" class="block text-sm font-medium leading-6 text-gray-900">Période *</label>
                        <div class="mt-2">
                            <select id="periode" name="periode" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                                <option value="semestre1" {{ old('periode', $bulletin->periode) == 'semestre1' ? 'selected' : '' }}>Semestre 1</option>
                                <option value="semestre2" {{ old('periode', $bulletin->periode) == 'semestre2' ? 'selected' : '' }}>Semestre 2</option>
                                <option value="trimestre1" {{ old('periode', $bulletin->periode) == 'trimestre1' ? 'selected' : '' }}>Trimestre 1</option>
                                <option value="trimestre2" {{ old('periode', $bulletin->periode) == 'trimestre2' ? 'selected' : '' }}>Trimestre 2</option>
                                <option value="trimestre3" {{ old('periode', $bulletin->periode) == 'trimestre3' ? 'selected' : '' }}>Trimestre 3</option>
                                <option value="annuel" {{ old('periode', $bulletin->periode) == 'annuel' ? 'selected' : '' }}>Annuel</option>
                            </select>
                        </div>
                        @error('periode')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Moyenne Générale -->
                    <div class="sm:col-span-3">
                        <label for="moyenne_generale" class="block text-sm font-medium leading-6 text-gray-900">Moyenne Générale *</label>
                        <div class="mt-2">
                            <input type="number" step="0.01" min="0" max="20" name="moyenne_generale" id="moyenne_generale" value="{{ old('moyenne_generale', $bulletin->moyenne_generale) }}" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                        </div>
                        @error('moyenne_generale')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Rang -->
                    <div class="sm:col-span-2">
                        <label for="rang" class="block text-sm font-medium leading-6 text-gray-900">Rang</label>
                        <div class="mt-2">
                            <input type="number" min="1" name="rang" id="rang" value="{{ old('rang', $bulletin->rang) }}" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                        </div>
                    </div>

                    <!-- Total Élèves -->
                    <div class="sm:col-span-2">
                        <label for="total_eleves" class="block text-sm font-medium leading-6 text-gray-900">Total Élèves</label>
                        <div class="mt-2">
                            <input type="number" min="1" name="total_eleves" id="total_eleves" value="{{ old('total_eleves', $bulletin->total_eleves) }}" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                        </div>
                        @error('total_eleves')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Total Absences -->
                    <div class="sm:col-span-2">
                        <label for="total_absences" class="block text-sm font-medium leading-6 text-gray-900">Total Absences</label>
                        <div class="mt-2">
                            <input type="number" min="0" name="total_absences" id="total_absences" value="{{ old('total_absences', $bulletin->total_absences) }}" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                        </div>
                        @error('total_absences')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Total Retards -->
                    <div class="sm:col-span-2">
                        <label for="total_retards" class="block text-sm font-medium leading-6 text-gray-900">Total Retards</label>
                        <div class="mt-2">
                            <input type="number" min="0" name="total_retards" id="total_retards" value="{{ old('total_retards', $bulletin->total_retards) }}" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                        </div>
                        @error('total_retards')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Décision -->
                    <div class="sm:col-span-6">
                        <label for="decision" class="block text-sm font-medium leading-6 text-gray-900">Décision du Conseil</label>
                        <div class="mt-2">
                            <input type="text" name="decision" id="decision" value="{{ old('decision', $bulletin->decision) }}" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" placeholder="Ex: Admis en classe supérieure">
                        </div>
                        @error('decision')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Appréciation -->
                    <div class="sm:col-span-6">
                        <label for="appreciation" class="block text-sm font-medium leading-6 text-gray-900">Appréciation Générale</label>
                        <div class="mt-2">
                            <textarea id="appreciation" name="appreciation" rows="3" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">{{ old('appreciation', $bulletin->appreciation) }}</textarea>
                        </div>
                        @error('appreciation')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="mt-6 flex items-center justify-end gap-x-6">
                    <a href="{{ route('bulletins.index') }}" class="text-sm font-semibold leading-6 text-gray-900">Annuler</a>
                    <button type="submit" class="rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">Mettre à jour</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
