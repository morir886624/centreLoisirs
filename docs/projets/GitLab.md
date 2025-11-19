Title: Gestion de projet avec GitLab  
Author: Abdul Moeid MORIR
Date de création : 18/09/2025

------

**Sommaire :**  
------  
> [TOC]


## Objectif
Étant donné que GitLab est une plateforme sur laquelle nous pouvons stocker des versions de notre code, nous pouvons toujours utiliser ses autres outils pour créer et suivre des plans, ce qui nous aide à utiliser un programme avec plusieurs fonctions au lieu d'utiliser plusieurs programmes.

## 1. Créer et gérer un ticket 
Les tickets représentent les tâches ou problèmes à résoudre dans un projet, pour un tiket on dit aussi (issue).

### Création d'un ticket 
1. Rendez-vous dans votre projet GitLab.
2. Ouvrez le menu **Issues > New issue**.
3. Remplissez les champs :
   - **Titre** : un titre simple et clair.  
   - **Description** : expliquez le besoin, le contexte ou les étapes.  

### Gérer un ticket :
Un ticket peut être complété avec plusieurs options pour être mieux organisé :  

- **Échéance ou Due date**  
  Permet de définir une date limite pour finir le travail.

- **Attribution ou Assignee**  
  Permet de désigner la personne responsable de la tâche.

- **Labels**  
  Permettent de classer les tickets par un thème, comme un bug ou une tâche prioritaire.

- **Poids ou Weight**  
il indique la complexité ou l’importance du ticket.


## 2. Créer et gérer une étape ou Milestone 

Les milestones ou étapes regroupent plusieurs tickets par exemple on peut regrouper plusieurs tâches de développement dans une étape.

### Création d'une étape 
1. Rendez-vous dans **Issues > Milestones > New milestone**.  
2. Donnez un **titre**.   
3. Ajoutez une **description**.  
4. Définissez une **date de début** et une **date de fin** elles permettent aussi de suivre la progression d’un projet par objectifs. 

### Associer des tickets à une étape 
1. Ouvrez un ticket existant.  
2. Dans la barre latérale, sélectionnez la **Milestone**.  
3. Répétez cette opération pour tous les tickets associés, si nécessaire.


## 3. Visualiser l’avancement d’un projet 

Pour voir l’avancement d’un projet, GitLab propose deux manière.  

### Tableau Kanban ou Issue Boards 
Le tableau Kanban permet de voir les tickets sous forme de colonnes **Open**, **En cours** et **Closed**.
- Chaque colonne représente un état du travail et on peut glisser et déposer les tikets pour changer leur statut.  
- Cette vue est très utile pour les méthodes agiles et le suivi quotidien.
- les colonnes sont aussi personnalisables.

![Diagramme de Gantt du projet](./media/kanban.png)


### Barre d’avancement des étapes 
- Pour chaque Milestone, GitLab affiche une barre de progression.  
- Elle montre le pourcentage de tickets fermés par rapport au total et cela permet de voir rapidement si l’équipe avance comme prévu.
- Le bar est situé sur la page de la Milestone.  

![Diagramme de Gantt du projet](./media/barre.png)