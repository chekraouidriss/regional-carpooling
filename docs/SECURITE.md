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
