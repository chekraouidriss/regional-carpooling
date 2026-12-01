# Modèle de données

```mermaid
erDiagram
    ACCOUNT ||--o{ VEHICLE : possede
    ACCOUNT ||--o{ RIDE : conduit
    VEHICLE ||--o{ RIDE : equipe
    RIDE ||--|{ RIDE_STOP : comprend
    CITY ||--o{ RIDE_STOP : localise
    RIDE ||--o{ BOOKING : accueille
    ACCOUNT ||--o{ BOOKING : reserve
    RIDE_STOP ||--o{ BOOKING : embarquement
    RIDE_STOP ||--o{ BOOKING : debarquement
    BOOKING ||--o{ REVIEW : autorise
    ACCOUNT ||--o{ REVIEW : redige
    ACCOUNT ||--o{ REVIEW : recoit
```

## Entités et contraintes

| Entité | Champs métier principaux | Contraintes |
|---|---|---|
| Compte | Courriel normalisé, nom public, hash du mot de passe, rôles | Courriel unique |
| Véhicule | Propriétaire, libellé, capacité | Capacité positive |
| Ville | Nom, coordonnées facultatives | Nom canonique unique |
| Trajet | Conducteur, véhicule, capacité offerte, statut | Capacité positive et bornée par le véhicule |
| Étape | Trajet, ville, position, instant de passage, prix du segment suivant en centimes de dirham | Position unique par trajet, heures strictement croissantes |
| Réservation | Trajet, passager, étapes de départ et d’arrivée, quantité, montant figé, état et état du paiement simulé | Quantité positive, départ strictement avant l’arrivée, étapes du même trajet |
| Avis | Réservation, auteur, destinataire, note, texte facultatif | Un avis par auteur et réservation, note de 1 à 5 |

## Disponibilité

Une portion occupe chaque segment dont la position est comprise entre le départ inclus et l’arrivée exclue. L’occupation correspond à la somme des quantités des réservations actives. La disponibilité de la portion est le minimum des capacités restantes sur ses segments. Le service calcule cette valeur sous verrou du trajet avant de confirmer une réservation. La recherche peut afficher une estimation calculée avant ce verrou.

Les prix sont stockés en entiers pour éviter les erreurs d’arrondi. Les instants sont stockés en UTC et convertis en heure du Maroc pour la saisie et l’affichage. Les clés étrangères, index et contraintes simples sont posés par les migrations. Les services vérifient les règles portant sur plusieurs lignes. La suppression d’objets déjà utilisés est remplacée par une annulation ou une désactivation afin de conserver l’historique.
