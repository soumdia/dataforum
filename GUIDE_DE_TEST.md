# Guide de test : Data Forum en local

## 1. Démarrer

1. Ouvrez le panneau **XAMPP** et démarrez **MySQL** (Apache n'est pas nécessaire).
2. Double-cliquez sur **`demarrer-local.bat`** à la racine du projet.
   Le navigateur s'ouvre sur <http://127.0.0.1:8000>. Gardez la fenêtre noire ouverte : la fermer arrête le site.

La base MySQL s'appelle `dataforum` (visible dans phpMyAdmin : <http://localhost/phpmyadmin>).

## 2. Comptes de démonstration

Mot de passe commun : **`password`**

| Compte | Rôle | Ce qu'il permet de tester |
|---|---|---|
| `admin@dataforum.test` | Administrateur | Validation des inscriptions, nomination du comité, mise à la une, journal (`/admin`) |
| `comite@dataforum.test` | Comité (statistique + machine learning) | Relecture des propositions, signalements |
| `membre@dataforum.test` | Membre validé | Lecture, recherche, favoris, parcours, propositions |
| `attente@dataforum.test` | Inscription en attente | Écran « compte en attente » ; à valider avec l'admin |

Les 333 fiches, les 4 projets, le glossaire et les parcours sont **publiés d'office** : c'est le contenu de référence.
Seules les nouvelles propositions des membres passent par le comité.

## 3. Scénarios à dérouler

### A. Le parcours d'un membre (`membre@dataforum.test`)
- [ ] L'espace membre affiche la recherche, les fiches récentes et les parcours.
- [ ] **Fiches** : le catalogue liste les 333 fiches ; filtrer par catégorie fonctionne.
- [ ] Ouvrir une fiche au code « à tester » (ex. *Jointures SQL*, *GCN*, *Docker*) : le badge « Code non exécuté : à tester » et l’encadré d’avertissement s’affichent, aucune sortie n’est montrée ; les onglets SQL, Java ou Bash fonctionnent.
- [ ] Ouvrir **Charger un fichier CSV** : la fiche lit `ventes_magasins.csv`, un lien permet de télécharger le fichier.
- [ ] Ouvrir une fiche de visualisation (ex. *Histogrammes, densités et boîtes à moustaches*) : le graphique produit par le code s’affiche sous la sortie, en Python comme en R.
- [ ] **Projets** : ouvrir *Prédire le prix des logements en Californie*. Basculer Python / R en haut de page (toutes les étapes changent), copier le code d’une étape, télécharger le script complet et le CSV, puis l’exécuter chez vous.
- [ ] **Jeux de données** (depuis l’espace membre) : les 7 fichiers sont décrits et téléchargeables.
- [ ] **Parcours** : lancer *Prévoir dans le temps* ou *Comparer des groupes* ; chaque parcours commence par le chargement du CSV et propose en bas le projet qui applique la démarche.
- [ ] Ouvrir une fiche (ex. *ANOVA*) : basculer **Python / R**, lire les explications liées aux lignes, copier le code, imprimer.
- [ ] Rechercher `xgbost` (faute volontaire) : « Vouliez-vous dire XGBoost ? » apparaît.
- [ ] Rechercher `RF` ou `ACP` : les synonymes sont compris.
- [ ] Ajouter une fiche aux favoris, puis la retrouver dans l'espace membre.
- [ ] **Parcours** : cocher des étapes, la progression est mémorisée.
- [ ] **Glossaire** : survoler ou tabuler un terme souligné dans une fiche affiche sa définition.

### B. Proposer du contenu, puis le faire valider
1. En **membre** : sur une fiche, en bas, section « Une variante à proposer, une erreur à signaler ? », cliquez sur **Ajouter une variante**.
   Choisissez R ou Python, collez un code, une explication, cochez la confidentialité, envoyez.
   - [ ] La proposition apparaît dans **Mes contributions** avec le statut « En attente ».
   - [ ] Essayez de coller une fausse clé (`api_key = "abc123secret"`) : l'envoi est bloqué.
2. Déconnectez-vous, connectez-vous en **comité** : menu **Comité → Soumissions**.
   - [ ] La proposition est là, avec le badge « Votre domaine » si elle relève de la statistique ou du ML.
   - [ ] Choisissez **Valider** et enregistrez.
3. Revenez en **membre** :
   - [ ] La proposition est « Publiée » et une notification est arrivée.
   - [ ] Sur la fiche, onglet du langage choisi : « 2 variantes R » (Référence / Contribution 1).
4. Refaites l'exercice avec **Demander des corrections** puis **Refuser** : le membre voit le motif.
5. Proposez aussi une **nouvelle fiche** (menu **Contribuer**) : une fois validée, elle apparaît dans le catalogue.

### C. Signaler une erreur
- [ ] En membre, sur une fiche : « Signaler une erreur ».
- [ ] En comité : **Comité → Signalements**, traiter avec une note.

### D. Administration (`admin@dataforum.test`, puis `/admin`)
- [ ] **Tableau de bord** : bloc « À traiter » (inscriptions, variantes, nouvelles fiches, signalements : chaque carte est cliquable), bloc « Utilisation du site » (comptes, comité, fiches, catégories, consultations, favoris).
- [ ] Graphiques : fiches par catégorie (menu : objectif / étape / outil / domaine), activité par semaine, comptes (état / profil / rôle), contributions et signalements ; tableaux des fiches les plus consultées et des dernières décisions.
- [ ] **Cloche** en haut à droite : notifications de nouvelle inscription, nouvelle variante ou fiche proposée, erreur signalée. Faites une action en membre (proposition, signalement) : la notification arrive en moins de 30 secondes.
- [ ] Menu **Propositions à relire** (avec compteur) et **Retour au site**.
- Les comptes « Membre démo 1 à 8 » et leurs consultations sont fictifs : ils servent à remplir le tableau de bord.
- [ ] **Utilisateurs** : valider `attente@dataforum.test` ; se connecter ensuite avec ce compte, il a accès au site.
- [ ] Nommer un membre au comité en choisissant ses domaines.
- [ ] **Fiches** : mettre une fiche « À la une », elle apparaît dans l'espace membre.
- [ ] **Journal d'activité** : chaque décision précédente y figure (qui, quoi, quand, pourquoi).

### E. Inscription d'un vrai nouveau compte
- [ ] Déconnecté, cliquez sur **Créer un compte** et remplissez le formulaire.
- [ ] Les e-mails ne partent pas en local : le lien de vérification est écrit à la fin de
      `storage/logs/laravel.log` (cherchez `verification-email`). Copiez-le dans le navigateur.
- [ ] Le compte reste « en attente » jusqu'à sa validation par l'administrateur.

### F. Confort
- [ ] Thème clair / sombre (icône lune), affichage mobile (réduisez la fenêtre).
- [ ] Raccourcis sur une fiche : `T` (thème), `1` à `5` (sections), `C` (copier).

## 4. Repartir de zéro

Pour effacer vos essais et retrouver l'état initial (fiches + comptes de démonstration) :

```
C:\xampp\php\php.exe artisan migrate:fresh --seed
```

## 5. Notez ce qui ne va pas

Pour chaque problème : la page (adresse), le compte utilisé, ce que vous avez fait, ce que vous attendiez.
Une capture d'écran aide beaucoup.
