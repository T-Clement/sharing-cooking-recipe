# Architecture

## Stack

Frontend :
- Expo
- React Native
- TypeScript
- Expo Router

Backend :
- Laravel
- PostgreSQL

## Structure

apps/
├── api/
└── app/

## Principes

- API REST JSON
- mobile en priorité
- web avec Expo Web
- monolithe Laravel
- pas de microservices

## Modèle métier

User
Space
Recipe
Theme
Menu
ShoppingList


## Questions ouvertes

### Partage / Space

Le modèle exact de partage reste à préciser.

À déterminer avant d'implémenter les espaces :
- ce qui appartient directement à un utilisateur ;
- ce qui est partagé dans un espace ;
- si thèmes et menus suivent le même modèle que les recettes.



## Décisions

### Recipe / Space

Une recette appartient à son auteur.

Elle peut être partagée dans plusieurs espaces
via une relation N:N.


### Import

Priorité au JSON-LD Schema.org Recipe.

Toujours conserver :
- URL source
- texte original des ingrédients

### Offline

Uniquement la liste de courses au départ.