# Notes du binôme

**Binôme :** ERIC ANDRIAMAMPANDRY RABETOKOTANY  et NICOLAS MANDRESY HAJAHARIMANANA
**Groupe B / classe :** P18

## Répartition du travail

| Niveau | Personne A | Personne B |
|---|---|---|
| 1 | R1, R3, R4 | Non réalisé |
| 2 | R5, R7 | R8 à R12 non réalisés |
| 3 | R13 | R14 à R15 non réalisés |

## Architecture choisie

Classes créées dans `src/` et rôle de chacune (une ligne par classe).

- `DemandeValidation.php` : validation des règles R1, R3 et R4.
- `SejourSaison.php` : coefficients saisonniers R5 et séjour minimal R7.
- `Annulation.php` : pénalité R13 et annulation logique.

## Cas limites repérés (au moins 5)

| N° | Exigence | Cas limite | Décision prise | Comment vérifié |
|---|---|---|---|---|
| 1 | | | | |

## Table de décision de l'annulation

| Jours avant l'arrivée | Hors haute saison | Haute saison |
|---|---|---|
| 14 ou plus | 0 % | R14 non implémenté |
| 7 à 13 | 30 % | R14 non implémenté |
| 2 à 6 | 70 % | R14 non implémenté |
| 0 ou 1, ou arrivée dépassée | 100 % | R14 non implémenté |

## Réponses aux questions

1. 
2. 

## Bogue le plus instructif

Cinq lignes : le symptôme, la cause, la correction.
