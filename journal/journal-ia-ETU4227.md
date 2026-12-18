# Journal d'usage de l'IA individuel

**Nom et prénom :** HAJAHARIMANANA MANDRESY NICOLAS
**Numéro étudiant :** ETU4227
**Binôme avec :** RABETOKOTANY ANDRIAMAMPANDRY JEMISON ERIC (ETU4297)

## Journal

| N° | Heure | Outil et modèle | Demande (résumé en une phrase) | Réponse : gardée, modifiée ou rejetée | Vos modifications | Vérification faite (jeu d'essai, relecture) | Hash du commit |
|---|---|---|---|---|---|---|---|
| 1 | 16h30 | GitHub Copilot, MAI Code 2 Flash | Implémenter les remises, la taxe et l'acompte R8 à R12 | Modifiée | Utilisation d'une classe dédiée en entiers ariary, avec normalisation du courriel pour R9 | Exemples A, B, C, D, D2, E, F, G et H vérifiés | `23ba7b4` |
| 2 | 19/12 16h47 | GitHub Copilot, MAI Code 2 Flash | Ajouter R9 et R15 avec réservation sûre sous SQLite | Modifiée | Ajout d'une classe `ReservationSure`, vérifications avant et pendant la transaction, COMMIT/ROLLBACK | Réservation acceptée puis chevauchement confirmé par un second test | `553975d` |
| 3 | 19/12 16h48 | GitHub Copilot, MAI Code 2 Flash | Compléter les entrées du journal individuel ETU4227 | Modifiée | Ajout des règles R9/R15, des jeux d'essai et des hashes Git réels | Relu le fichier journal et vérifié les hashes dans `git log` | `553975d` |

## Bilan personnel (trois à cinq lignes)

1. J'ai compris que les remises ne se cumulent pas : seule la plus forte est appliquée, avec la remise de durée en cas d'égalité.
2. J'ai compris que la fidélité dépend du courriel normalisé et ne s'applique pas lorsqu'une nuit du séjour est de haute saison.
3. J'ai vérifié que la taxe couvre deux mille ariary par adulte sur les sept premières nuits seulement.
4. J'ai compris que R15 exige une transaction `BEGIN IMMEDIATE` couvrant à la fois le contrôle de disponibilité et l'insertion.
5. Les résultats doivent être vérifiés avec des jeux d'essai réels ; je reste responsable de chaque règle livrée.

## Déclaration

- [x] Ce journal est complet : tous les usages de l'IA qui ont influencé mon travail y figurent.
- [x] Je peux expliquer l'ensemble du code livré.
