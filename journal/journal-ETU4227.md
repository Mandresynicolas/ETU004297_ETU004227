# Journal de bord individuel (exemple rempli)

**Nom et prénom :** HAJAHARIMANANA MANDRESY NICOLAS
**Numéro étudiant :** ETU4227
**Binôme avec :** RABETOKOTANY ANDRIAMAMPANDRY JEMISON ERIC (ETU4297)

## Journal

| N° | Date et heure | Niveau | Tâche réalisée | Hash du commit | Jeu d'essai vérifié | Remarque |
|---|---|---|---|---|---|---|
| 1 | 18/12 15h20 | 1 | Condition de chevauchement entre deux périodes (R2) | `93c4bff` | Tableau à la main : 4 cas sur 4 | Dessin de deux segments fait sur papier avant de coder |
| 2 | 18/12 15h30 | 1 | Requête SQL de disponibilité, réservations confirmées | `93c4bff` | Ylang 13 → 15 janvier : refus | Réservation annulée encore bloquante, filtre sur le statut ajouté |
| 3 | 18/12 15h45 | 1 | Fermetures dans la disponibilité | `93c4bff` | Vanille 8 → 10 mars : accepté | Bornes identiques à celles des réservations |
| 4 | 18/12 16h05 | 2 | Séjour minimal (R7) | `541f9dc` | 24 → 27 décembre 2027 : refus | La boucle sur les nuits ne s'arrête pas à la première nuit de haute saison |
| 5 | 18/12 16h15 | 2 | Remises, non-cumul, fidélité (R8 à R10) | `541f9dc` | Exemples C, D, D2, E | Fidélité absente en haute saison, testée sur E |
| 6 | 18/12 16h30 | 2 | Taxe et acompte (R11, R12) | `541f9dc` | Exemples G et H | Acompte arrondi au millier supérieur |
| 7 | 19/12 | 3 | Comptage des séjours terminés et remise de fidélité (R9) | `23ba7b4` | Exemples C, D, D2 et E | Haute saison exclue et courriel normalisé en minuscules/sans espaces |
| 8 | 19/12 | 3 | Réservation sûre avec transaction (R15) | `553975d` | Réservation acceptée puis chevauchement refusé | Contrôle des conflits et insertion dans BEGIN IMMEDIATE avec COMMIT ou ROLLBACK |

## Relectures croisées

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | `91d2e6c` | Le contrôle de date mélange lecture et règle métier : séparer | `2a6b9c0` |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | | |
| 2 | `niveau-2` | `f6e07c3` |
| 3 | | |
