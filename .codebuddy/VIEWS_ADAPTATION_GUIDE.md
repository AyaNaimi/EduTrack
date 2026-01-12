# 🎨 Guide d'Adaptation des Vues selon les Rôles

## 🎯 Principe

Chaque vue doit s'adapter dynamiquement selon les **permissions** de l'utilisateur connecté :
- **Afficher** les fonctionnalités accessibles
- **Masquer** les boutons/actions non autorisés
- **Indiquer** le mode consultation seule si applicable

---

## 🧩 Composants Blade Créés

### 1. `<x-permissions.action-button>`
Affiche un bouton uniquement si l'utilisateur a la permission

```blade
<x-permissions.action-button 
    permission="create-notes" 
    href="{{ route('notes.create') }}"
    icon="ph-plus"
    color="primary">
    Ajouter une note
</x-permissions.action-button>
```

### 2. `<x-permissions.table-actions>`
Actions de tableau adaptatives (Voir/Modifier/Supprimer)

```blade
<x-permissions.table-actions
    :viewRoute="route('eleves.show', $eleve->id)"
    :editRoute="route('eleves.edit', $eleve->id)"
    :deleteRoute="route('eleves.destroy', $eleve->id)"
    editPermission="edit-eleves"
    deletePermission="delete-eleves"
/>
```

### 3. `<x-permissions.readonly-badge>`
Badge "Consultation seule" pour les utilisateurs sans droits d'édition

```blade
<x-permissions.readonly-badge :show="!auth()->user()->can('edit-absences')" />
```

---

## 📋 Exemples d'Adaptation par Module

### 🎓 **Module Absences**

#### Pour Élève (Consultation uniquement)
```blade
@extends('layouts.dashboard')

@section('content')
<div class="bg-white rounded-2xl shadow-sm p-6">
    <div class="flex items-center justify-between mb-6">
        <div class="flex items-center gap-3">
            <h2 class="text-2xl font-bold text-slate-900">Mes Absences</h2>
            <x-permissions.readonly-badge :show="!auth()->user()->can('create-absences')" />
        </div>
    </div>

    {{-- Liste des absences (lecture seule pour l'élève) --}}
    <div class="space-y-3">
        @foreach($absences as $absence)
            <div class="p-4 border border-slate-200 rounded-lg">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="font-medium">{{ $absence->date_absence->format('d/m/Y') }}</p>
                        <p class="text-sm text-slate-600">{{ $absence->type }} - {{ $absence->periode }}</p>
                    </div>
                    <span class="px-3 py-1 rounded-full text-sm 
                        {{ $absence->est_justifie ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                        {{ $absence->est_justifie ? 'Justifiée' : 'Non justifiée' }}
                    </span>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
```

#### Pour Professeur (Peut créer/modifier)
```blade
@extends('layouts.dashboard')

@section('content')
<div class="bg-white rounded-2xl shadow-sm p-6">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-slate-900">Gestion des Absences</h2>
        
        {{-- Bouton visible uniquement si permission create-absences --}}
        <x-permissions.action-button 
            permission="create-absences" 
            href="{{ route('absences.create') }}"
            icon="ph-plus"
            color="primary">
            Marquer une absence
        </x-permissions.action-button>
    </div>

    {{-- Tableau avec actions conditionnelles --}}
    <table class="w-full">
        <thead>
            <tr class="border-b">
                <th class="text-left py-3 px-4">Élève</th>
                <th class="text-left py-3 px-4">Date</th>
                <th class="text-left py-3 px-4">Type</th>
                <th class="text-left py-3 px-4">Statut</th>
                <th class="text-right py-3 px-4">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($absences as $absence)
                <tr class="border-b hover:bg-slate-50">
                    <td class="py-3 px-4">{{ $absence->eleve->nom_complet }}</td>
                    <td class="py-3 px-4">{{ $absence->date_absence->format('d/m/Y') }}</td>
                    <td class="py-3 px-4">{{ $absence->type }}</td>
                    <td class="py-3 px-4">
                        <span class="px-2 py-1 rounded-full text-xs 
                            {{ $absence->est_justifie ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                            {{ $absence->est_justifie ? 'Justifiée' : 'Non justifiée' }}
                        </span>
                    </td>
                    <td class="py-3 px-4">
                        <x-permissions.table-actions
                            :viewRoute="route('absences.show', $absence->id)"
                            :editRoute="route('absences.edit', $absence->id)"
                            :deleteRoute="route('absences.destroy', $absence->id)"
                            editPermission="edit-absences"
                            deletePermission="delete-absences"
                        />
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
```

---

### 📝 **Module Notes**

#### Pour Élève (Consultation uniquement)
```blade
@extends('layouts.dashboard')

@section('content')
<div class="bg-white rounded-2xl shadow-sm p-6">
    <div class="flex items-center justify-between mb-6">
        <div class="flex items-center gap-3">
            <h2 class="text-2xl font-bold text-slate-900">Mes Notes</h2>
            <x-permissions.readonly-badge :show="true" />
        </div>
        <div class="text-right">
            <p class="text-sm text-slate-600">Moyenne générale</p>
            <p class="text-3xl font-bold text-primary-600">{{ $moyenneGenerale }}/20</p>
        </div>
    </div>

    {{-- Groupement par matière --}}
    @foreach($notesParMatiere as $matiere => $notes)
        <div class="mb-6">
            <h3 class="font-semibold text-lg text-slate-900 mb-3">{{ $matiere }}</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
                @foreach($notes as $note)
                    <div class="p-4 border border-slate-200 rounded-lg">
                        <div class="flex justify-between items-start mb-2">
                            <span class="text-sm text-slate-600">{{ $note->evaluation->type }}</span>
                            <span class="text-2xl font-bold 
                                @if($note->note >= 16) text-green-600
                                @elseif($note->note >= 12) text-blue-600
                                @elseif($note->note >= 10) text-orange-600
                                @else text-red-600
                                @endif">
                                {{ $note->note }}/20
                            </span>
                        </div>
                        <p class="text-xs text-slate-500">{{ $note->created_at->format('d/m/Y') }}</p>
                        @if($note->commentaire)
                            <p class="text-sm text-slate-700 mt-2 italic">{{ $note->commentaire }}</p>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    @endforeach
</div>
@endsection
```

#### Pour Professeur (Peut créer/modifier)
```blade
@extends('layouts.dashboard')

@section('content')
<div class="bg-white rounded-2xl shadow-sm p-6">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-slate-900">Gestion des Notes</h2>
        
        <div class="flex gap-2">
            <x-permissions.action-button 
                permission="create-evaluations" 
                href="{{ route('evaluations.create') }}"
                icon="ph-notebook-plus"
                color="primary">
                Nouvelle Évaluation
            </x-permissions.action-button>
        </div>
    </div>

    {{-- Liste des évaluations avec possibilité de saisir les notes --}}
    <div class="space-y-4">
        @foreach($evaluations as $evaluation)
            <div class="p-4 border border-slate-200 rounded-lg hover:border-primary-500 transition-colors">
                <div class="flex justify-between items-center">
                    <div>
                        <h3 class="font-semibold text-slate-900">{{ $evaluation->matiere->nom }}</h3>
                        <p class="text-sm text-slate-600">
                            {{ $evaluation->classe->nom }} - {{ $evaluation->type }}
                            - {{ $evaluation->date_evaluation->format('d/m/Y') }}
                        </p>
                    </div>
                    <div class="flex gap-2">
                        <x-permissions.action-button 
                            permission="create-notes" 
                            href="{{ route('evaluations.saisir-notes', $evaluation->id) }}"
                            icon="ph-pencil"
                            color="green">
                            Saisir notes
                        </x-permissions.action-button>
                        
                        <x-permissions.table-actions
                            :viewRoute="route('evaluations.show', $evaluation->id)"
                            :editRoute="route('evaluations.edit', $evaluation->id)"
                            :deleteRoute="route('evaluations.destroy', $evaluation->id)"
                            editPermission="edit-evaluations"
                            deletePermission="delete-evaluations"
                        />
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
```

---

### 👥 **Module Élèves**

#### Pour Parent (Consultation enfants uniquement)
```blade
@extends('layouts.dashboard')

@section('content')
<div class="bg-white rounded-2xl shadow-sm p-6">
    <div class="flex items-center gap-3 mb-6">
        <h2 class="text-2xl font-bold text-slate-900">Mes Enfants</h2>
        <x-permissions.readonly-badge :show="!auth()->user()->can('edit-eleves')" />
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @foreach($mesEnfants as $enfant)
            <div class="p-6 border-2 border-slate-200 rounded-xl hover:border-primary-500 transition-colors">
                <div class="flex items-start justify-between mb-4">
                    <div>
                        <h3 class="text-xl font-bold text-slate-900">{{ $enfant->nom_complet }}</h3>
                        <p class="text-slate-600">{{ $enfant->classe->nom ?? 'Non assigné' }}</p>
                        <p class="text-sm text-slate-500">Matricule: {{ $enfant->matricule }}</p>
                    </div>
                    @if($enfant->photo)
                        <img src="{{ asset('storage/' . $enfant->photo) }}" 
                             alt="{{ $enfant->nom_complet }}" 
                             class="w-16 h-16 rounded-full object-cover">
                    @endif
                </div>

                {{-- Statistiques --}}
                <div class="grid grid-cols-2 gap-3 mb-4">
                    <div class="p-3 bg-green-50 rounded-lg">
                        <p class="text-xs text-slate-600">Moyenne</p>
                        <p class="text-2xl font-bold text-green-700">{{ $enfant->moyenne }}/20</p>
                    </div>
                    <div class="p-3 bg-orange-50 rounded-lg">
                        <p class="text-xs text-slate-600">Absences</p>
                        <p class="text-2xl font-bold text-orange-700">{{ $enfant->total_absences }}</p>
                    </div>
                </div>

                {{-- Actions limitées --}}
                <div class="flex gap-2">
                    <a href="{{ route('eleves.show', $enfant->id) }}" 
                       class="flex-1 text-center px-4 py-2 bg-primary-600 hover:bg-primary-700 text-white rounded-lg">
                        Voir détails
                    </a>
                    
                    <x-permissions.action-button 
                        permission="create-messages" 
                        href="{{ route('messages.create', ['eleve_id' => $enfant->id]) }}"
                        icon="ph-chat-circle"
                        color="blue"
                        class="flex-1">
                        Contacter
                    </x-permissions.action-button>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
```

#### Pour Secrétaire (Gestion complète sauf suppression)
```blade
@extends('layouts.dashboard')

@section('content')
<div class="bg-white rounded-2xl shadow-sm p-6">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-slate-900">Gestion des Élèves</h2>
        
        <div class="flex gap-2">
            <x-permissions.action-button 
                permission="create-eleves" 
                href="{{ route('eleves.import-form') }}"
                icon="ph-upload"
                color="blue">
                Importer
            </x-permissions.action-button>
            
            <x-permissions.action-button 
                permission="create-eleves" 
                href="{{ route('eleves.create') }}"
                icon="ph-user-plus"
                color="primary">
                Nouvel Élève
            </x-permissions.action-button>
        </div>
    </div>

    {{-- Filtres --}}
    <div class="mb-6 grid grid-cols-1 md:grid-cols-4 gap-4">
        <input type="text" placeholder="Rechercher..." class="px-4 py-2 border rounded-lg">
        <select class="px-4 py-2 border rounded-lg">
            <option>Toutes les classes</option>
            @foreach($classes as $classe)
                <option>{{ $classe->nom }}</option>
            @endforeach
        </select>
        <select class="px-4 py-2 border rounded-lg">
            <option>Tous les statuts</option>
            <option>Actif</option>
            <option>Inactif</option>
        </select>
        <button class="px-4 py-2 bg-primary-600 text-white rounded-lg">Filtrer</button>
    </div>

    {{-- Tableau --}}
    <table class="w-full">
        <thead>
            <tr class="border-b">
                <th class="text-left py-3 px-4">Matricule</th>
                <th class="text-left py-3 px-4">Nom complet</th>
                <th class="text-left py-3 px-4">Classe</th>
                <th class="text-left py-3 px-4">Statut</th>
                <th class="text-right py-3 px-4">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($eleves as $eleve)
                <tr class="border-b hover:bg-slate-50">
                    <td class="py-3 px-4 font-mono">{{ $eleve->matricule }}</td>
                    <td class="py-3 px-4 font-medium">{{ $eleve->nom_complet }}</td>
                    <td class="py-3 px-4">{{ $eleve->classe->nom ?? '-' }}</td>
                    <td class="py-3 px-4">
                        <span class="px-2 py-1 rounded-full text-xs 
                            {{ $eleve->statut === 'actif' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700' }}">
                            {{ $eleve->statut_display }}
                        </span>
                    </td>
                    <td class="py-3 px-4">
                        {{-- Secrétaire : peut voir et modifier, mais PAS supprimer --}}
                        <x-permissions.table-actions
                            :viewRoute="route('eleves.show', $eleve->id)"
                            :editRoute="route('eleves.edit', $eleve->id)"
                            :deleteRoute="route('eleves.destroy', $eleve->id)"
                            editPermission="edit-eleves"
                            deletePermission="delete-eleves"
                        />
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
```

---

## 🎨 Adaptation du Layout Principal

### Navigation Sidebar Conditionnelle

```blade
{{-- resources/views/layouts/partials/sidebar.blade.php --}}
<aside class="w-64 bg-white border-r border-slate-200 min-h-screen">
    <nav class="p-4 space-y-2">
        {{-- Dashboard (tous) --}}
        <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-2 rounded-lg hover:bg-slate-100">
            <i class="ph ph-house mr-3"></i> Dashboard
        </a>

        {{-- Élèves --}}
        @canany(['view-eleves', 'create-eleves'])
            <a href="{{ route('eleves.index') }}" class="flex items-center px-4 py-2 rounded-lg hover:bg-slate-100">
                <i class="ph ph-student mr-3"></i> Élèves
                @cannot('create-eleves')
                    <span class="ml-auto text-xs text-slate-500">(Lecture)</span>
                @endcannot
            </a>
        @endcanany

        {{-- Professeurs (Admin, Directeur, Secrétaire uniquement) --}}
        @can('view-professeurs')
            <a href="{{ route('professeurs.index') }}" class="flex items-center px-4 py-2 rounded-lg hover:bg-slate-100">
                <i class="ph ph-chalkboard-teacher mr-3"></i> Professeurs
            </a>
        @endcan

        {{-- Classes --}}
        @can('view-classes')
            <a href="{{ route('classes.index') }}" class="flex items-center px-4 py-2 rounded-lg hover:bg-slate-100">
                <i class="ph ph-users-three mr-3"></i> Classes
            </a>
        @endcan

        {{-- Notes et Évaluations --}}
        @canany(['view-notes', 'view-evaluations'])
            <div class="space-y-1">
                <p class="px-4 py-2 text-xs font-semibold text-slate-500 uppercase">Pédagogie</p>
                
                @can('view-evaluations')
                    <a href="{{ route('evaluations.index') }}" class="flex items-center px-4 py-2 rounded-lg hover:bg-slate-100">
                        <i class="ph ph-notebook mr-3"></i> Évaluations
                    </a>
                @endcan

                @can('view-notes')
                    <a href="{{ route('bulletins.index') }}" class="flex items-center px-4 py-2 rounded-lg hover:bg-slate-100">
                        <i class="ph ph-file-text mr-3"></i> Bulletins
                    </a>
                @endcan
            </div>
        @endcanany

        {{-- Absences (tous sauf élève en création) --}}
        @can('view-absences')
            <a href="{{ route('absences.index') }}" class="flex items-center px-4 py-2 rounded-lg hover:bg-slate-100">
                <i class="ph ph-x-circle mr-3"></i> Absences
                @cannot('create-absences')
                    <span class="ml-auto text-xs text-slate-500">(Lecture)</span>
                @endcannot
            </a>
        @endcan

        {{-- Emploi du temps (tous) --}}
        @can('view-emploi_du_temps')
            <a href="{{ route('emploi-du-temps.index') }}" class="flex items-center px-4 py-2 rounded-lg hover:bg-slate-100">
                <i class="ph ph-calendar mr-3"></i> Emploi du temps
            </a>
        @endcan

        {{-- Messages (tous sauf élève) --}}
        @can('view-messages')
            <a href="{{ route('messages.index') }}" class="flex items-center px-4 py-2 rounded-lg hover:bg-slate-100">
                <i class="ph ph-chat-circle mr-3"></i> Messages
            </a>
        @endcan

        {{-- Documents --}}
        @can('view-documents')
            <a href="{{ route('documents.index') }}" class="flex items-center px-4 py-2 rounded-lg hover:bg-slate-100">
                <i class="ph ph-file mr-3"></i> Documents
            </a>
        @endcan

        {{-- Administration (Admin uniquement) --}}
        @role('Administrateur')
            <div class="pt-4 mt-4 border-t border-slate-200">
                <p class="px-4 py-2 text-xs font-semibold text-slate-500 uppercase">Administration</p>
                
                <a href="{{ route('annees-scolaires.index') }}" class="flex items-center px-4 py-2 rounded-lg hover:bg-slate-100">
                    <i class="ph ph-calendar-blank mr-3"></i> Années scolaires
                </a>
                
                <a href="{{ route('specialites.index') }}" class="flex items-center px-4 py-2 rounded-lg hover:bg-slate-100">
                    <i class="ph ph-graduation-cap mr-3"></i> Spécialités
                </a>
                
                <a href="{{ route('matieres.index') }}" class="flex items-center px-4 py-2 rounded-lg hover:bg-slate-100">
                    <i class="ph ph-books mr-3"></i> Matières
                </a>
            </div>
        @endrole
    </nav>
</aside>
```

---

## 📊 Tableau Récapitulatif

| Rôle | Vue Liste | Bouton Créer | Actions Modifier | Actions Supprimer |
|------|-----------|--------------|------------------|-------------------|
| **Admin** | ✅ Complète | ✅ Visible | ✅ Visible | ✅ Visible |
| **Directeur** | ✅ Complète | ✅ Visible | ✅ Visible | ✅ Visible (sauf users) |
| **Secrétaire** | ✅ Complète | ✅ Visible | ✅ Visible | ❌ Masqué |
| **Professeur** | ✅ Limitée | ✅ Visible (pédagogie) | ✅ Visible (ses données) | ✅ Visible (ses données) |
| **Élève** | ✅ Ses données | ❌ Masqué | ❌ Masqué | ❌ Masqué |
| **Parent** | ✅ Ses enfants | ❌ Masqué (sauf messages) | ❌ Masqué | ❌ Masqué |

---

## ✅ Checklist d'Implémentation

- [x] Composants Blade créés
- [ ] Adapter les vues existantes :
  - [ ] `eleves/index.blade.php`
  - [ ] `absences/index.blade.php`
  - [ ] `notes/index.blade.php`
  - [ ] `evaluations/index.blade.php`
  - [ ] `messages/index.blade.php`
- [ ] Adapter le layout sidebar
- [ ] Tester chaque rôle

---

## 🎯 Avantages de cette Approche

1. ✅ **DRY** - Code réutilisable via composants
2. ✅ **Sécurité** - Vérifications côté serveur (@can, @cannot)
3. ✅ **UX** - Interface claire selon les droits
4. ✅ **Maintenabilité** - Changement de permissions centralisé
5. ✅ **Accessibilité** - Indication claire des restrictions

**L'interface s'adapte automatiquement aux permissions de l'utilisateur connecté ! 🎨**
