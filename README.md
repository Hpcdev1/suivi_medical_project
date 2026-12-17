# MediSuivi — Plateforme de suivi des patients

Application web pour un hôpital : **carnet de santé en ligne**, **rendez-vous**, **consultations** et **rappels par mail**.

- **Backend** : Laravel 11 (API REST + Sanctum) — dossier `backend-overlay/`
- **Frontend** : Vue 3 + Vite + Tailwind CSS — dossier `frontend/`

## Fonctionnalités

| Espace | Pages |
|---|---|
| Public | Accueil, Connexion (patient / médecin), Inscription patient, 404 |
| Patient | Tableau de bord, **Mon carnet** (chaque traitement reçu, consultations), Rendez-vous, Consultations, Profil |
| Médecin | Tableau de bord, Liste des patients (recherche + pagination), **Carnet d'un patient** (ajout de traitements / consultations, prochain rendez-vous), Agenda des rendez-vous, Consultations, Profil |

- Le **carnet est créé automatiquement** à l'inscription du patient (numéro `CRN-AAAA-XXXXXX`).
- Quand le médecin ajoute un traitement avec un **prochain rendez-vous**, celui-ci est ajouté à l'agenda.
- **Rappels par mail** : une commande planifiée envoie, chaque matin à 08h00, un mail au patient **et** au médecin pour les rendez-vous des 2 prochains jours (chaque rappel n'est envoyé qu'une fois).
- Animations : compteurs animés, apparition au défilement, blobs flottants, transitions de pages, listes animées, squelettes de chargement.

## 1. Backend (Laravel 11)

Prérequis : PHP ≥ 8.2, Composer, MySQL ou PostgreSQL.

```bash
# 1) Créer le projet Laravel 11
composer create-project laravel/laravel:^11.0 backend
cd backend

# 2) Installer Sanctum et le fichier routes/api.php (Laravel 11)
php artisan install:api      # répondre "no" si on propose d'exécuter les migrations maintenant

# 3) Copier les fichiers de l'application PAR-DESSUS le projet
cp -r ../backend-overlay/* .

# 4) Configurer .env (base de données, timezone, mails)
```

Extrait `.env` conseillé :

```env
APP_NAME=MediSuivi
APP_TIMEZONE=Africa/Porto-Novo
APP_LOCALE=fr

DB_CONNECTION=mysql
DB_DATABASE=medisuivi
DB_USERNAME=root
DB_PASSWORD=

# Pour tester : les mails sont écrits dans storage/logs/laravel.log
MAIL_MAILER=log
# En production (exemple SMTP) :
# MAIL_MAILER=smtp
# MAIL_HOST=smtp.exemple.com
# MAIL_PORT=587
# MAIL_USERNAME=...
# MAIL_PASSWORD=...
# MAIL_FROM_ADDRESS=no-reply@hopital.example
# MAIL_FROM_NAME="${APP_NAME}"
```

> Note : si `config/app.php` ne reflète pas `APP_TIMEZONE`, vérifiez la ligne `'timezone' => env('APP_TIMEZONE', 'UTC')`.

```bash
# 5) Base de données + données de démonstration
php artisan migrate --seed

# 6) Lancer l'API
php artisan serve        # http://localhost:8000
```

### Comptes de démonstration (mot de passe : `password`)

| Rôle | E-mail |
|---|---|
| Médecin | `medecin@hopital.test` |
| Médecin | `cardio@hopital.test` |
| Patient | `patient@hopital.test` |
| Patient | `patient2@hopital.test` |

### Tester les rappels par mail

```bash
php artisan rappels:envoyer --jours=2     # envoi manuel
php artisan schedule:list                 # vérifier la planification
```

Le seeder crée un rendez-vous dans 2 jours : après la commande, consultez `storage/logs/laravel.log`.

**En production**, ajoutez la tâche cron (Hostinger / Ubuntu) :

```cron
* * * * * cd /chemin/vers/backend && php artisan schedule:run >> /dev/null 2>&1
```

### Routes API principales

| Méthode | Route | Rôle |
|---|---|---|
| POST | `/api/register`, `/api/login` | public |
| GET | `/api/patient/dashboard`, `/carnet`, `/rendez-vous`, `/consultations` | patient |
| GET | `/api/medecin/dashboard`, `/patients`, `/patients/{id}` | médecin |
| POST | `/api/medecin/patients/{id}/traitements`, `/consultations` | médecin |
| GET/POST/PATCH | `/api/medecin/rendez-vous` | médecin |

## 2. Frontend (Vue 3)

```bash
cd frontend
cp .env.example .env      # VITE_API_URL=http://localhost:8000/api
npm install
npm run dev               # http://localhost:5173
npm run build             # production -> dist/
```

En production, configurez le serveur pour rediriger toutes les URL vers `index.html` (mode `history` de Vue Router).

## Pistes d'évolution

Création des comptes médecins par un administrateur, prise de rendez-vous par le patient, notifications SMS, export PDF du carnet, files d'attente (`queue`) pour l'envoi des mails.
