# Journal de la séance 2 : PHP à l'ancienne et SQLite

|  |  |
| :---- | :---- |
| **Numéro ETU** | 003087  |
| **Nom et prénom** | ANDRIAMITENOVOLA RAMANANJATO Miaritsoa Safidy  |
| **Date** | 22-12-2026 |
| **Durée réelle** | 5h |
| **Dépôt public** | https://github.com/Miaritsoa2424/m1-pret-materiel.git |
| **Chemin de ce journal** | `journal/seance-02/journal-seance-02.md` |
| **Dernier commit** | Seance 02 / Partie 8 : Ajout d'explications sur GET/POST, requêtes préparées, et organisation du code |
| **Système et version de PHP** | Linux / php 8.4.28  |

---

## 1\. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☐ | ☒ |
| Connexion et requêtes avec PDO | ☐ | ☒ | ☐ | ☐ |
| Requêtes préparées | ☐ | ☒ | ☐ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☒ | ☐ |
| Échappement et failles XSS | ☒ | ☐ | ☐ | ☐ |

---

## 2\. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
| :---- | :---- | :---- | :---- | :---- |
| 21:22  | 1 | Remplir les trous dans le schema propose, se documenter sur les attributs de PDO, configuration de PDO, remplir init.php, test avec php init.php | Trouver le curseur adequat pour recuprer les donnees retourner  | Se documenter |
|  22:25 | 2 | Copier le contenu dynamique, remplir les trous, creer une fonction pour les couleurs de badges dynamiques, test  |  |  |
| 22:48 | 3 | Dynamiser la section de selection d'equipement dans le formulaire, Ajouter dans une variable la liste des equipements, Boucler avec foreach dans le select , Realiser un filtre au noveau SQL pour uniquement recevoir les equipements disponibles, Recevoir la variable passer dans le lien, Essayer d'afficher, Rechercher uniquement l'equipement ayant l'id envoye, Ajouter une condition si l'utilisateur a envoye l'id, si oui,on affiche uniquement l'equipement de l'id sinon,afficher tous |  |  |
| 23:30 | 3 | Ajouter traitement.php pour la validation et l'insertion, Ajouter redirection vers traitement.php dans le formulaire, validation de donnees envoyes avec filter_var et verification des donnees obligatoires, Ajout d'une variable pour stocker les messages d'erreur |  |  |
| 23:54 | 3 | Creer une fonction pour verifier la disponibilite d'un equipement, Stocker dans un tableau associatif les contenus du formulaire, Envoyer vers le formulaire via get et redirecction en header location |  |  |
| 00:12 | 3 | Ajouter une condition sur les value de chaque champ pour afficher l'ancienne valeur inserer par l'utilisateur, Ajout de section pour afficher les messages d'erreurs |  |  |
| 00:19  | 3 | Dans traitement.php, ajout try catch pour la transaction, Insertion de la ligne de pret puis mise a jour de l'equipement | Realisation d'une transaction, entrer dans rollback or qu'aucune transaction n'est lance | Ajoute de beginTransaction |
|11:00| Utiliser la page formulaire.php et non traitement.php, Creer une fonction de validation des donnees en copiant les conditions dans traitement.php, Creation de la fonction save_pret en copiant la contenue de try/catch dans taitement.php, Utilisation Request method pour reconnaitre la requete d'entre dans la page, Orchestration des fonctions et erreurs, Enlever required pour les test de valeur vide cote serveur, SUpprimer traitement.php | | |
|11:40| Mise a jour des liens dans la barre de navigation | | |
|11:58| Partie 4 : Recevoir en get l'id de l'equipement puis inserer dans une variable, Creer une requete pour selectionner un equipement, Test de la requete, Creer une fonction php pour obtenir un equipement a l'aide de son id ,Tester la fonction avec en affichant le resultat avec var_dump| | |
|12:16| Integrer les variables dans le detail de l'equipement| | |
|12:20| Creer une requete pour recevoir l'historique d'emprunt| | |
|12:25| Creation de la fonction pour lister l'historique| | | 
| 12:40 | Integrer les variables dans la page pour l'historique | | |
| 12:43 | Ajouter une exception lors des id invalide ou introuvable | | |
| 12:55 | Ajouter condition d'affichage du boutton Emprunter | | |
| 13:00 | Echaper les textes | | |
| 13:20 | Factoriser les headers et footer | | |
| 16:24 | Ajout de champ de recherche par designation, rechercher un composant de recherche dans bootstrap, recevoir variable get, Ajouter une condition pour le choix du sql(avec ou sans filtre) | | ||
| 16:44 | Apres avoir tester avec '' OR '1'='1', tous les equipements se sont tous affiche. Ce scenario est du au fait que ' OR '1'='1 ajoutes une seconde condition, et 1=1 est toujours vrai donc la filtre prend tous les elements dans la table | | |
| 16: 46 | Preparer la requete au lieu de faire une concatenation | | |
| 16:48 | Supprimer l'echappement dans l'affichage de l'emprunteur | | |
| 16:50 | Le navigateur execute directement le script JS parcequ'il se trouve dans une balise et le navigateur l'interprete comme une balise | | |
| 17:00 | Ajouter un tableau de bord de bord dans index.php , creer la requete avec group by et count, trouver le composant bootstrap, integration | | |


### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `php init.php` lancé une première fois et une seconde fois ? Quel rôle joue `PDO::ERRMODE_EXCEPTION` ? Pourquoi le fichier `.sqlite` n'est-il pas versionné ?**

> Réponse : La premiere fois, il vient creer le fichier sqlite, la seconde fois apres verification, il ne cree plus.
PDO::ERRMODE_EXCEPTION definie le mode gestion des erreurs sql, ici, il vient emmetre une exception au cas ou il y a une erreur.
Puisqu'il a ete ajoute dans gitignore

**Partie 2 : quelle différence entre `<?= ... ?>` et `<?php echo ... ?>` ? Pourquoi `(int)` devant `$eq['id']` ?**

> Réponse : Ce sont les memes choses.
 Parce que $eq['id'] est retourné sous format texte depuis la base de donnees, on doit realiser un cast avant

**Partie 3 : que se passe-t-il à l'actualisation (F5) après un enregistrement ? Le résultat serait-il le même sans redirection ?**

> Réponse : apres F5, la page de liste est rechargee. Sans redirection, ca pourrait s'enregistrer une deuxieme fois.

**Partie 5 : combien de lignes étaient identiques entre vos pages avant la factorisation ? Quelle différence entre `include` et `require` ? Qu'y a-t-il de fragile dans le partage de variables entre fichiers ?**

> Réponse : 62 lignes etaient identiques avant / Les deux recopient les codes dans l'autre mais pour require, si le fichier est n'existe pas, la page ne se charge pas et induit une erreur. C'est le conflit entre deux variables de meme nom.

**Partie 6 : une requête préparée suffit-elle à elle seule à protéger l'application ? L'échappement HTML et la requête préparée sont-ils interchangeables ?**

> Réponse : Non, preparer une requete ne suffit pas,il faut aussi realiser un echappement a chaque contenue ajouter dans la page. Non, ce ne sont pas interchangeables car l'injection protege l'entrer dans la base de donnees tandis que l'echappement protege contre les attaques cotes affichage

---

## 3\. Tests du formulaire (partie 3\)

| Test | Résultat observé | Conforme au cahier des charges ? |
| :---- | :---- | :---- |
| Formulaire vide | L'enregistrement echou | Oui  |
| E-mail invalide | L'enregistrement echou et message d'erreur sur le champ | Oui  |
| Retour antérieur à la sortie | L'enregistrement echou et explication des erreurs sur la date | Oui  |
| Prêt valide : prêt enregistré, état de l'équipement modifié | Etat modifie | Oui |
| Actualisation (F5) après enregistrement | la liste se recharge, pas de nouveau prêt | Oui |
| Équipement déjà prêté, valeur du champ modifiée dans les outils de développement | L'enregistrement echou et message d'erreur sur le champ | Oui |

---

## 4\. Expériences de sécurité (partie 6\)

### Expérience A : injection SQL

- **Requête avec concaténation** (copiez la ligne de code) : SELECT * FROM equipements WHERE designation LIKE '%$q%' ORDER BY reference
 
- **Recherche normale** (valeur saisie et résultat) : "Ordinateur portable", Resultat : l'equipement Ordinateur portable s'est affiché  
- **Recherche `' OR '1'='1`** : requête obtenue, résultat affiché, explication :  SELECT * FROM equipements WHERE designation LIKE '%' OR '1'='1%' ORDER BY reference, La liste complete des equipements , OR ajoute une alternative a la condition et 1=1 est une condition toujours affirmative d'ou le fait que la liste s'affiche completement
- **Correction appliquée** (copiez la ligne de code) :  ```$sql = 'SELECT * FROM equipements WHERE designation LIKE :q ORDER BY reference';
  $stmt = $pdo->prepare($sql);
  $stmt->execute([':q' => $q]); ```
- **Résultat après correction** : ' OR '1'='1` : Aucun equipement s'affiche

### Expérience B : faille XSS

- **Ligne de code sans échappement** :  ```            <p class="card-text"> Emprunter par : <?= $equipement['emprunteur'] ?> </p>```

- **Valeur enregistrée** :  ```<script>alert('XSS')</script>```
- **Comportement observé dans la page** :  Dialog d'affichage dans le navigateur
- **Explication** :  Sans echapement, le navigateur execute la balise javascript
- **Correction appliquée et résultat** : Ajout d'un echapement

---

## 5\. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** :  1
- **Essai seul avant le prompt** (durée, résultat) :  17
- **Prompt envoyé** :  Dans le cas d'initialisation de connection vers sqlite,que signifie ces attributs?
$pdo = new PDO('sqlite:' . DB_FILE);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::___);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::___);
    $pdo->exec('PRAGMA foreign_keys = ON');
    return $pdo;
- **Réponse retenue** (résumé) :  Avant d'utliser l'instance de PDO, il faut configurer son comportement, notamment sur comment il vas gerer les erreurs(warning ou silence ou exception) mais aussi comment il va rendre les donnees
- **Réponse rejetée ou modifiée**, avec la raison :  
- **Vérification effectuée** (documentation PHP, test dans le navigateur, relecture du code) :  Recherche d'alternative possible sur les deux valeurs des attributs
- **Apprentissage** (une phrase, avec vos mots) : Configurer PDO avant utilisation et en mode developpement, on dois toujours etre sur le mode exception pour les erreurs niveaux base de donnees

### Échange n° 2

- **Partie / niveau** :  1 / 1
- **Essai seul avant le prompt** :  10
- **Prompt envoyé** :  Donne moi les curseurs pour exploiter les donnees issues de fecth assoc
- **Réponse retenue** :  fecth() : recuperer une seule ligne,fecthColumn(): recuperer une seule colonne, fecthAll(): recuperer tout le contenue en version tableau
- **Réponse rejetée ou modifiée** :  
- **Vérification effectuée** :  
- **Apprentissage** : Illuster le retour du requete avant de choisir quel curseur utilise


### Echange n° 3

- **Partie / niveau** :  3 / 1
- **Essai seul avant le prompt** :  15
- **Prompt envoyé** :  Comment realiser une validation de format d'email sur php?
- **Réponse retenue** :  la méthode recommandée pour vérifier le format d'une adresse e-mail est d'utiliser filter_var() avec le filtre FILTER_VALIDATE_EMAIL.
- **Réponse rejetée ou modifiée** :  
- **Vérification effectuée** :  Test directement de la validation d'email
- **Apprentissage** : PHP gere tres bien la validation de donnees avec filter_var,pas besoin de condition === ou regex

### Echange n° 4

- **Partie / niveau** :  3 / 1
- **Essai seul avant le prompt** :  
- **Prompt envoyé** :  Que peut filtrer avec filter_var?
- **Réponse retenue** :  MAIL, INT, FLOAT, BOOLEAN, URL, IP, MAC
- **Réponse rejetée ou modifiée** :  
- **Vérification effectuée** :  Test directement de la validation d'id equipement
- **Apprentissage** : PHP gere tres bien la validation de donnees avec filter_var,pas besoin de condition === ou regex


### Echange n° 5

- **Partie / niveau** :  4 / 3
- **Essai seul avant le prompt** :  9
- **Prompt envoyé** :  En php,comment je peux rediriger vers une code http precis
Par exemple, lors d'un traitement, si il y a un erreur, je veux afficher erreur 404
- **Réponse retenue** :  ```<?php

if ($erreur) {
    http_response_code(404);
    echo "Erreur 404 : Page introuvable";
    exit;
} ```
- **Réponse rejetée ou modifiée** :  
- **Vérification effectuée** :  Test directement dans le code avec et sans echo
- **Apprentissage** : Utiliser http_response_code pour definir le code HTTP retourné par le serveur.



---

## 6\. Erreurs et corrections

Message d'erreur PHP ou SQL copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
| :---- | :---- | :---- | :---- |
| PHP Fatal error:  Uncaught PDOException: SQLSTATE[HY000]: General error: 1 near "REFERENCE": syntax error in /home/miaritsoa/ITU/m1/Harmonisation_competences/m1-pret-materiel/seance-02/init.php:9
Stack trace:
#0 /home/miaritsoa/ITU/m1/Harmonisation_competences/m1-pret-materiel/seance-02/init.php(9): PDO->exec()
#1 {main}
  thrown in /home/miaritsoa/ITU/m1/Harmonisation_competences/m1-pret-materiel/seance-02/init.php on line 9  | Erreur de syntaxe pour reference  | REFERENCES au lieu de REFERENCE   | Se documenter des syntaxes du SGBD avant d'ecrire  |
| Base créée : 1 équipements | Utilisation de execute  | Utiliser fecthColumn pour recuperer la valeur dans une colonne | Se documenter |
|#0 /home/miaritsoa/ITU/m1/Harmonisation_competences/m1-pret-materiel/seance-02/traitement.php(80): PDO->rollBack()
#1 {main}
  thrown in /home/miaritsoa/ITU/m1/Harmonisation_competences/m1-pret-materiel/seance-02/traitement.php on line 80
[Wed Dec 23 00:23:49 2026] [::1]:58484 [500]: POST /traitement.php - Uncaught PDOException: There is no active transaction in /home/miaritsoa/ITU/m1/Harmonisation_competences/m1-pret-materiel/seance-02/traitement.php:80
Stack trace:
#0 /home/miaritsoa/ITU/m1/Harmonisation_competences/m1-pret-materiel/seance-02/traitement.php(80): PDO->rollBack()
#1 {main}
  thrown in /home/miaritsoa/ITU/m1/Harmonisation_competences/m1-pret-materiel/seance-02/traitement.php on line 80| Aucune transaction active or on realise un rollback |Ajouter beginTransaction pour debuter une transaction||
| Call to a member function fecthAll() on trueNULL | Erreur de syntaxe et toujours mettre execute hors de variable | | |
---

## 7\. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :  D
- **Démarche suivie** :  Creation de la requete avec group by, ajouter count, trouver un composant de tableau dans bootstrap, Integration de la page
- **Résultat** (captures dans `journal/seance-02/captures/`) :  
- **Limites constatées** : Les etats qui ne sont pas rattaches a un equipement ne s'affiche pas dans le tableau de bord

---

## 8\. Auto-évaluation finale (sans IA, de mémoire)

**1\. Différence entre GET et POST, avec un usage de chacun dans l'application**
GET est un protocole ou les parametres envoyes sont accessibles dans le lien tandis que post est un protocole ou les parametres sont caches. Dans l'application, GET nous sert par exemple pour rechercher un equipement mais pour la creation de pret, nous utilisant post pour securiser le procedure de pret.

**2\. Pourquoi une requête préparée plutôt qu'une concaténation ?**
Pour securiser l'application contre l'injection SQL

**3\. Rôle de `htmlspecialchars`, et faille évitée**

**4\. Pourquoi rediriger après un POST réussi ?**
Pour eviter que l'utilisateur redemande la meme requete, ce qui menerai a par exemple une double insertion

**5\. Différence entre `include` et `require`**
Include : Si le fichier n'est pas disponible, la page rechargera toujours mais ingnore juste le fichier introuvable
Require : Si le fichier est absent, la page arrete le chargement et affiche une erreur

**6\. Deux défauts de l'organisation actuelle du code (une page, un fichier)**
 - Scalabilite : Les fonctions sont dans la meme page que l'affichage, donc,si une autre page a besoin de la meme fonction, on doit la recree
 - Le traitement des formulaires doivent etre gere dans une autre fichier (traitement.php) pour eviter beaucoup de condition dans la page ce qui peut mener a plusieurs failles
---

## 9\. Bilan

- **Une notion maintenant claire** : GET/POST, Traitement avec PDO, Echappement, Include et require
- **Une notion encore floue** :  
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :  
- **Part du travail assistée par l'IA** (estimation en %) :  10%
- **Trois répétitions ou défauts repérés dans mon code actuel** (pour la séance 3\) : 1\. Scalabilite des fonctions 2\.Traitement des formulaires 3\.
- **Question à poser en début de séance 3** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☒ | ☐ |
| Connexion et requêtes avec PDO | ☐ | ☐ | ☒ | ☐ |
| Requêtes préparées | ☐ | ☐ | ☒ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☐ | ☒ |
| Échappement et failles XSS | ☐ | ☐ | ☒ | ☐ |

---

## 10\. Liste de contrôle avant rendu

- [x] `php init.php` recrée la base sans erreur  
- [x] Numéro ETU renseigné en tête de journal  
- [x] Journal placé dans `journal/seance-02/` du dépôt public  
- [x] Captures dans `journal/seance-02/captures/`  
- [x] Sources placées dans `seance-02/`, fichier `.sqlite` non versionné, commits poussés  
- [x] Tag `seance-02` créé et poussé