# Covoiturage régional

Projet pour le sujet 3 du PFE Challenge d’Education Media Company. Des conducteurs publient des itinéraires entre villes marocaines. Un passager peut réserver une portion du parcours, avec un paiement simulé.

## Démarrer

Git, Docker et le plugin Docker Compose v2 sont nécessaires.

~~~sh
git clone https://github.com/chekraouidriss/regional-carpooling.git
cd regional-carpooling
./bin/demarrer --wait
~~~

Ouvrez http://127.0.0.1:8080. Les migrations et la démo s’installent automatiquement. Pour la première recherche, choisissez Agadir → Marrakech à la date du lendemain de l’installation. Les comptes `conducteur@demo.example`, `passager@demo.example` et `admin@demo.example` utilisent la valeur locale `DEMO_PASSWORD` du fichier `.env.compose.local`. [Guide d’installation et dépannage](INSTALL.md)

## Niveaux couverts

| Niveau | Fonctionnalités disponibles |
|---|---|
| 1 · Modéliser | Modèle Doctrine, migrations MySQL, données de démo et back-office pour consulter les objets principaux et ajouter des villes. |
| 2 · Règles | Capacité par segment, réservations concurrentes sur MySQL, remboursement simulé lors des annulations et avis réciproques après la portion. |
| 3 · Produit | Inscription, connexion et déconnexion, cumul conducteur/passager, recherche par ville et date, historiques, passagers et profils publics avec avis. |
| 4 · API externe | Géocodage Nominatim, itinéraire OSRM, carte et proposition de tarifs par segment à 0,50 DH/km. |
| 5 · Livraison | Docker Compose avec PHP, Apache et MySQL, migrations et démo automatiques et installation vérifiée depuis un clone public neuf. |

## Tests et structure

Depuis l’environnement démarré :

~~~sh
docker compose --env-file .env.compose.local exec -T -e CARPOOL_MYSQL_TEST=1 web vendor/bin/phpunit
~~~

La CI vérifie PHP, Twig et YAML, exécute le test de concurrence sur MySQL et un parcours HTTP, puis audite les dépendances Composer. Le [guide d’installation](INSTALL.md) détaille les commandes locales et le test HTTP sur un clone jetable.

- `src/` contient les contrôleurs Symfony, entités, services métier et accès aux données.
- `templates/` et `public/` contiennent l’interface française Twig, les styles et l’aperçu cartographique.
- `migrations/` et `tests/` contiennent les migrations et les tests.
- `docs/` décrit le [modèle](docs/MODELE.md), les [décisions métier](docs/DECISIONS.md), l’[architecture](docs/ARCHITECTURE.md) et la [sécurité](docs/SECURITE.md).

## Services cartographiques et limites

Les appels sont déclenchés par le bouton de prévisualisation du conducteur, à partir des villes du catalogue. Les réponses sont mises en cache côté serveur et la démo limite chaque service à un appel par seconde sur l’installation. Les URL des services sont configurables. Les tarifs se saisissent aussi manuellement. [Politique Nominatim](https://operations.osmfoundation.org/policies/nominatim/) · [Politique du serveur OSRM](https://routing.openstreetmap.de/about.html) · [Politique des tuiles OpenStreetMap](https://operations.osmfoundation.org/policies/tiles/)

La publication accepte de deux à cinq étapes. Pour changer un itinéraire publié, le conducteur peut annuler et republier. Les profils publics affichent le nom et les avis. La démo utilise des comptes locaux et un paiement simulé. Le guide couvre l’installation locale de démonstration.
