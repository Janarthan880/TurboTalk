# 🚗 TurboTalk

TurboTalk est un mini-blog dédié aux passionnés d’automobiles.  
Il permet de publier des articles, commenter, liker et rechercher du contenu.  
Le projet est développé en **Symfony 5.4** avec **MySQL** et **Redis**.

---

## 📌 Fonctionnalités principales

- 👤 Gestion des utilisateurs (inscription, connexion, rôles)
- 📝 CRUD complet pour les articles (ajout, modification, suppression, affichage)
- 💬 Ajout et gestion des commentaires
- 👍 Système de likes basé sur **Redis (NoSQL)**
- 🔎 Recherche d’articles (avec logs stockés en Redis)
- 🖼️ Upload d’images pour les articles
- 🔒 Sécurité assurée via Symfony Security et Twig (protection contre XSS, CSRF…)

---

## 🛠️ Stack technique

- **Backend** : Symfony 5.4 (PHP 8.x)
- **Base de données relationnelle** : MySQL
- **Base NoSQL** : Redis (likes & logs)
- **Front-end** : Twig, Bootstrap
- **Serveur local** : WAMP / Symfony CLI
- **Gestion des dépendances** : Composer

---

## 📂 Installation et lancement

1. **Cloner le projet**
   ```bash
   git clone https://github.com/ton-compte/turbotalk.git
   cd turbotalk
