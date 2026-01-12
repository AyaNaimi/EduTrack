<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Saisie des notes : ') }} {{ $evaluation->titre }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow overflow-hidden sm:rounded-lg">
                <div class="px-4 py-5 sm:px-6">
                    <h3 class="text-lg leading-6 font-medium text-gray-900">
                        {{ $evaluation->matiere->nom }} - {{ $evaluation->classe->nom }}
                    </h3>
                    <p class="mt-1 max-w-2xl text-sm text-gray-500">
                        Note maximale : {{ $evaluation->max_note }} | Coefficient : {{ $evaluation->coefficient }}
                    </p>
                </div>
                
                <form action="{{ route('evaluations.store-notes', $evaluation) }}" method="POST">
                    @csrf
                    <div class="border-t border-gray-200">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Élève
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Note (sur {{ $evaluation->max_note }})
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Appréciation
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($evaluation->classe->eleves as $eleve)
                                    @php
                                        $note = $evaluation->notes->where('eleve_id', $eleve->id)->first();
                                        $valeurNote = old('notes.'.$eleve->id, $note ? $note->note : '');
                                        $valeurCommentaire = old('commentaires.'.$eleve->id, $note ? $note->commentaire : '');
                                    @endphp
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                            {{ $eleve->nom }} {{ $eleve->prenom }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            <input type="number" step="0.01" min="0" max="{{ $evaluation->max_note }}" 
                                                   name="notes[{{ $eleve->id }}]" 
                                                   value="{{ $valeurNote }}"
                                                   class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm border-gray-300 rounded-md">
                                            @error('notes.'.$eleve->id)
                                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                            @enderror
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            <input type="text" name="commentaires[{{ $eleve->id }}]" 
                                                   value="{{ $valeurCommentaire }}"
                                                   class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm border-gray-300 rounded-md">
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="px-4 py-3 bg-gray-50 text-right sm:px-6">
                        <a href="{{ route('evaluations.show', $evaluation) }}" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 mr-3">
                            Annuler
                        </a>
                        <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            Enregistrer les notes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
