# Analyse du PFE Challenge EMC — Covoiturage régional

## Cadre

Travail individuel, avec usage de l’IA autorisé. Le rendu est attendu le mercredi 2 décembre 2026 à 22 h, heure du Maroc. L’objectif interne est de terminer à 20 h 30.

La stack officielle est Symfony 7.4, PHP 8.2 ou supérieur, MySQL 8, Doctrine ORM et Doctrine Migrations. Le choix du front est libre. Les cinq niveaux sont cumulatifs. L’énoncé officiel prime sur les choix techniques de `prompt.md`.

Le dépôt doit être public, sur le compte GitHub du candidat. Le premier commit doit inclure le squelette Symfony. L’historique doit rester intact sur la branche principale, avec des commits ciblés poussés régulièrement, sans squash, rebase ni push forcé. Le dernier commit poussé avant l’échéance constitue la version évaluée. Dépôt prévu : `chekraouidriss/regional-carpooling`.

## Livrables

Dans le dépôt GitHub public :

- Application complète selon les niveaux atteints, schéma et migrations Doctrine, données de démonstration réalistes, historique Git complet.
- `README.md` avec le sujet, les niveaux atteints, les fonctionnalités opérationnelles, le travail restant et le lancement.
- `docs/MODELE.md` avec le diagramme de données et l’explication des choix.
- `docs/DECISIONS.md` avec les décisions et hypothèses datées, dont les réponses justifiées aux cinq questions du sujet.
- `tests/` avec les tests automatisés.
- `.env.example` avec les variables nécessaires, sans valeur secrète.
- Pour le niveau 5, environnement Docker lançant Symfony, le serveur web et MySQL en une commande. Migrations et démo automatiques ou en une commande. `INSTALL.md` couvre les prérequis, l’installation, les comptes de démonstration et le dépannage. Vérifier sur une machine propre.

Par courriel à `pfe@educationmedia.ma` :

1. Lien du dépôt GitHub public.
2. Sujet choisi, « Plateforme de covoiturage régional ».
3. Note conceptuelle d’une page au format PDF. Elle couvre le choix du sujet, le découpage du besoin, les choix d’architecture, l’ordre de développement, le rôle de l’IA et les suites envisagées avec une semaine de plus.
4. Pour le bonus, archive ZIP des traces IA, en pièce jointe ou par lien. Inclure `LISEZMOI.md` avec les outils et leurs usages, le contenu de l’archive et trois enseignements sur les gains, les erreurs et leur détection. Retirer les clés, mots de passe et données personnelles de l’archive et du dépôt.

## Acteurs et périmètre

- **Conducteur** : publie un trajet avec étapes et horaires ordonnés, véhicule, capacité et prix. Consulte ses trajets, les passagers et l’historique. Peut annuler un trajet et évaluer ses passagers après le parcours.
- **Passager** : recherche un trajet par ville de départ, ville d’arrivée et date. Réserve une portion ou le trajet complet avec paiement simulé. Peut annuler sa réservation et évaluer son conducteur après le parcours.
- Une personne peut cumuler les usages conducteur et passager. Le back-office gère les principaux objets du domaine. L’autorisation d’accès au back-office relève de la conception.

## Règles et cas à couvrir

- Une réservation référence deux étapes du même trajet, dans l’ordre du parcours. Contrôler la disponibilité sur chaque segment entre ces deux étapes. Deux portions adjacentes peuvent partager la même capacité. Couvrir les portions disjointes, adjacentes et qui se chevauchent, ainsi que les trajets complets.
- Vérifier et mettre à jour la disponibilité dans une même transaction. Tester sur MySQL deux réservations concurrentes pour la dernière place et vérifier qu’une seule est acceptée.
- Définir deux politiques d’annulation. Tester la restitution des places sur les bons segments, l’effet d’une annulation par le conducteur sur les réservations concernées et les demandes répétées ou concurrentes.
- Vérifier l’éligibilité aux avis après le trajet. Couvrir les demandes anticipées, les réservations annulées, les auteurs étrangers au trajet et les doublons.
- Pour une recherche de portion, traiter la date de départ à l’étape d’embarquement, notamment sur un parcours passant minuit. Consigner cette hypothèse dans le journal.
- Consigner cinq décisions motivées avant de figer l’implémentation : réutilisation d’une place libérée à une étape, calcul du prix d’une portion, modification d’un horaire ou suppression d’une étape après réservation, réservation de plusieurs places et conditions d’évaluation entre participants.
- Pour le niveau 4, géocoder les étapes avec Nominatim, calculer le parcours routier avec OSRM, proposer un prix selon la distance et afficher l’itinéraire sur une carte. Vérifier les conditions d’utilisation des services et prévoir le cas où leur réponse est indisponible.

## Barème et checklist

| Points | Critère | Vérification |
|---:|---|---|
| 15 | Historique Git | ☑ Dépôt public, commits explicites et réguliers, historique intact, progression poussée |
| 10 | Note conceptuelle | ☑ PDF d’une page couvrant les six points de la démarche |
| 10 | Modèle et décisions | ☑ Diagramme expliqué et réponses motivées aux cinq questions |
| 10 | Tests automatisés | ☑ Couverture des règles métier, notamment la réservation concurrente |
| 15 | Niveau 1 | ☑ Modèle, migrations, données de démonstration et back-office |
| 15 | Niveau 2 | ☑ Disponibilité par segment, transactions, annulations et avis |
| 10 | Niveau 3 | ☑ Comptes, recherche, réservation, espace conducteur, profils et avis |
| 7 | Niveau 4 | ☑ Nominatim, OSRM, prix suggéré et carte |
| 8 | Niveau 5 | ☑ Docker, initialisation en une commande, guide et essai sur une machine propre |
| **100** | **Total hors bonus** | |
| +15 | Traces IA | ☑ ZIP expurgé, `LISEZMOI.md` et preuves de vérification critique |

## Ordre de travail

1. Vérifier le dépôt distant et préparer le premier commit avec le squelette Symfony. Pousser tôt pour établir l’historique (15 points).
2. Concevoir le modèle des trajets et segments, documenter les cinq décisions, puis livrer migrations, démo et back-office (25 points avec la documentation et le niveau 1).
3. Implémenter les règles de capacité, annulation et avis et les vérifier par des tests métier et MySQL, dont la concurrence (25 points).
4. Livrer les parcours utilisateur du niveau 3. Préparer la note conceptuelle en parallèle pendant que les décisions sont récentes (20 points).
5. Intégrer Nominatim et OSRM, puis valider Docker et le guide depuis un environnement propre (15 points pour les niveaux 4 et 5 cumulés).
6. Vérifier le rendu attendu et préparer l’archive IA en collectant les traces au fil du travail (+15 points).

## Vérification de livraison

- Le dépôt GitHub public a été cloné sans identifiants. L’historique de `main` conserve les commits ciblés et leurs pushes. À la demande explicite du candidat, l’analyse a été commitée avant le squelette Symfony. L’énoncé prévoyait le squelette dès le premier commit.
- Le schéma Doctrine et les migrations ont été validés sur MySQL 8. La suite complète compte 32 tests et 64 assertions, y compris le test avec deux processus pour la dernière place.
- Le parcours HTTP sur un clone neuf couvre la connexion, les droits, la recherche, la réservation, les annulations, les avis et la déconnexion. La publication et la recherche d’un nouveau trajet ont aussi été vérifiées via HTTP.
- La demande cartographique Agadir–Marrakech a renvoyé un itinéraire GeoJSON, une distance de 246,1 km et un tarif. Les empreintes des ressources Leaflet concordent avec les fichiers servis.
- Le démarrage Docker a été testé dans un clone et sur un volume MySQL neufs, sur la machine de travail. GitHub Actions a également réussi les contrôles après le push du README.
- La note conceptuelle PDF d’une page et le ZIP expurgé ont été générés localement. Le courriel de soumission reste à envoyer avant l’échéance.
