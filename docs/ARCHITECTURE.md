# Architecture du covoiturage régional

L’application rend des pages HTML avec Symfony 7.4 et Twig. Symfony Security gère la session et les autorisations. Doctrine ORM et Doctrine Migrations gèrent le schéma MySQL 8. Docker Compose fournit le serveur web, PHP et MySQL pour reproduire le lancement.

```mermaid
flowchart TD
    B[Navigateur] --> C[Contrôleurs Symfony et formulaires]
    C --> T[Pages Twig]
    C --> S[Services métier]
    S --> R[Dépôts Doctrine]
    R --> DB[(MySQL 8)]
    S --> G[Service de géocodage et itinéraire]
    G --> N[Nominatim]
    G --> O[OSRM]
```

## Responsabilités

- Les contrôleurs convertissent les requêtes en formulaires validés, vérifient les droits et appellent les services métier. Twig affiche les résultats et les erreurs en français.
- Les services métier publient et annulent les trajets, réservent des portions et vérifient l’éligibilité aux avis. Les dépôts Doctrine fournissent les trajets, leurs étapes et leurs réservations.
- Le back-office est accessible aux administrateurs. Les opérations de gestion qui affectent la disponibilité passent par les mêmes services que les parcours publics.
- L’intégration cartographique géocode les villes et calcule la distance routière. Le prix proposé reste modifiable par le conducteur. Les appels réseau restent en dehors des transactions de réservation.

## Réservation et concurrence

Dans une transaction MySQL, le service verrouille la ligne du trajet avant de lire les réservations actives. Il vérifie le statut, l’ordre des étapes et l’occupation de chacun des segments parcourus. Il enregistre la réservation ainsi que le montant du paiement simulé avant de valider la transaction. Les annulations et les modifications de trajet prennent le même verrou avant toute lecture de disponibilité. Ce verrou sérialise les écritures d’un même trajet tout en permettant de réserver des trajets différents en parallèle.

Les tests métier vérifient le calcul des portions et des prix, les annulations et les avis. Un test d’intégration MySQL utilise deux connexions pour exercer la concurrence sur la dernière place. Les tests fonctionnels couvrent les formulaires et les autorisations.

## Interface

Les pages publiques affichent la recherche, les détails des trajets et les profils. Après connexion, les passagers accèdent à leurs réservations et les conducteurs à leurs trajets et listes de passagers. L’application utilise des formulaires HTML avec protection CSRF pour les modifications et une redirection après succès. Le périmètre initial repose sur une interface web Twig sans API publique.
