# EduTrack (API Laravel) — Gestion scolaire type PRONOTE

Backend **Laravel + Sanctum + Spatie RBAC** pour une application de gestion scolaire.

## Prérequis

- PHP 8.2+
- MySQL/MariaDB
- Composer

## Installation

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Configurer la base de données dans `.env` puis lancer :

```bash
php artisan migrate
php artisan db:seed
```

## Lancer le serveur

```bash
php artisan serve --port=8000
```

API disponible sur `http://127.0.0.1:8000/api`.

## Authentification (Sanctum Token)

- `POST /api/login` → retourne un `token`
- Utiliser `Authorization: Bearer <token>` sur les routes protégées

### Comptes de test (seed)

- Admin: `admin@educTrack.com` / `password123`
- Directeur: `directeur@educTrack.com` / `password123`
- Prof: `professeur@educTrack.com` / `password123`
- **Élève: `eleve@educTrack.com` / `password123`** ✅ Accès à ses notes via `/notes`
- Parent: `parent@educTrack.com` / `password123`

## RBAC (Spatie)

Rôles : `admin`, `directeur`, `professeur`, `eleve`, `parent`.

Les routes Admin (ex: spécialités / classes / matières) sont protégées via le middleware `role:admin`.

### Routes spécifiques par rôle

#### Élève

**Interface Web :**
- `GET /notes` - Consulter ses notes avec filtres et moyennes par matière

**API REST :**
Les élèves ont accès à leurs propres données via l'API :
- `GET /api/mes-notes` - Consulter ses notes avec moyennes par matière
- `GET /api/mes-absences` - Consulter ses absences et statistiques
- `GET /api/mes-bulletins` - Consulter ses bulletins

#### Professeur/Directeur/Admin
Accès complet à la gestion des notes, absences, évaluations, etc.

## Exemples cURL

Login:

```bash
curl -X POST http://127.0.0.1:8000/api/login \
  -H "Content-Type: application/json" \
  -d "{\"email\":\"admin@educTrack.com\",\"password\":\"password123\"}"
```

Liste des spécialités (admin):

```bash
curl http://127.0.0.1:8000/api/specialites \
  -H "Authorization: Bearer <TOKEN>"
```

Consulter ses notes (élève):

```bash
curl http://127.0.0.1:8000/api/mes-notes \
  -H "Authorization: Bearer <TOKEN_ELEVE>"
```

Consulter ses absences (élève):

```bash
curl http://127.0.0.1:8000/api/mes-absences \
  -H "Authorization: Bearer <TOKEN_ELEVE>"
```

## Postman

Collection: [`postman/EduTrack.postman_collection.json`](postman/EduTrack.postman_collection.json:1)
