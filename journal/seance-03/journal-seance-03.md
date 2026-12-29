# Journal de la séance 3 : point d'entrée unique et routage

|                               |                                                       |
| ----------------------------- | ----------------------------------------------------- |
| **Numéro ETU**                | 003087                                                |
| **Nom et prénom**             | ANDRIAMITENOVOLA RAMANANJATO Miaritsoa Safidy         |
| **Date**                      | 28-12-2026                                            |
| **Durée réelle**              |                                                       |
| **Dépôt public**              | https://github.com/Miaritsoa2424/m1-pret-materiel.git |
| **Chemin de ce journal**      | `journal/seance-02/journal-seance-02.md`              |
| **Dernier commit**            |                                                       |
| **Système et version de PHP** | Linux / php 8.4.28                                    |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence                                            | 1   | 2   | 3   | 4   |
| ----------------------------------------------------- | --- | --- | --- | --- |
| Lire une requête HTTP (méthode, chemin)               | ☐   | ☒   | ☐   | ☐   |
| Écrire une expression régulière simple                | ☐   | ☒   | ☐   | ☐   |
| Organiser du code en plusieurs fichiers               | ☐   | ☐   | ☒   | ☐   |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☒   | ☐   | ☐   | ☐   |
| Notions de sécurité d'un serveur web                  | ☐   | ☐   | ☒   | ☐   |

Notez aussi, en trois lignes, les trois défauts de la séance 2 que vous avez repérés à la fin du TP précédent.

- Scalabilite des fonctions 
- Traitement des formulaires

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées                                                                                                                                                                                     | Difficulté rencontrée                                                                                                                                                                                        | Solution trouvée                                                                                            |
| ----- | ------ | ----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------ | ----------------------------------------------------------------------------------------------------------- |
| 19:41 | 1      | Copie du contenue de index.php puis test des url:<br>URI et Chemin change par rapport au URl ajoute( / et /equipement ) . En ajoutant 3?q=cam, le serveur arrive a l'extraire et le mets dans requete |                                                                                                                                                                                                              |                                                                                                             |
| 20:02 | 1      | Ajouter une condition avant de creer une instance de pdo                                                                                                                                              |                                                                                                                                                                                                              |                                                                                                             |
| 20:15 | 2      | Completer les expressions regulieres manquantes                                                                                                                                                       | Difficulte a lire une expression reguliere                                                                                                                                                                   | Demander a un IA de lister toutes les significations des expressions regulieres dans le code                |
| 09:57 | 2      | Remplir les 4 trous dans router.php                                                                                                                                                                   | Verification si une expression suit un regex                                                                                                                                                                 | utiliser preg_match                                                                                         |
| 20:27 | 2      | Brancher le tout dans public/index.php                                                                                                                                                                | Toujours page introuvable meme si les ressources sont disponible car trim dans la fonction chemin courant supprime "/" du debut et fin,et sans le debut,preg macth n'arrive pas a trouver la bonne ressource | Utilisation de rtrim dans la fonction chemin courant pour supprimer uniquement le "/" dans la fin su string |
| 21:00 | 3      | migrer l'application dans l'architecture attendu(implementation des fonctions dans le cahiers de charge)                                                                                              |                                                                                                                                                                                                              |                                                                                                             |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `/equipements` et `/equipements/` avant et après `rtrim` ? Pourquoi `public/` est-il passé en racine du serveur plutôt que `seance-03/` ?**

> Réponse : 
> Avant rtrim : Deux URI differents donc different chemin
> Apres rtrim : meme URI meme si le URL est `/equipements/`
> Parce que seul index.php serait le point d'entrer de l'utilisateur pour garantir la securite

**Partie 2 : que signifie l'opérateur `...` dans `$action(...)` ? Pourquoi distinguer 404 et 405 ? Quel est l'intérêt de convertir les paramètres en entiers à cet endroit ?**

> > Réponse : `...` : Inserer respectivement les elements d'un tableau en argument d'une fonction. 404 signifie que le ressource demandee n'est pas disponible mais 405 s'agit d'un appel avec une fausse methode. C'est de centraliser dans un seul point le traitement, mais il reste quand meme des failles puisque dans d'autre ressource, on peut utiliser autre variable et non du int

**Partie 3 : combien de fichiers PHP sont accessibles directement depuis le navigateur ? Que contenait chaque ancienne page que vous avez désormais écrit une seule fois ?**

> Réponse : un seul fichier PHP est accessible, public/index.php. Avant, chaque page contenait la connexion à la base, l'inclusion du header et du footer, et son titre. Les couleurs des états étaient aussi répétées dans 3 fichiers. Maintenant, la connexion, la mise en page et les couleurs sont écrites une seule fois.

**Partie 5 : quelle règle d'architecture déduisez-vous pour les fichiers de configuration, les mots de passe et les bases de données ?**

> Réponse :

---

## 3. Tests du routeur (partie 4)

| Test                                     | Résultat observé                                                | Conforme à l'attendu ? |
| ---------------------------------------- | --------------------------------------------------------------- | ---------------------- |
| `GET /`                                  | 200, Affiche le tableau de bord                                 | Oui                    |
| `GET /equipements/`                      | 200, Supprime le dernier / et affiche la liste des equipements  | Oui                    |
| `GET /equipements/3?q=x`                 | 200, Detail d'un equipement et ignore le parametre de recherche | Oui                    |
| `GET /equipements/999`                   | 404, Equipement indisponible                                    | Oui                    |
| `GET /equipements/abc`                   | 404, Ressource indisponible                                     | Oui                    |
| `POST /equipements`                      | 405, Méthode non autorisée pour cette adresse.                  | Oui                    |
| `GET /prets/3/retour`                    | 405, Méthode non autorisée pour cette adresse.                  | Oui                    |
| `POST /prets/3/retour` (prêt déjà rendu) |                                                                 |                        |
| `GET /index.php`                         | 404, Page introuvable.                                          | Oui                    |

---

## 4. Expérience de la partie 5 : exposer la base

- **Adresse testée et code obtenu pour `/pret.sqlite` avec la base dans `public/`** : Le navigateur telecharge directement le fichier sqlite
- **Codes obtenus pour `/src/db.php`, `/templates/layout.php`, `/data/pret.sqlite` avec la base remise dans `data/`** : 404,404,404
- **Explication du risque** : n'importe qui peut télécharger la base et lire les noms et les e-mails des emprunteurs
- **Règle d'architecture retenue** : aucun fichier contenant des identifiants et donnees confidentiels dans public

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : 2/1
- **Essai seul avant le prompt (durée, résultat)** : 
- **Prompt envoyé** : Donne moi la signification de chaque bout de regex
- **Réponse retenue (résumé)** : ^: debut de l'URL, $: fin, \d+: un ou plusieurs chiffres
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** : 
- **Apprentissage (une phrase, avec vos mots)** : 

### Échange n° 2

- **Partie / niveau** : 2/1
- **Essai seul avant le prompt (durée, résultat)** :15mn , Recherche de condition pour le matching entre chemin demande et chemin existant en faisant un egalite entre string
- **Prompt envoyé** : Comment verifier si une expression respecte une expression reguliere en php
- **Réponse retenue (résumé)** : Utilisation de preg_match
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** : Documentation php
- **Apprentissage (une phrase, avec vos mots)** : preg_match pour la verification regex


### Échange n° 3

- **Partie / niveau** : 2/1
- **Essai seul avant le prompt (durée, résultat)** :
- **Prompt envoyé** : Que signifie array_shift et array_map dans php?
- **Réponse retenue (résumé)** : array_shift : Suppression du premier element d'un tableau, Array_map: appliquer une fonction a chaque element d'un tableau
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** : Documentation php
- **Apprentissage (une phrase, avec vos mots)** : 

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : C
- **Démarche suivie** : Creer une fonction ecrire_requete_log dans helpers, Appeler la fonction dans repartir
- **Résultat** (captures dans `journal/seance-03/captures/`) : Oui
- **Limites constatées** : Les codes de reponse sont limites.

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Définissez le point d'entrée unique et indiquez le problème de la séance 2 qu'il résout**

> 

**2. Pourquoi `public/` est-il le seul dossier exposé par le serveur ?**

> Pour eviter l'acces au fichier confidentiel au client

**3. Que contient `$_SERVER['REQUEST_URI']` et comment isole-t-on le chemin ?**

> Contient le lien complet demande par le client / Utilisation de parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH)

**4. Quelle différence entre une erreur 404 et une erreur 405 ?**

> 404 : Ressource inexistant / 405 : ressource existant mais mauvaise methode

**5. Quel est le rôle de `ob_start()` et `ob_get_clean()` dans la fonction `vue()` ?**

> ob_start() : creer une memoire tampon et enregistrer la sortie dans le memoire / `ob_get_clean()`: Copier le contenu du memoire tampon dans une variable puis nettoyer

**6. Deux défauts de l'organisation actuelle (fonctions globales, SQL dans les actions...)**

> - Redefinition des fonctions si une autre page en a besoin
> - 

---

## 9. Bilan

- **Une notion maintenant claire** : Fonctionnement des mapping des routes dans les framework
- **Une notion encore floue** :  regex
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) : 5%
- **Trois limites de mon code actuel (pour la séance 4)** :
  1. L'acces au donnee dans les actions
  2. dispersion des fonctions
  3.
- **Question à poser en début de séance 4** :

### Niveau perçu après la séance

| Compétence                                            | 1   | 2   | 3   | 4   |
| ----------------------------------------------------- | --- | --- | --- | --- |
| Lire une requête HTTP (méthode, chemin)               | ☐   | ☐   | ☐   | ☒   |
| Écrire une expression régulière simple                | ☐   | ☐   | ☒   | ☐   |
| Organiser du code en plusieurs fichiers               | ☐   | ☐   | ☒   | ☐   |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☐   | ☐   | ☐   | ☒   |
| Notions de sécurité d'un serveur web                  | ☐   | ☐   | ☒   | ☐   |

---

## 10. Liste de contrôle avant rendu

- [ ] `php init.php` recrée la base et `php -S localhost:8000 -t public` démarre l'application
- [ ] Aucun fichier PHP hors de `public/index.php` n'est accessible directement
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-03/` du dépôt public
- [ ] Captures dans `journal/seance-03/captures/`
- [ ] Sources placées dans `seance-03/`, commits poussés
- [ ] Tag `seance-03` créé et poussé
