# Mini API PHP – Authentication

## Description
Ce projet est une mini API développée avec PHP.

Elle permet de vérifier l'email et le mot de passe d'un utilisateur et de retourner le résultat de la connexion au format JSON.

## Technologies utilisées
- PHP
- JSON
- Postman

## Fonctionnalités
- Récupération de l'email et du mot de passe avec POST.
- Vérification des identifiants.
- Retour d'un message de succès.
- Retour d'un message d'erreur.

## API Endpoint

| Méthode | URL |
|---|---|
| POST | `/login.php` |

## Exemple de requête

**Body – x-www-form-urlencoded**

| KEY | VALUE |
|---|---|
| email | votre_email |
| password | votre_mot_de_passe |

## Réponse en cas de succès

```json
{
  "status": true,
  "message": "Connexion validée avec succès"
}
```

## Réponse en cas d'échec

```json
{
  "status": false,
  "message": "Email ou mot de passe incorrect"
}
```

## Installation

1. Cloner le projet :

```bash
git clone https://github.com/USERNAME/mini-api-php.git
```

2. Accéder au dossier :

```bash
cd mini-api-php
```

3. Démarrer le serveur PHP :

```bash
php -S localhost:8000
```

4. Tester avec Postman :

```text
http://localhost:8000/login.php
```

Utiliser la méthode POST.

## Auteur
**Yassin Wannassi**

Étudiant en 3ème année Licence MDW – ISET Sidi Bouzid.

## Licence
Projet éducatif réalisé dans le cadre de l'apprentissage du développement d'API avec PHP.
