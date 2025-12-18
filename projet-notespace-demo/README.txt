# 🎉 EventGo — Maquettes & Modélisation (Avant développement)

Ce document présente les **maquettes fonctionnelles** et la **modélisation** du projet *EventGo*, une application web permettant de consulter, gérer et s'inscrire à des événements.

📌 *Toutes les maquettes sont réalisées textuellement comme demandé, et peuvent être reproduites dans Figma.*  
📌 *Ce document correspond à la phase pré-développement exigée par l’enseignant.*

---

# 📌 1. Maquettes (Avant développement)

Les maquettes décrivent les **5 pages minimales obligatoires** :

- Accueil  
- Liste des événements  
- Détail d’un événement  
- Espace utilisateur  
- Inscription / Connexion  

Ces maquettes peuvent être reproduites sur Figma *à l’identique* avec des rectangles, du texte et des boutons.

---

# 🏠 1. Page Accueil

+--------------------------------------------------------------------------------+
| NAVBAR (noir, texte blanc) |
| - Logo : EventGo (à gauche) |
| - Liens : Accueil | Événements | Espace utilisateur |
| - Boutons : Connexion | Inscription (à droite) |
+--------------------------------------------------------------------------------+
| HERO (section centrale) |
| Titre : "Trouvez les meilleurs événements autour de vous" |
| Sous-titre : "Concerts, conférences, festivals, soirées… tout est ici." |
| Bouton : [ Voir les événements ] |
+--------------------------------------------------------------------------------+
| SECTION : Événements à venir |
| - Card 1 : |
| Concert DJ Snake |
| 25/03/2025 – Paris |
| Catégorie : Concert |
| [ Voir détails ] |
| |
| - Card 2 : |
| Conférence Cybersécurité |
| 02/04/2025 – Lyon |
| Catégorie : Conférence |
| [ Voir détails ] |
+--------------------------------------------------------------------------------+
| FOOTER |
| © 2025 EventGo | Mentions légales | CGU | Contact |
+--------------------------------------------------------------------------------+

yaml
Copier le code

---

# 📅 2. Page Liste des événements

+--------------------------------------------------------------------------------+
| NAVBAR |
+--------------------------------------------------------------------------------+
| Titre : Liste des événements |
| |
| BARRE DE RECHERCHE : [ Rechercher un événement ... ] |
| FILTRES : [ Aujourd’hui ] [ Cette semaine ] [ Catégorie ] |
+--------------------------------------------------------------------------------+
| LISTE D'ÉVÉNEMENTS |
| |
| - Événement 1 |
| Titre : "Concert Ziak – Caméléon Tour" |
| Date : 12/04/2025 – Marseille, Le Dôme |
| Catégorie : Concert |
| [ Voir le détail ] |
| |
| - Événement 2 |
| Titre : "Hackathon 24h du Code" |
| Date : 15/05/2025 – Paris |
| Catégorie : Tech |
| [ Voir le détail ] |
+--------------------------------------------------------------------------------+
| PAGINATION (facultative) : < 1 2 3 > |
+--------------------------------------------------------------------------------+

yaml
Copier le code

---

# 🔍 3. Page Détail d’un événement

+--------------------------------------------------------------------------------+
| NAVBAR |
+--------------------------------------------------------------------------------+
| [ ← Retour aux événements ] |
+--------------------------------------------------------------------------------+
| Titre : Concert "Ziak - Caméléon Tour" |
| Date : 12/04/2025 – 20h00 |
| Lieu : Le Dôme, Marseille |
| Catégorie : Concert |
| Organisateur : admin@eventgo.com |
+--------------------------------------------------------------------------------+
| Description : |
| Retrouvez Ziak en tournée à Marseille pour une soirée explosive. |
| Un show unique avec des invités surprises. |
+--------------------------------------------------------------------------------+
| Places disponibles : 89 / 500 |
+--------------------------------------------------------------------------------+
| SI NON CONNECTÉ : |
| [ Se connecter pour s’inscrire ] |
| |
| SI CONNECTÉ ET PAS INSCRIT : |
| [ M'inscrire à cet événement ] |
| |
| SI DÉJÀ INSCRIT : |
| [ Se désinscrire ] |
+--------------------------------------------------------------------------------+

yaml
Copier le code

---

# 👤 4. Page Espace utilisateur

+--------------------------------------------------------------------------------+
| NAVBAR |
+--------------------------------------------------------------------------------+
| Titre : Mon espace utilisateur |
+--------------------------------------------------------------------------------+
| MES INFORMATIONS |
| - Nom : Bryan |
| - Email : bryan@example.com |
+--------------------------------------------------------------------------------+
| MES ÉVÉNEMENTS CRÉÉS |
| [ + Créer un événement ] |
| |
| - Card événement créé : |
| Conférence "IT Day 2025" |
| 18/06/2025 – Saint-Denis |
| [ Modifier ] [ Supprimer ] |
+--------------------------------------------------------------------------------+
| MES INSCRIPTIONS |
| - Card inscription : |
| Concert Ziak – 12/04/2025 |
| Marseille, Le Dôme |
| [ Voir ] [ Se désinscrire ] |
+--------------------------------------------------------------------------------+

yaml
Copier le code

---

# 🔐 5. Pages Connexion & Inscription

## 🔑 Connexion

+-------------------------------------------------------------+
| Connexion |
+-------------------------------------------------------------+
| Email : [ _______________________ ] |
| Mot de passe : [ _______________________ ] |
| [ ] Se souvenir de moi |
| |
| [ Se connecter ] |
| |
| Pas encore de compte ? [ S'inscrire ] |
+-------------------------------------------------------------+

shell
Copier le code

## 📝 Inscription

+-------------------------------------------------------------+
| Inscription |
+-------------------------------------------------------------+
| Nom : [ _______________________ ] |
| Email : [ _______________________ ] |
| Mot de passe : [ _______________________ ] |
| Confirmer : [ _______________________ ] |
| |
| [ Créer un compte ] |
| |
| Déjà un compte ? [ Se connecter ] |
+-------------------------------------------------------------+

yaml
Copier le code

---

# 🧠 2. Modélisation

---

## 🧩 2.1 Entités

### **User**
- id : int  
- email : string  
- password : string  
- nom : string  

Relations :
- 1 user → N événements créés  
- 1 user → N inscriptions  

---

### **Event**
- id  
- titre  
- description  
- dateDebut  
- dateFin  
- lieu  
- placesMax  
- dateCreation  

Relations :
- ManyToOne → User (organisateur)  
- ManyToOne → Category  
- OneToMany → Inscription  

---

### **Category**
- id  
- nom  

Relations :
- 1 catégorie → N événements  

---

### **Inscription**
- id  
- dateInscription  
- statut  

Relations :
- ManyToOne → User  
- ManyToOne → Event  

---

## 🔗 2.2 Relations & cardinalités

User 1 -------- N Event (créés)

User 1 -------- N Inscription
Event 1 ------- N Inscription
→ relation User N ---- N Event via Inscription

Category 1 ---- N Event

yaml
Copier le code

---

# 📁 3. Conclusion

Ce document contient :

✔ Les **5 maquettes obligatoires**  
✔ La **structure complète des pages**  
✔ La **modélisation complète**  
✔ Les **relations UML textuelles**  

👉 Prêt pour dépôt GitHub  
👉 Conforme aux attentes du professeur  
👉 Valide comme document “pré-développement”
https://drive.google.com/drive/folders/1q8x8Rboflgx8xTZVgh8PsXrRHQ87sWuA?usp=drive_link
