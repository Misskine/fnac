# Fnac - Gestion des Livres

## Description
Application web de gestion pour la Fnac permettant de gérer les clients, les livres, les employés, les achats et les locations de livres.

## Fonctionnalités

### Gestion des Clients
- Ajouter, modifier, supprimer des clients
- Rechercher des clients par nom, prénom, email, etc.

### Gestion des Livres
- Ajouter, modifier, supprimer des livres
- Gérer le stock et la disponibilité à la location
- Filtrer par titre, auteur, ISBN ou genre

### Gestion des Employés
- Ajouter, modifier, supprimer des employés
- Gérer les postes (Vendeur, Responsable, Caissier, Manager)

### Gestion des Achats
- Enregistrer les achats de livres par les clients
- Calcul automatique du prix total
- Décrémentation automatique du stock

### Gestion des Locations
- Enregistrer les locations de livres
- Gérer les retours de livres
- Suivi du statut (En cours / Terminé)

## Installation

1. Importer la base de données :
   ```sql
   mysql -u root -p < SQL/FnacGestion.sql
   ```

2. Configurer la connexion à la base de données dans `Models/Class.php` :
   ```php
   $url = "mysql:host=localhost;dbname=FnacGestion";
   $user = "root";
   $password = "root";
   ```

3. Démarrer un serveur PHP local :
   ```bash
   php -S localhost:8000
   ```

4. Accéder à l'application : `http://localhost:8000`

## Structure du projet

```
fnac-project/
├── index.php              # Point d'entrée principal
├── Controllers/
│   ├── Class.php          # Contrôleur principal
│   ├── home.php           # Page d'accueil
│   ├── gestion_client.php
│   ├── gestion_livre.php
│   ├── gestion_employe.php
│   ├── gestion_achat.php
│   ├── gestion_location.php
│   └── error.php
├── Models/
│   └── Class.php          # Modèle (connexion BDD + requêtes)
├── Vues/
│   ├── insert_client.php
│   ├── select_clients.php
│   ├── insert_livre.php
│   ├── select_livres.php
│   ├── insert_employe.php
│   ├── select_employes.php
│   ├── insert_achat.php
│   ├── select_achats.php
│   ├── insert_location.php
│   └── select_locations.php
├── SQL/
│   └── FnacGestion.sql    # Script de création de la BDD
└── images/                 # Icônes de navigation
```

## Technologies utilisées
- PHP 7+
- MySQL / MariaDB
- HTML5 / CSS3
- Architecture MVC simplifiée
# fnac-project
