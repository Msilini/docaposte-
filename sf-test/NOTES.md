
\## 1. Design Choices



\### DTOs

J'ai utilisé des Data Transfer Objects (`CreateProductDTO`, `UpdateProductDTO`) pour séparer la logique métier des entités Doctrine. Cela permet :

\- Une validation claire des données entrantes via le composant Validator.

\- Une meilleure maintenabilité et évolutivité de l'API.

\- Une protection contre les modifications directes des entités depuis les requêtes HTTP.



\### Service `SkuGenerator`

Le service est stateless, ce qui le rend :

\- Facilement testable (pas de dépendances).

\- Réutilisable dans différents contextes.

\- Prévisible et sécurisé grâce à `random\_bytes()`.



\### Architecture

\- Utilisation de contrôleurs REST simples avec Tag.

\- Injection de dépendances via le constructeur pour respecter l'inversion de contrôle.

\- Utilisation de `Uuid` comme identifiant pour plus de robustesse et sécurité.



---



\## 2. Risks or Drawbacks



\- Collisions de SKU : bien que peu probable, le format `PROD-XXXX-XXXXXX` pourrait générer des doublons si le random est trop court.

\- Absence de pagination: l’API ne prévoit pas de liste de produits ni de pagination, ce qui peut poser problème à grande échelle.

\- Pas d’authentification : toute personne peut accéder ou modifier les produits, ce qui est risqué en production.

\- Pas de gestion des erreurs globales : les erreurs sont gérées localement, ce qui peut rendre le code difficile à maintenir.



---



\## 3. Preparing for High-Traffic Production



\### Performance

\- Ajouter un cache HTTP (Varnish, CDN) pour les requêtes GET.

\- Utiliser Doctrine lazy loading et éviter les requêtes inutiles.

\- Mettre en place un système de pagination et de filtrage.



\### Sécurité

\- Ajouter une authentification (JWT ou OAuth).

\- Valider les entrées avec des DTOs et des contraintes strictes.

\- Protéger contre les injections SQL et les attaques XSS.



\### Scalabilité

\- Utiliser un système de queue (Symfony Messenger + RabbitMQ) pour les traitements lourds.

\- Déployer derrière un load balancer.

\- Monitorer avec des outils comme Blackfire, Sentry ou Datadog.



\### Résilience

\- Ajouter des tests automatisés (unitaires et fonctionnels).

\- Mettre en place des backups réguliers de la base de données.

\- Utiliser des environnements de staging pour tester les déploiements.






