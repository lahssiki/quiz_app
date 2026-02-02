# 📋 Application Quiz - Plateforme d'Administration des Tests

Une plateforme d'administration de quiz et de tests conçue pour les administrateurs. Les administrateurs créent, gèrent et attribuent des tests aux candidats via des liens de partage sécurisés avec tokens UUID.

## 🎯 Fonctionnalités Principales

### Pour les Administrateurs
- **Gestion des Catégories** : Créer et organiser les catégories de tests
- **Gestion des Tests** : Créer des tests avec durée limite (minutes)
- **Gestion des Questions** : Ajouter des questions à choix multiples avec réponses
- **Attribution des Tests** : Assigner les tests aux candidats
- **Invitation par Email** : Envoyer des liens d'accès sécurisés aux candidats
- **Tableau de Bord** : Voir les statistiques et résultats des tests
- **Résultats Détaillés** : Consulter les performances et réponses de chaque candidat

### Pour les Candidats
- **Accès par Lien Sécurisé** : Accès aux tests via token UUID (pas d'authentification requise)
- **Tests Chronométrés** : Temps limité pour compléter chaque test
- **Interface Conviviale** : Navigation facile entre les questions
- **Score Instantané** : Résultats immédiats après la fin du test

## 🛠 Stack Technologique

- **Backend** : Laravel 11 (PHP 8.1+)
- **Base de Données** : MySQL 8.0+
- **Frontend** : Blade Templates, Tailwind CSS, Alpine.js
- **Authentification** : Laravel Breeze
- **Build Tool** : Vite

## 📦 Installation

### Prérequis
- PHP 8.1+
- Composer
- Node.js 16+
- MySQL 8.0+

### Étapes d'Installation

1. **Cloner le repository**
```bash
git clone [votre-url-repo]
cd quiz_app
```

2. **Installer les dépendances PHP**
```bash
composer install
```

3. **Installer les dépendances Node**
```bash
npm install
```

4. **Créer le fichier .env**
```bash
cp .env.example .env
php artisan key:generate
```

5. **Configurer la Base de Données**
Modifier les paramètres dans `.env` :
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=quiz_app
DB_USERNAME=root
DB_PASSWORD=
```

6. **Exécuter les Migrations**
```bash
php artisan migrate
```

7. **Compiler les Assets**
```bash
npm run dev
```

8. **Démarrer le Serveur Local**
```bash
php artisan serve
```

L'application est accessible à `http://localhost:8000`

## 🔐 Sécurité

- **Tokens UUID** : Chaque attribution de test reçoit un token unique pour accès sécurisé
- **Authentification Admin** : Middleware protégé pour l'accès administrateur
- **Validation d'État** : État des tests gérés strictement (pending → started → finished)
- **Jetons Uniques** : Pas d'accès répété possible avec le même lien après fin du test

## 📊 Architecture de la Base de Données

### Tables Principales

| Table | Description |
|-------|-------------|
| `categories` | Catégories de questions et tests |
| `questions` | Questions avec contenu et catégories |
| `answers` | Options de réponses pour les questions |
| `tests` | Tests avec durée limite et nombre de questions |
| `candidates` | Candidats participant aux tests |
| `test_assignments` | Attribution des tests aux candidats (avec tokens) |
| `test_answers` | Réponses soumises par les candidats |

### Relations
```
Category ←has many→ Question
Category ←has many→ Test
Question ←has many→ Answer
Test ←has many→ TestAssignment
TestAssignment ←has many→ TestAnswer
Candidate ←has many→ TestAssignment
```

## 🔄 Flux de Travail

### Pour l'Administrateur
1. Créer des catégories et questions
2. Créer un test et ajouter des questions
3. Ajouter des candidats
4. Attribuer le test aux candidats
5. Les candidats reçoivent un email avec lien sécurisé
6. Consulter les résultats et statistiques

### Pour le Candidat
1. Cliquer sur le lien d'invitation
2. Démarrer le test
3. Répondre aux questions dans le temps imparti
4. Soumettre les réponses
5. Voir le score instantanément

## 📝 Format de Notation

- **Calcul du Score** : (Réponses Correctes / Total Questions) × 100
- **Résultat** : Score sur 100 avec pourcentage

## 🚀 Déploiement

### Production
```bash
# Compiler les assets pour production
npm run build

# Optimiser l'application
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Exécuter les migrations en production
php artisan migrate --force
```

### Variables d'Environnement Importantes
```
APP_ENV=production
APP_DEBUG=false
MAIL_DRIVER=smtp
MAIL_HOST=votre-serveur-smtp
MAIL_PORT=587
MAIL_USERNAME=votre-email
MAIL_PASSWORD=votre-mot-passe
DB_DATABASE=quiz_app_prod
```

## 📧 Configuration Email

1. Configurer les paramètres SMTP dans `.env`
2. Tester avec : `php artisan tinker` → `Mail::raw('Test', function($m) { $m->to('test@example.com'); })`
3. Les invitations sont envoyées via `TestInvitationMail`

## 🧪 Tests

```bash
# Exécuter les tests unitaires
php artisan test

# Exécuter les tests feature
php artisan test --filter=Feature
```

## 📚 Structure du Projet

```
quiz_app/
├── app/
│   ├── Models/              # Modèles de données
│   ├── Http/Controllers/    # Contrôleurs
│   └── Mail/                # Classes d'Email
├── database/
│   ├── migrations/          # Migrations de schéma
│   └── seeders/             # Seeders pour données initiales
├── resources/
│   ├── views/               # Templates Blade
│   ├── css/                 # Fichiers CSS
│   └── js/                  # Scripts JavaScript
├── routes/
│   ├── web.php              # Routes web
│   └── auth.php             # Routes d'authentification
└── config/                  # Fichiers de configuration
```

## 🐛 Dépannage

### Problèmes Courants

**SQLSTATE[HY000]: General error**
- Vérifier les paramètres de base de données dans `.env`
- Vérifier que MySQL est en cours d'exécution

**Token d'accès invalide**
- Régénérer les clés : `php artisan key:generate`

**Email non envoyé**
- Vérifier la configuration SMTP dans `.env`
- Vérifier les logs : `storage/logs/`

## 📖 Documentation Supplémentaire

Consulter [PROJECT_REVIEW.md](PROJECT_REVIEW.md) pour une documentation technique complète incluant :
- Architecture détaillée
- Description des contrôleurs
- Logique métier
- Modèle de sécurité

## 📄 Licence

Cette application est sous licence MIT.

## ✉️ Support

Pour les questions ou problèmes, veuillez créer une issue dans le repository.

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
