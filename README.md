# 🌾 AgriGest — Application de Gestion des Parcelles Agricoles

**AgriGest** est une application web développée pour la coopérative agricole afin de permettre aux exploitants de suivre au quotidien leurs parcelles (cultures, superficies, dates de plantation). 

L'application est **intégralement conteneurisée avec Docker et Docker Compose**, garantissant un déploiement autonome, reproductible et sans aucune dépendance vis-à-vis d'une installation manuelle de PHP, Composer, Nginx ou MySQL sur le serveur d'hébergement.

---

## 📋 Table des Matières

- [1. Architecture de l'Application](#1-architecture-de-lapplication)
- [2. US1 — Concepts Fondamentaux Docker](#2-us1--concepts-fondamentaux-docker)
- [3. US2 — Dockerfile de l'Application Laravel](#3-us2--dockerfile-de-lapplication-laravel)
- [4. US3 — Conteneurisation de la Base de Données (MySQL)](#4-us3--conteneurisation-de-la-base-de-données-mysql)
- [5. US4 — Orchestration avec Docker Compose](#5-us4--orchestration-avec-docker-compose)
- [6. US5 — Configuration des Variables d'Environnement](#6-us5--configuration-des-variables-denvironnement)
- [7. US6 — Persistance des Données (Volumes Docker)](#7-us6--persistance-des-données-volumes-docker)
- [8. US7 — Guide d'Exécution et de Validation](#8-us7--guide-dexécution-et-de-validation)
- [9. Guide des Commandes Utiles](#9-guide-des-commandes-utiles)

---

## 1. Architecture de l'Application

La solution repose sur une architecture conteneurisée multi-services découplée selon les bonnes pratiques Docker :

```
                        [ Navigateur Web Client ]
                                    │ (Port 8000)
                                    ▼
                      ┌──────────────────────────┐
                      │  Conteneur Nginx         │
                      │  (agrigest-webserver)    │
                      └─────────────┬────────────┘
                                    │ (FastCGI Port 9000)
                                    ▼
                      ┌──────────────────────────┐
                      │  Conteneur PHP 8.2 FPM   │
                      │  (agrigest-app)          │
                      └─────────────┬────────────┘
                                    │ (MySQL Port 3306)
                                    ▼
                      ┌──────────────────────────┐
                      │  Conteneur MySQL 8.0     │
                      │  (agrigest-db)           │
                      └─────────────┬────────────┘
                                    │
                                    ▼
                      ┌──────────────────────────┐
                      │  Volume Persistant       │
                      │  (db_data)               │
                      └──────────────────────────┘
```

---

## 2. US1 — Concepts Fondamentaux Docker

### 💡 Différence entre Image et Conteneur

| Concept | Définition & Analogie | Rôle dans AgriGest |
| :--- | :--- | :--- |
| **Image Docker** | Modèle immuable et en lecture seule contenant le code, le runtime (PHP, Nginx, MySQL), les bibliothèques et la configuration. *(Analogie : La recette de cuisine ou le blueprint / la classe en POO)*. | L'image construite à partir du `Dockerfile` (`agrigest-app`), ou l'image officielle `mysql:8.0`. |
| **Conteneur Docker** | Instance vivante et isolée d'une image Docker s'exécutant dans un environnement restreint. *(Analogie : Le plat préparé à partir de la recette / l'objet instancié en POO)*. | `agrigest-app`, `agrigest-webserver`, `agrigest-db`. |
| **Registre Docker** | Dépôt distant ou local permettant d'héberger, versionner et partager des images Docker (ex: Docker Hub, GitHub Container Registry). | Source d'où proviennent les images officielles `php`, `nginx` et `mysql`. |

---

## 3. US2 — Dockerfile de l'Application Laravel

Le fichier [`Dockerfile`](file:///c:/xampp/htdocs/AgriGest/Dockerfile) construit l'environnement PHP-FPM pour Laravel :

```dockerfile
FROM php:8.2-fpm
WORKDIR /var/www

# Installation des paquets système indispensables
RUN apt-get update && apt-get install -y \
    build-essential libpng-dev libjpeg62-turbo-dev libfreetype6-dev \
    zip unzip git curl libzip-dev libonig-dev libxml2-dev

# Installation des extensions PHP requises par Laravel
RUN docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd zip

# Intégration de Composer depuis l'image officielle
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Copie du code source et ajustement des permissions
COPY . /var/www
RUN chown -R www-data:www-data /var/www/storage /var/www/bootstrap/cache \
    && chmod -R 775 /var/www/storage /var/www/bootstrap/cache

EXPOSE 9000
CMD ["php-fpm"]
```

---

## 4. US3 — Conteneurisation de la Base de Données (MySQL)

Le service de base de données est isolé dans son propre conteneur basé sur `mysql:8.0`. 
Les variables de configuration et les identifiants d'accès sont transmis dynamiquement via l'environnement :
- Base de données : `agrigest`
- Utilisateur applicatif : `agrigest_user`
- Mot de passe : `agrigest_password`
- Mot de passe Root : `root_password`

La base de données n'est pas fermée dans le code applicatif mais provisionnée automatiquement au premier démarrage.

---

## 5. US4 — Orchestration avec Docker Compose

Fichier [`docker-compose.yml`](file:///c:/xampp/htdocs/AgriGest/docker-compose.yml) :
- **`app`** : Service PHP 8.2 FPM exécutant Laravel.
- **`webserver`** : Service Nginx routant le port `8000` de la machine hôte vers le port `80` interne.
- **`db`** : Service MySQL 8.0 avec vérification d'état sanitaire (`healthcheck`).
- **`agrigest-network`** : Réseau privé de type `bridge` permettant la communication par nom de service.

---

## 6. US5 — Configuration des Variables d'Environnement

Dans le fichier [`.env`](file:///c:/xampp/htdocs/AgriGest/.env) de l'application Laravel, l'adresse de la base de données pointe directement vers le nom du service Docker Compose (`db`) :

```ini
DB_CONNECTION=mysql
DB_HOST=db
DB_PORT=3306
DB_DATABASE=agrigest
DB_USERNAME=agrigest_user
DB_PASSWORD=agrigest_password
```

> **Explication** : Le serveur DNS interne de Docker résout automatiquement le nom d'hôte `db` vers l'IP interne du conteneur MySQL au sein du réseau `agrigest-network`.

---

## 7. US6 — Persistance des Données (Volumes Docker)

Pour éviter la perte des données de parcelles lors du redémarrage ou de la suppression des conteneurs, un volume nommé est configuré dans [`docker-compose.yml`](file:///c:/xampp/htdocs/AgriGest/docker-compose.yml) :

```yaml
volumes:
  db_data:
    driver: local
```

Le dossier `/var/lib/mysql` du conteneur `agrigest-db` y est lié. Ainsi, les données persistent de manière autonome sur la machine hôte indépendamment du cycle de vie des conteneurs.

---

## 8. US7 — Guide d'Exécution et de Validation

### Étape 1 : Démarrage des Conteneurs
Lancez les services en mode détaché (background) :
```bash
docker compose up -d --build
```

### Étape 2 : Exécution des Migrations et Seeders
Générez les tables et les données initiales de parcelles dans le conteneur applicatif :
```bash
docker compose exec app php artisan migrate:fresh --seed
```

### Étape 3 : Accès à l'Application
Ouvrez votre navigateur web à l'adresse :
👉 **`http://localhost:8000`**

### Étape 4 : Test de Persistance des Données
1. Ajoutez ou modifiez une parcelle via l'interface web ou les seeders.
2. Stoppez et supprimez les conteneurs :
   ```bash
   docker compose down
   ```
3. Redémarrez les conteneurs :
   ```bash
   docker compose up -d
   ```
4. Rechargez `http://localhost:8000` : **Toutes les parcelles et données sont conservées intactes !**

---

## 9. Guide des Commandes Utiles

- **Afficher les conteneurs en cours d'exécution** :
  ```bash
  docker ps
  ```
- **Consulter les logs des services** :
  ```bash
  docker compose logs -f
  ```
- **Accéder au terminal du conteneur applicatif** :
  ```bash
  docker compose exec app bash
  ```
- **Arrêter les conteneurs** :
  ```bash
  docker compose stop
  ```
- **Supprimer les conteneurs et les réseaux** :
  ```bash
  docker compose down
  ```
- **Supprimer les conteneurs ET les volumes de données (remise à zéro)** :
  ```bash
  docker compose down -v
  ```

---
*Projet AgriGest — Déploiement Conteneurisé avec Docker & Docker Compose.*
