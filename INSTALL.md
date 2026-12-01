# Installation

## Prérequis

- Git, Docker Engine ou Docker Desktop, et le plugin Docker Compose v2.
- Un terminal compatible POSIX. Sous Windows, utiliser WSL avec Docker.
- Un accès réseau à GitHub, au registre d’images et à Packagist pendant la construction.

## Démarrer depuis un clone propre

~~~sh
git clone https://github.com/chekraouidriss/regional-carpooling.git
cd regional-carpooling
./bin/demarrer --wait
~~~

Ouvrir http://127.0.0.1:8080. Docker démarre d’abord MySQL, applique les migrations, initialise la démo puis démarre Apache. Le script génère les secrets dans le fichier local ignoré par Git, `.env.compose.local`. Il les réutilise aux démarrages suivants.

Le premier trajet de démonstration part d’Agadir à 9 h le lendemain de l’initialisation. Recherchez Agadir → Marrakech, ou Marrakech → Casablanca à la date correspondante. Les horaires sont affichés en heure du Maroc.

## Comptes de démonstration

| Compte | Adresse |
|---|---|
| Administration | `admin@demo.example` |
| Conductrice du trajet Agadir → Marrakech → Casablanca | `conducteur@demo.example` |
| Conducteur d’Essaouira → Agadir | `conducteur2@demo.example` |
| Passagère | `passager@demo.example` |
| Passager | `passager2@demo.example` |

Les comptes partagent le mot de passe local `DEMO_PASSWORD`, généré au premier lancement. Lisez sa valeur dans votre fichier `.env.compose.local`.

## Contrôles

Vérifier le schéma, exécuter la suite PHPUnit avec MySQL, puis auditer les dépendances verrouillées :

~~~sh
docker compose --env-file .env.compose.local exec -T web php bin/console doctrine:schema:validate
docker compose --env-file .env.compose.local exec -T -e CARPOOL_MYSQL_TEST=1 web vendor/bin/phpunit
docker compose --env-file .env.compose.local exec -T web composer audit --locked
~~~

Le test HTTP modifie volontairement les trajets et réservations de démo. Lancez-le sur un clone et un volume isolés, juste après l’initialisation :

~~~sh
python3 tests/parcours_http.py http://127.0.0.1:8080 .env.compose.local
~~~

## Dépannage

- Si le port 8080 est déjà pris, lancez `HTTP_PORT=8081 ./bin/demarrer --wait` et ouvrez http://127.0.0.1:8081.
- Pour diagnostiquer un service, utilisez `docker compose --env-file .env.compose.local ps`, puis `docker compose --env-file .env.compose.local logs web`.
- Si la suggestion d’itinéraire est indisponible, saisissez les tarifs manuellement. L’accès aux API publiques dépend du réseau et de leurs quotas.
- Pour arrêter l’application en conservant sa base et ses comptes, utilisez `docker compose --env-file .env.compose.local down`. Conservez le fichier local de configuration avec le volume MySQL correspondant.
