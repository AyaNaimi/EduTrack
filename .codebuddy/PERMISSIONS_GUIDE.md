# 🔐 Guide des Permissions - EduTrack

## Vue d'ensemble

Le système de permissions d'EduTrack est basé sur **Spatie Laravel Permission** avec 6 rôles principaux :

1. **Administrateur** - Contrôle total du système
2. **Directeur** - Gestion complète sauf utilisateurs
3. **Secrétaire** - Administration opérationnelle
4. **Professeur** - Gestion pédagogique
5. **Élève** - Consultation personnelle
6. **Parent** - Suivi des enfants

---

## 📊 Dashboards par Rôle

### Admin & Directeur
- **Vue** : `resources/views/dashboard/admin.blade.php`
- **Statistiques** : Élèves, Professeurs, Classes, Évaluations
- **Actions rapides** : Créer élève, évaluation, classe
- **Données** : Évaluations récentes, absences du jour

### Secrétaire
- **Vue** : `resources/views/dashboard/secretaire.blade.php`
- **Statistiques** : Élèves, Professeurs, Classes
- **Actions rapides** : Inscription élèves, ajout professeurs
- **Focus** : Gestion administrative

### Professeur
- **Vue** : `resources/views/dashboard/professeur.blade.php`
- **Statistiques** : Mes classes, Évaluations, Absences du jour
- **Données** : Liste des classes assignées, évaluations récentes
- **Actions** : Créer évaluation, marquer absences

### Élève
- **Vue** : `resources/views/dashboard/eleve.blade.php`
- **Statistiques** : Moyenne générale, Total absences, Non justifiées
- **Données** : Notes récentes, Absences personnelles
- **Mode** : Consultation uniquement

### Parent
- **Vue** : `resources/views/dashboard/parent.blade.php`
- **Statistiques** : Par enfant (moyenne, absences)
- **Données** : Notes et absences de chaque enfant
- **Actions** : Envoyer messages, Créer justificatifs

---

## 🛡️ Protection des Routes

### Middleware Utilisé
```php
Route::middleware(['auth', 'role:Administrateur|Directeur'])->group(function () {
    // Routes protégées
});
```

### Configuration
- **Fichier** : `routes/web.php`
- **Middleware** : Spatie `role` (déjà configuré dans `bootstrap/app.php`)
- **Redirection automatique** : Dashboard adapté au rôle dans `DashboardController::index()`

---

## 📝 Flux de Connexion

1. **Login** → `auth/login.blade.php`
2. **Authentification** → Vérification credentials
3. **Redirection** → `/dashboard`
4. **DashboardController::index()** :
   - Détecte le rôle via `auth()->user()->hasRole('RoleName')`
   - Appelle la méthode protégée appropriée
   - Retourne la vue spécifique au rôle

---

## 🔧 Utilisation dans les Contrôleurs

### Vérifier une permission
```php
// Dans votre contrôleur
if (!auth()->user()->can('create-notes')) {
    abort(403, 'Non autorisé');
}
```

### Vérifier un rôle
```php
if (auth()->user()->hasRole('Professeur')) {
    // Logique spécifique professeur
}
```

### Authorization via Policy
```php
$this->authorize('create-notes');
```

---

## 🎯 Permissions par Module

| Module | Admin | Directeur | Secrétaire | Prof | Élève | Parent |
|--------|-------|-----------|------------|------|-------|--------|
| **Notes** | CRUD | CRUD | CRUD | CRUD | R | R |
| **Évaluations** | CRUD | CRUD | CRUD | CRUD | R | R |
| **Absences** | CRUD | CRUD | CRUD | CRUD | R | R |
| **Emploi du Temps** | CRUD | CRUD | R | R | R | R |
| **Messages** | CRUD | CRUD | CRUD | CRUD | - | CR |
| **Élèves** | CRUD | CRUD | CRUD | R | - | R |
| **Professeurs** | CRUD | CRUD | CRUD | - | - | - |
| **Classes** | CRUD | CRUD | CRUD | R | - | - |
| **Utilisateurs** | CRUD | - | R | - | - | - |

**Légende** : C=Create, R=Read, U=Update, D=Delete

---

## 🚀 Seed Initial

Pour créer les rôles et permissions :
```bash
php artisan db:seed --class=RoleAndPermissionSeeder
```

**Fichier** : `database/seeders/RoleAndPermissionSeeder.php`

---

## 🔍 Vérifications Importantes

### Dans les vues Blade
```blade
@can('create-notes')
    <a href="{{ route('notes.create') }}">Ajouter Note</a>
@endcan

@role('Professeur')
    <div>Menu Professeur</div>
@endrole
```

### Dans les routes
```php
Route::middleware(['role:Professeur'])->group(function () {
    Route::post('/notes', [NoteController::class, 'store']);
});
```

---

## ⚠️ Sécurité

1. **Jamais d'élévation de privilèges** - Les rôles sont fixes
2. **Validation backend** - Toujours vérifier les permissions côté serveur
3. **Isolation des données** - Élèves/Parents voient uniquement leurs données
4. **Traçabilité** - Toutes les actions sont loggées via Laravel

---

## 📚 Ressources

- [Spatie Laravel Permission](https://spatie.be/docs/laravel-permission)
- [Laravel Authorization](https://laravel.com/docs/authorization)
- Code source : `app/Http/Controllers/DashboardController.php`
