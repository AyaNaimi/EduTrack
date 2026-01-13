@extends('layouts.dashboard')

@section('page-title', 'Ajouter une spécialité')

@section('content')
<div class="space-y-6 animate-fadeInUp">
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-emphasis">Ajouter une spécialité</h1>
            <p class="mt-1 text-sm" style="color: var(--text-muted)">Créer une nouvelle spécialité</p>
        </div>
        <a href="{{ route('specialites.index') }}" class="btn-secondary inline-flex items-center px-4 py-2 rounded-xl text-sm font-medium hover-lift transition-all duration-300">
            <i class="ph ph-arrow-left mr-2"></i>
            Retour à la liste
        </a>
    </div>

    <div class="glass-panel rounded-3xl p-6 sm:p-8 animate-fadeInUp" style="animation-delay: 0.2s">
        <form method="POST" action="{{ route('specialites.store') }}" class="space-y-6">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div class="space-y-2">
                    <label for="code" class="block text-sm font-semibold" style="color: var(--text-primary)">Code *</label>
                    <div class="relative">
                        <input
                            type="text"
                            name="code"
                            id="code"
                            value="{{ old('code') }}"
                            class="block w-full rounded-xl px-4 py-3 text-sm font-medium focus:outline-none focus:ring-2 transition-all duration-300 hover-lift"
                            style="background: var(--input-bg); border: 1px solid var(--input-border); color: var(--text-primary)"
                            required
                            maxlength="10"
                            placeholder="Entrez le code..."
                        >
                        <div class="absolute inset-y-0 right-0 flex items-center pr-3">
                            <i class="ph ph-hash text-sm" style="color: var(--text-muted)"></i>
                        </div>
                    </div>
                    @error('code')
                        <p class="mt-1 text-sm flex items-center gap-1" style="color: var(--error)">
                            <i class="ph ph-warning"></i>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div class="space-y-2">
                    <label for="libelle" class="block text-sm font-semibold" style="color: var(--text-primary)">Libellé *</label>
                    <div class="relative">
                        <input
                            type="text"
                            name="libelle"
                            id="libelle"
                            value="{{ old('libelle') }}"
                            class="block w-full rounded-xl px-4 py-3 text-sm font-medium focus:outline-none focus:ring-2 transition-all duration-300 hover-lift"
                            style="background: var(--input-bg); border: 1px solid var(--input-border); color: var(--text-primary)"
                            required
                            maxlength="100"
                            placeholder="Entrez le libellé..."
                        >
                        <div class="absolute inset-y-0 right-0 flex items-center pr-3">
                            <i class="ph ph-book text-sm" style="color: var(--text-muted)"></i>
                        </div>
                    </div>
                    @error('libelle')
                        <p class="mt-1 text-sm flex items-center gap-1" style="color: var(--error)">
                            <i class="ph ph-warning"></i>
                            {{ $message }}
                        </p>
                    @enderror
                </div>
            </div>

            <div class="space-y-2">
                <label for="description" class="block text-sm font-semibold" style="color: var(--text-primary)">Description</label>
                <div class="relative">
                    <textarea
                        name="description"
                        id="description"
                        rows="4"
                        class="block w-full rounded-xl px-4 py-3 text-sm font-medium focus:outline-none focus:ring-2 transition-all duration-300 hover-lift resize-none"
                        style="background: var(--input-bg); border: 1px solid var(--input-border); color: var(--text-primary)"
                        maxlength="255"
                        placeholder="Entrez une description optionnelle..."
                    >{{ old('description') }}</textarea>
                    <div class="absolute top-3 right-3">
                        <i class="ph ph-text-align-left text-sm" style="color: var(--text-muted)"></i>
                    </div>
                </div>
                @error('description')
                    <p class="mt-1 text-sm flex items-center gap-1" style="color: var(--error)">
                        <i class="ph ph-warning"></i>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <div class="flex flex-col sm:flex-row justify-end gap-3 pt-4 border-t" style="border-color: var(--border-secondary)">
                <a href="{{ route('specialites.index') }}" class="btn-secondary px-6 py-2 rounded-xl text-sm font-medium hover-lift transition-all duration-300">
                    <i class="ph ph-x mr-2"></i>
                    Annuler
                </a>
                <button type="submit" class="btn-primary px-6 py-2 rounded-xl text-sm font-medium hover-lift transition-all duration-300">
                    <i class="ph ph-plus mr-2"></i>
                    Créer la spécialité
                </button>
            </div>
        </form>
    </div>
</div>
@endsection