# Journal d'usage de l'IA individuel

**Nom et prénom :** RABETOKOTANY ANDRIAMAMPANDRY JEMISON ERIC
**Numéro étudiant :** ETU4297
**Binôme avec :** HAJAHARIMANANA MANDRESY NICOLAS (ETU4227)

## Journal

| N° | Heure | Outil et modèle | Demande (résumé en une phrase) | Réponse : gardée, modifiée ou rejetée | Vos modifications | Vérification faite (jeu d'essai, relecture) | Hash du commit |
|---|---|---|---|---|---|---|---|
| 1 | 14h20 | Copilot SDK dans VS Code | Implémenter les règles R1, R3 et R4 | Modifiée | Validation stricte des dates avec `Dates::lire`, capacité arrondie au-dessus, vérification adulte et durée | Tests de date invalide, surcharge, absence d'adulte et 31 nuits | `d0d0545` |
| 2 | 15h14 | Copilot SDK dans VS Code | Implémenter uniquement les saisons R5 et le séjour minimal R7 | Gardée pour R5/R7, R6 écartée | Création de `SejourSaison`, pas de logique R6 ni R8 à R12 | Bornes saisonnières et minima 1, 3, 5 nuits validés | `5ad779d` |
| 3 | 16h23 | Copilot SDK dans VS Code | Ajouter R13 puis R14 sans toucher aux règles de la personne B | Modifiée | Calcul R13 conservé ; seuils R14 doublés seulement pour une arrivée de coefficient 150 | Pénalités 0, 30, 70, 100 % hors saison et haute saison | `51c34c4` |

## Bilan personnel

1. J'ai vérifié les résultats proposés de l'IA plutôt que de copier ses suggestions sans test.
2. J'ai compris que R5 classe chaque nuit selon ses bornes mensuelles, tandis que R7 choisit le minimum le plus fort.
3. R13 arrondit la pénalité avec des entiers ; R14 ne double les seuils que si la nuit d'arrivée est de haute saison.

## Déclaration

- [x] Ce journal est complet : tous les usages de l'IA qui ont influencé mon travail y figurent.
- [x] Je peux expliquer l'ensemble du code livré.
