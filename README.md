# TOYEBANA — MVP réseau social

**Créé par Charité BARALONGA**

Cette première version transforme les maquettes fournies en une application web PHP/MySQL avec de vraies données persistantes.

## Fonctionnalités incluses

- Inscription et connexion avec `password_hash` / `password_verify`
- Sessions sécurisées et protection CSRF sur les formulaires
- Fil d'actualité avec publications texte et catégories
- Réactions J'aime et commentaires
- Profils, présentation et abonnements
- Liste des membres
- Signalements TOYEBANA SAFE
- Espace d'administration pour traiter les signalements
- Interface responsive ordinateur / mobile

## Ce qui n'est pas encore inclus

Cette livraison est un **MVP fonctionnel**, pas encore la version complète du réseau social. Les éléments suivants restent à développer et tester dans des phases dédiées : messagerie temps réel, notifications push, photos/vidéos et stockage média, traduction complète FR/PT/EN, SHORTS, LIVE, appels/vidéo, MATCH, paiements Premium, portefeuille et retraits. Ne présente pas le portefeuille comme un vrai compte bancaire.

## Prérequis

- PHP 8.1 ou supérieur
- Extensions PHP `pdo_mysql` et `mbstring`
- MySQL 8.0 ou MariaDB 10.5+
- Serveur web Apache avec `mod_rewrite` non requis pour cette version

## Installation locale / hébergement

1. Crée une base MySQL nommée `toyebana`.
2. Importe `database/schema.sql` dans phpMyAdmin ou MySQL.
3. Copie `config.example.php` en `config.php`.
4. Remplace les paramètres DB par les identifiants de ta base.
5. Configure le document root du site sur le dossier `public/`.
6. Ouvre le site dans ton navigateur et crée ton compte.
7. Donne le rôle administrateur à ton compte en exécutant dans phpMyAdmin :

```sql
UPDATE users SET role='admin' WHERE email='TON-EMAIL';
```

8. Déconnecte-toi puis reconnecte-toi pour que le rôle soit rechargé dans la session.

## GitHub

Téléverse le contenu de ce dossier dans le dépôt existant `charitehb44-dev/TOYEBANA`. N'ajoute jamais `config.php`, les mots de passe, les clés API ou des données de vrais utilisateurs.

## Sécurité / mise en production

- Utilise HTTPS.
- Utilise un compte MySQL dédié avec uniquement les droits nécessaires.
- Garde `config.php` hors du dépôt Git.
- Configure des sauvegardes de la base.
- Ajoute une politique de confidentialité, des conditions d'utilisation et un processus de modération avant d'ouvrir les inscriptions au public.
- Fais réaliser un audit de sécurité avant de traiter des données personnelles sensibles ou des paiements.
