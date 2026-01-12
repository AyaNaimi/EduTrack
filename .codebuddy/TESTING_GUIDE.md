# 🧪 Guide de Test - Système de Permissions

## Tests Manuels à Effectuer

### 1️⃣ Préparation
```bash
# Lancer les seeders si ce n'est pas déjà fait
php artisan db:seed --class=RoleAndPermissionSeeder

# Créer des utilisateurs de test (ou via interface)
php artisan tinker
```

Dans tinker :
```php
// Créer un admin
$admin = User::create([
    'name' => 'Admin Test',
    'email' => 'admin@test.com',
    'password' => bcrypt('password')
]);
$admin->assignRole('Administrateur');

// Créer un professeur
$prof = User::create([
    'name' => 'Prof Test',
    'email' => 'prof@test.com',
    'password' => bcrypt('password')
]);
$prof->assignRole('Professeur');

// Créer un élève
$eleve = User::create([
    'name' => 'Eleve Test',
    'email' => 'eleve@test.com',
    'password' => bcrypt('password')
]);
$eleve->assignRole('Eleve');
```

---

### 2️⃣ Tests de Redirection Dashboard

| Utilisateur | Login | Dashboard attendu |
|-------------|-------|-------------------|
| `admin@test.com` | password | `/dashboard` → Vue Admin (stats complètes) |
| `directeur@test.com` | password | `/dashboard` → Vue Directeur (stats complètes) |
| `secretaire@test.com` | password | `/dashboard` → Vue Secrétaire (admin opérationnelle) |
| `prof@test.com` | password | `/dashboard` → Vue Professeur (mes classes) |
| `eleve@test.com` | password | `/dashboard` → Vue Élève (mes notes) |
| `parent@test.com` | password | `/dashboard` → Vue Parent (enfants) |

**✅ Résultat attendu** : Chaque rôle voit un dashboard différent et personnalisé

---

### 3️⃣ Tests d'Accès aux Routes

#### Admin (tout accessible)
```bash
# Tester avec un navigateur ou curl
GET /dashboard          → ✅ OK
GET /eleves             → ✅ OK
GET /professeurs        → ✅ OK
GET /evaluations        → ✅ OK
POST /notes             → ✅ OK (si formulaire valide)
DELETE /eleves/1        → ✅ OK
```

#### Professeur (pédagogie uniquement)
```bash
GET /dashboard          → ✅ OK (dashboard professeur)
GET /eleves             → ✅ OK (lecture seule)
GET /professeurs        → ❌ 403 Forbidden
POST /notes             → ✅ OK
POST /evaluations       → ✅ OK
DELETE /professeurs/1   → ❌ 403 Forbidden
```

#### Élève (consultation uniquement)
```bash
GET /dashboard          → ✅ OK (dashboard élève)
GET /eleves             → ❌ 403 Forbidden
GET /professeurs        → ❌ 403 Forbidden
POST /notes             → ❌ 403 Forbidden
GET /emploi-du-temps    → ✅ OK (son emploi du temps)
```

#### Parent (suivi enfants)
```bash
GET /dashboard          → ✅ OK (dashboard parent)
GET /eleves/show/{id}   → ✅ OK (si c'est son enfant)
POST /messages          → ✅ OK
POST /notes             → ❌ 403 Forbidden
POST /justificatifs     → ✅ OK
```

---

### 4️⃣ Tests de Permissions Spécifiques

#### Création de Note (Professeur uniquement)
1. Se connecter en tant que **Professeur**
2. Aller sur `/evaluations/{id}/notes`
3. Ajouter une note
4. **✅ Succès attendu**

5. Se connecter en tant que **Élève**
6. Tenter d'accéder à `/evaluations/{id}/notes`
7. **❌ 403 Forbidden attendu**

#### Gestion Utilisateurs (Admin uniquement)
1. Se connecter en tant que **Directeur**
2. Tenter d'accéder à la gestion utilisateurs
3. **❌ 403 Forbidden attendu**

4. Se connecter en tant que **Admin**
5. Accéder à la gestion utilisateurs
6. **✅ Succès attendu**

---

### 5️⃣ Tests d'Affichage Conditionnel

Dans les vues, vérifier que les boutons/liens sont masqués selon les permissions :

#### Dans `dashboard/admin.blade.php`
- ✅ Bouton "Nouvel Élève" visible
- ✅ Bouton "Nouvelle Évaluation" visible
- ✅ Toutes les statistiques visibles

#### Dans `dashboard/eleve.blade.php`
- ❌ Aucun bouton de création
- ✅ Uniquement données personnelles
- ✅ Notes en lecture seule

#### Dans le menu de navigation
```blade
@can('create-notes')
    <a href="/notes/create">Ajouter Note</a>  <!-- Visible: Prof, Admin, Directeur -->
@endcan

@role('Administrateur')
    <a href="/users">Gérer Utilisateurs</a>  <!-- Visible: Admin uniquement -->
@endrole
```

---

## 🐛 Tests d'Erreurs Communes

### Erreur 1 : "Aucun rôle valide assigné"
**Cause** : Utilisateur sans rôle
**Solution** : Assigner un rôle via `$user->assignRole('Professeur')`

### Erreur 2 : 403 Forbidden sur dashboard
**Cause** : Middleware mal configuré
**Solution** : Vérifier que `bootstrap/app.php` contient :
```php
'role' => \Spatie\Permission\Middleware\RoleMiddleware::class,
```

### Erreur 3 : Dashboard vide
**Cause** : Données manquantes (pas de professeur/eleve lié)
**Solution** : Créer les relations dans la base de données

---

## 📊 Checklist de Validation

- [ ] Tous les rôles ont leur dashboard personnalisé
- [ ] Les redirections fonctionnent correctement après login
- [ ] Les routes sont protégées par les middlewares appropriés
- [ ] Les permissions Spatie sont bien appliquées
- [ ] Les élèves ne voient que leurs données
- [ ] Les parents ne voient que les données de leurs enfants
- [ ] Les professeurs peuvent créer des notes/évaluations
- [ ] Seul l'admin peut gérer les utilisateurs
- [ ] Les messages d'erreur 403 sont clairs

---

## 🚀 Commandes Utiles

```bash
# Vérifier les routes protégées
php artisan route:list --columns=method,uri,name,middleware

# Vérifier les rôles d'un utilisateur
php artisan tinker
>>> User::find(1)->getRoleNames()

# Vérifier les permissions d'un utilisateur
>>> User::find(1)->getAllPermissions()->pluck('name')

# Reset et reseed les permissions
php artisan migrate:fresh --seed
```

---

## 📝 Notes

- Les tests doivent être effectués après chaque modification des permissions
- Utiliser des comptes de test dédiés, jamais les comptes de production
- Vérifier les logs Laravel en cas d'erreur : `storage/logs/laravel.log`
