# ⚡ Quick Start - Système de Permissions EduTrack

## 🚀 Démarrage Rapide (5 minutes)

### Étape 1 : Migrer la base de données ✅ (DÉJÀ FAIT)
```bash
# Les colonnes ont déjà été renommées manuellement
# Rien à faire !
```

### Étape 2 : Créer des utilisateurs de test
```bash
php artisan tinker
```

Copier-coller ce code dans tinker :
```php
// Admin
$admin = App\Models\User::create([
    'name' => 'Admin Test',
    'email' => 'admin@edutrack.com',
    'password' => bcrypt('password123')
]);
$admin->assignRole('Administrateur');

// Professeur
$prof = App\Models\User::create([
    'name' => 'Professeur Test',
    'email' => 'prof@edutrack.com',
    'password' => bcrypt('password123')
]);
$prof->assignRole('Professeur');

// Créer profil professeur
$profModel = App\Models\Professeur::create([
    'user_id' => $prof->id,
    'matiere_principale' => 'Mathématiques',
    'grade' => 'Certifié'
]);

// Élève
$eleve = App\Models\User::create([
    'name' => 'Eleve Test',
    'email' => 'eleve@edutrack.com',
    'password' => bcrypt('password123')
]);
$eleve->assignRole('Eleve');

// Créer profil élève
$eleveModel = App\Models\Eleve::create([
    'user_id' => $eleve->id,
    'matricule' => 'E2024001',
    'nom' => 'Test',
    'prenom' => 'Eleve',
    'date_naissance' => '2010-01-01',
    'sexe' => 'M',
    'statut' => 'actif',
]);

echo "✅ Utilisateurs créés avec succès !\n";
echo "Admin : admin@edutrack.com / password123\n";
echo "Prof : prof@edutrack.com / password123\n";
echo "Élève : eleve@edutrack.com / password123\n";
```

Sortir de tinker :
```
exit
```

### Étape 3 : Tester
1. Ouvrir : `http://127.0.0.1:8000/login`
2. Se connecter avec `admin@edutrack.com` / `password123`
3. Vérifier que le **Dashboard Admin** s'affiche
4. Se déconnecter
5. Se connecter avec `eleve@edutrack.com` / `password123`
6. Vérifier que le **Dashboard Élève** s'affiche

✅ **Ça marche ? Parfait !**

---

## 🎯 Utilisation dans vos Vues

### 1. Masquer un bouton selon permission
```blade
@can('create-absences')
    <a href="{{ route('absences.create') }}" class="btn btn-primary">
        Créer une absence
    </a>
@endcan
```

### 2. Afficher badge "Consultation seule"
```blade
@cannot('edit-notes')
    <span class="badge badge-gray">🔒 Consultation seule</span>
@endcannot
```

### 3. Actions conditionnelles dans un tableau
```blade
<td>
    {{-- Voir (tous) --}}
    <a href="{{ route('eleves.show', $eleve->id) }}">👁️</a>
    
    {{-- Modifier (si autorisé) --}}
    @can('edit-eleves')
        <a href="{{ route('eleves.edit', $eleve->id) }}">✏️</a>
    @endcan
    
    {{-- Supprimer (si autorisé) --}}
    @can('delete-eleves')
        <form method="POST" action="{{ route('eleves.destroy', $eleve->id) }}">
            @csrf @method('DELETE')
            <button type="submit">🗑️</button>
        </form>
    @endcan
</td>
```

### 4. Utiliser les composants (plus simple !)
```blade
{{-- Bouton d'action --}}
<x-permissions.action-button 
    permission="create-notes" 
    href="{{ route('notes.create') }}"
    icon="ph-plus">
    Ajouter une note
</x-permissions.action-button>

{{-- Actions de tableau --}}
<x-permissions.table-actions
    :viewRoute="route('eleves.show', $eleve->id)"
    :editRoute="route('eleves.edit', $eleve->id)"
    :deleteRoute="route('eleves.destroy', $eleve->id)"
    editPermission="edit-eleves"
    deletePermission="delete-eleves"
/>
```

---

## 🔍 Vérifications Rapides

### Vérifier les rôles d'un utilisateur
```bash
php artisan tinker
```
```php
User::find(1)->getRoleNames()
// Collection: ["Administrateur"]
```

### Vérifier les permissions d'un utilisateur
```php
User::find(1)->getAllPermissions()->pluck('name')
// Collection: ["view-notes", "create-notes", ...]
```

### Lister toutes les routes protégées
```bash
php artisan route:list --columns=uri,middleware | findstr role
```

---

## 🛠️ Commandes Utiles

```bash
# Nettoyer le cache
php artisan cache:clear && php artisan config:clear && php artisan view:clear

# Re-seed les permissions (en cas de modification)
php artisan db:seed --class=RoleAndPermissionSeeder

# Vérifier la structure table notes
php artisan tinker --execute="DB::select('DESCRIBE notes')"

# Voir les migrations appliquées
php artisan migrate:status
```

---

## 📊 Permissions par Rôle (Mémo)

| Permission | Admin | Directeur | Secrétaire | Prof | Élève | Parent |
|------------|-------|-----------|------------|------|-------|--------|
| create-notes | ✅ | ✅ | ✅ | ✅ | ❌ | ❌ |
| edit-notes | ✅ | ✅ | ✅ | ✅ | ❌ | ❌ |
| delete-notes | ✅ | ✅ | ❌ | ✅ | ❌ | ❌ |
| view-notes | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ |
| create-absences | ✅ | ✅ | ✅ | ✅ | ❌ | ❌ |
| create-messages | ✅ | ✅ | ✅ | ✅ | ❌ | ✅ |
| delete-eleves | ✅ | ✅ | ❌ | ❌ | ❌ | ❌ |

**Liste complète** : voir `PERMISSIONS_GUIDE.md`

---

## 🐛 Dépannage Express

### Erreur "Column not found: note"
✅ **Résolu** - Les colonnes ont été renommées

### Erreur "Profil professeur non trouvé"
```php
// Créer le profil
Professeur::create([
    'user_id' => $user->id,
    'matiere_principale' => 'Matière',
    'grade' => 'Grade'
]);
```

### Dashboard vide
- Vérifier que l'utilisateur a bien un rôle : `User::find(X)->getRoleNames()`
- Vérifier que les relations existent (professeur ↔ user, eleve ↔ user)

### Erreur 403 Forbidden
- L'utilisateur n'a pas la permission requise
- Vérifier avec : `User::find(X)->can('permission-name')`

---

## 📚 Documentation Complète

Pour plus de détails, consultez :

- **IMPLEMENTATION_COMPLETE.md** - Guide d'implémentation complet
- **PERMISSIONS_GUIDE.md** - Table complète des permissions
- **VIEWS_ADAPTATION_GUIDE.md** - Adapter les vues selon les rôles
- **VISUAL_COMPARISON.md** - Comparaison visuelle des interfaces
- **TESTING_GUIDE.md** - Tests approfondis

---

## ✅ Checklist Finale

- [ ] Utilisateurs de test créés
- [ ] Login Admin testé → Dashboard Admin OK
- [ ] Login Élève testé → Dashboard Élève OK
- [ ] Login Prof testé → Dashboard Prof OK
- [ ] Boutons masqués selon permissions
- [ ] Routes protégées (403 si non autorisé)
- [ ] Cache nettoyé

**Tout fonctionne ? 🎉 Vous êtes prêt !**

---

*Guide rapide - Version 1.0*  
*Pour assistance : consulter les autres guides dans `.codebuddy/`*
