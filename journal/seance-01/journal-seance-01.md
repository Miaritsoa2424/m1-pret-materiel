# Journal de la séance 1 : HTML, CSS et Bootstrap

| | |
|---|---|
| **Numéro ETU** | 003087 |
| **Nom et prénom** | ANDRIAMITENOVOLA RAMANANJATO Miaritsoa Safidy |
| **Date** | 22-12-2026 |
| **Durée réelle** | |
| **Dépôt public** | https://github.com/Miaritsoa2424/m1-pret-materiel.git|
| **Chemin de ce journal** | `journal/seance-01/journal-seance-01.md` |
| **Dernier commit** | |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☒ | ☐ |
| Formulaire HTML | ☐ | ☐ | ☒ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☒ | ☐ | ☐ |
| Grille Bootstrap | ☒ | ☐ | ☐ | ☐ |
| Tests responsive | ☐ | ☒ | ☐ | ☐ |

---

## 2. Journal des étapes

Une ligne par étape, remplie pendant le travail.

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 08:00 | 1 | Creation du depot git, copie de liste.html, remplissage des trous dans liste.html, validation dans ValidateHTML | Le site de validation mentionne dans le tp n'est pas accessible | Utilisation de ValidateHTML |
| 08:22 | 2 | Copie du squellete de liste pour le formulaire, suppresssion de contenue de main, copie du contenue main, remplissage des types et nom des champ dans le formulaire, Test de la page dans le navigateur | | |
| 08:35 | 3 | Ajout des deux liens pour bootstrap et style css dans la page, Ajout du javascript de bootstrap, Ajout de style dans la bare de navigation selon cahier des charges, Ajout d'un composant simple depuis bootstrap pour tester l'import, Recherche de composant pour navigation retractable | | |
| 09:03 | 3 | Mise en page centre pour le main, Recherche dans le documentation, Utilisation de container-md | | |
| 09:10 | 3 | Ajout de class table pour tableau et class table-striped pour les surlignages, utilisation des class table-success/warning/danger dans les cellules d'Etat des equipements  | | |
| 09:21 | 3 | Ajout classe boutton pour le lien "Voir" avec contour bleu | | |
| 09:30 | 3 | Recherche de classe pour un champ large dans le formulaire, ajout du class mb-3 pour les champs, form-label pour les label et form-control pour les champs a remplir, ajout btn-primary pour l'enregistrement | | |
| 09:49 | 3 | Deplacer footer en dehors du conteneur, utiliser text-center text-muted pour centrer et griser le texte | | |
| 10:00 | 5 | Copier navigation et footer pour la creation de detail.html, utilisation de card pour le detail d'un equipement, ajout de badge de disponibilite, ajout hitoriques d'emprunts avec list-group | | |
| 10:20 | 6 | Ajouter champ data-bs-theme dans le html, ajouter boutton modification de theme dans la navigation, creer un code javascript pour changer la valeur de data-bs-theme au moment du clic sur le boutton de theme | | |



### Questions posées par le TP

**Partie 1 : à quoi sert `meta viewport` ? Pourquoi séparer `thead` et `tbody` ?**

> Réponse : La balise meta viewport sert à configurer l'affichage de la page en fonction de la taille du support utilisé, mais aussi à définir les paramètres de zoom.

Les balises thead et tbody permettent de séparer l'en-tête du tableau et son contenu variable. Cette séparation facilite l'application de styles différents aux deux parties. De plus, dans une application web dynamique, seul le contenu du tbody varie, tandis que le thead reste fixe.

**Partie 2 : quelle différence entre `id` et `name` ? Laquelle servira à PHP ?**

> Réponse : "id" sert de reference pour le DOM et "name" est l'identifiant du variable dans le formulaire. C'est "name" qui servira a PHP de recevoir le valeur du champ

**Partie 4 : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?**

> Réponse : La navigation se plie a 990px, c'est "navbar-expand-lg" qui gere a quel moment,la navigation vas se replier, en modifiant "lg" par une autre variable(md,xxl)

---

## 3. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : 1/Guidé
- **Essai seul avant le prompt** (durée, résultat) :
- **Prompt envoyé** : Dans HTML 5, a quoi sert les balises meta charset,view port et html lang?
Quelles sont les valeurs alternatives et qui sont obligatoires?
- **Réponse retenue** (résumé) : View port[Encodage de la page,comment le navigateur vas interpreter la page, Obligatoirement UTF-8], viewport[controle de l'affichage de la page selon le support utilise ], html lang [pour que le navigateur puisse interpreter la langue de la page]
- **Réponse rejetée ou modifiée**, avec la raison :
- **Vérification effectuée** (documentation, test dans le navigateur, validateur) :
- **Apprentissage** (une phrase, avec vos mots) : Ces balises garantissent l'accessibilite de la page sur different support

### Échange n° 2

- **Partie / niveau** : 6
- **Essai seul avant le prompt** : 0
- **Prompt envoyé** : Dans une page HTML utilisant bootstrap,comment ajouter un mode sombre?
Donne moi les etapes a suivre pour uniquement une page
- **Réponse retenue** : La balise data-bs-theme gere le mode, le javascript vient modifier la valeur de cette balise lors de du clic sur un boutton
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** : Ajout directement de data-bs-theme="dark" puis verification dans le navigateur si la page est en mode sombre
- **Apprentissage** : Utiliser data-bs-theme pour pouvoir modifier les themes, on doit le definir dans le css au cas ou on n'utilise pas bootstrap


---

## 4. Erreurs et corrections

| Symptôme ou message | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 5. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :A
- **Démarche suivie** : Test de la page en mode sombre,ajout de boutton,javascript qui change la valeur du data-bs-theme
- **Résultat** (captures dans `journal/seance-01/captures/`) : form-dark-mode.png
- **Limites constatées** : Redondance du code javascript sur le changement de theme

Pour le défi C (Tailwind), complétez la comparaison :

| Critère | Bootstrap | Tailwind |
|---|---|---|
| Nombre de classes sur la page liste | | |
| Lisibilité du HTML | | |
| Rapidité pour obtenir un premier résultat | | |
| Liberté de personnalisation | | |

---

## 6. Auto-évaluation finale (sans IA, de mémoire)

**1. Quatre balises sémantiques de structure et leur rôle**

> viewport : Mode d'affichage de la page selon la taille de l'ecran de l'tulisateur
lang : Permet au navigateur d'interpreter directement la page et dire a l'utilisateur sur quelle langue est la page
charset: mode d'interpretation du navigateur des teste dans la page


**2. Pourquoi associer `label` et champ avec `for` et `id` ?**

> Pour ameliorer l'experience utilisateur car si l'utilisateur clique sur le label, il sera directement rediriger sur le champ correpondant

**3. Effet de `col-md-6` à 500 px, puis à 900 px**

> A col-md-6 n'a plus d'effet a 500 px puisque l'ecran est en dessous du medium, et reprend la proporiete a 900px

**4. Différence entre `container` et `container-fluid`**

> 

**5. Priorité entre `style.css` et Bootstrap pour une même propriété**

> 

**6. Intérêt et coût d'un framework CSS**

> 

---

## 7. Bilan

- **Une notion maintenant claire** :
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) :
- **Question à poser en début de séance 2** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☐ | ☒ |
| Formulaire HTML | ☐ | ☐ | ☒ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☒ | ☐ | ☐ |
| Grille Bootstrap | ☐ | ☐ | ☒ | ☐ |
| Tests responsive | ☐ | ☐ | ☒ | ☐ |

---

## 8. Liste de contrôle avant rendu

- [x] Pages validées sans erreur
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-01/` du dépôt public
- [x] Captures à 360, 768 et 1280 px dans `journal/seance-01/captures/`
- [ ] Sources placées dans `seance-01/`, commits poussés
- [ ] Tag `seance-01` créé et poussé
