# Sécurité

Les actifs à protéger sont les comptes, les trajets, les réservations, les avis, la disponibilité des places et les accès au back-office. Les acteurs sont les visiteurs, les membres, les administrateurs et les services cartographiques. Les mesures ci-dessous font partie de la conception et leur vérification est prévue pendant l’implémentation.

| Menace STRIDE | Risque | Mesure prévue et vérification |
|---|---|---|
| Usurpation | Accès à un compte par essais répétés | Hachage Symfony Security, limitation des tentatives, messages de connexion génériques, rotation de session |
| Altération | Modification d’une réservation ou de son prix | Contrôle de propriété, validation serveur, montant calculé côté serveur, même verrou MySQL par trajet |
| Répudiation | Annulation contestée | Conserver acteur, statut et horodatage des transitions significatives |
| Divulgation | Exposition du courriel ou des données de réservation | Nom public et avis sur le profil, accès aux participants autorisés, journaux sans données sensibles |
| Déni de service | Recherche coûteuse et indisponibilité cartographique | Pagination, index SQL, limite des entrées, cache et délais d’attente pour les services externes |
| Élévation de privilèges | Attribution frauduleuse du rôle administrateur | Rôles fixés côté serveur et autorisations testées sur les routes et sur chaque objet |

## Protection web et exploitation

- Formulaires validés par Symfony Validator, jetons CSRF pour les écritures, échappement Twig et requêtes Doctrine paramétrées.
- HTTPS en production, cookies HttpOnly, Secure et SameSite, politique CSP compatible avec la carte et en-têtes de sécurité.
- Variables de déploiement injectées hors de Git, dépendances verrouillées et auditées, processus web non privilégié et MySQL accessible sur le réseau interne.
- Aucun traitement de données de carte bancaire. Le paiement simulé stocke uniquement le montant et son état.
- Les appels cartographiques utilisent des hôtes configurés côté serveur. Ils transmettent les villes et coordonnées nécessaires au calcul. Ils s’exécutent en dehors des transactions.

## Risques résiduels et revues

L’inscription ouverte permet la création de comptes abusifs. Les quotas cartographiques peuvent limiter le prix suggéré et la carte. Le formulaire conserve une saisie manuelle du prix.

La revue intermédiaire couvre la connexion, les contrôles d’accès et la concurrence sur MySQL. La revue de livraison reprend ces contrôles, examine les dépendances et recense les résultats et corrections au regard de l’OWASP Top 10.

## Revue intermédiaire

Le parcours de connexion a été vérifié avec un compte créé dans l’interface, puis relu sur une nouvelle requête avec le cookie de session. Deux connexions MySQL ont ensuite tenté de réserver la même dernière place. Une seule a été confirmée, et la capacité a pu être réutilisée sur le segment adjacent.

La validation Doctrine a révélé des noms d’index divergents. Une migration a aligné ces noms et la validation est passée. La vérification de livraison a également confirmé le refus d’accès au back-office pour un passager connecté.

## Revue de livraison

La revue s’appuie sur l’[OWASP Top 10 2025](https://top10.owasp.org/2025/). Les tests de livraison ont démarré Symfony et MySQL depuis un clone public neuf, appliqué les migrations et exécuté les tests de concurrence et le parcours HTTP.

| Risque OWASP | Résultat et limite |
|---|---|
| A01 Contrôle d’accès | Rôles sur les routes privées, requêtes d’historique bornées au compte et contrôle des participants à une réservation. Le parcours HTTP vérifie le refus d’accès au back-office. |
| A02 Configuration | Compose lance Symfony en mode production, publie Apache sur la boucle locale et garde MySQL sur le réseau Docker. Les en-têtes HTTP sont testés. Un déploiement public requiert une terminaison HTTPS correctement configurée. |
| A03 Chaîne d’approvisionnement | Fichier de verrouillage Composer versionné. Audit exécuté sans avis de sécurité signalé au moment de la vérification. Les images de base et références d’actions suivent des balises et peuvent évoluer. |
| A04 Cryptographie | Symfony Security hache les mots de passe. Les secrets Docker sont générés dans un fichier local ignoré, avec des permissions privées. Les comptes de démonstration partagent un mot de passe local. |
| A05 Injection | Les requêtes métier utilisent des paramètres SQL. Les formulaires sont vérifiés côté serveur et les modèles Twig échappent les données affichées. |
| A06 Conception | Le serveur calcule les montants, contrôle la capacité par segment et prend le verrou SQL du trajet pour réserver ou annuler. Le test concurrent a exercé ce verrou sur MySQL 8. |
| A07 Authentification | Connexion avec limitation des essais, session et messages génériques. Déconnexion par POST avec CSRF. La démo ne comporte pas de vérification d’adresse électronique ni de récupération de mot de passe. |
| A08 Intégrité | Les migrations contrôlent les clés étrangères et l’unicité des avis. Les écritures métier passent par les services et vérifient le CSRF. Les ressources Leaflet utilisent des empreintes d’intégrité. |
| A09 Journalisation | Les annulations conservent leur état, leur auteur fonctionnel et leur date. Aucun dispositif d’alerte centralisé n’est installé. |
| A10 Exceptions | Les échecs des API cartographiques laissent la saisie manuelle disponible. Les échecs métier sont traités en français et les erreurs imprévues utilisent le mode production. |
