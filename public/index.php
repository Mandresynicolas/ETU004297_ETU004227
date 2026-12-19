<?php
declare(strict_types=1);

// Lancer : php -S localhost:8000 -t public   (depuis le dossier du projet)
require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Base;
use Bungalows\Dates;
use Bungalows\DemandeValidation;
use Bungalows\SejourSaison;
use Bungalows\RemiseTaxeAcompte;
use Bungalows\Annulation;

Flight::set('flight.views.path', __DIR__ . '/../app/views');

/**
 * Affiche la page. Variables transmises à la vue (toutes facultatives) :
 *   saisie    : tableau des champs du formulaire, pour les réafficher
 *   resultat  : ['erreurs' => [textes], 'lignes' => [[libellé, valeur], ...],
 *                'detail' => [[nuit, prix], ...], 'reservable' => true|false]
 *   message   : ['type' => 'ok' | 'erreur', 'texte' => '...']
 */
function page(array $extra = []): void
{
    $db = Base::ouvrir();
    Flight::render('accueil', $extra + [
        'bungalows' => $db->query('SELECT * FROM bungalow ORDER BY id')->fetchAll(),
        'reservations' => $db->query('SELECT r.*, b.nom AS bungalow FROM reservation r JOIN bungalow b ON b.id = r.id_bungalow ORDER BY r.arrivee, r.id')->fetchAll(),
        'jour' => jourDuFormulaire(),
        'saisie' => [],
        'resultat' => null,
        'message' => null,
    ]);
}

/** Lit les champs du formulaire de demande de séjour. */
function demande(): array
{
    $d = Flight::request()->data;
    return [
        'id_bungalow' => (int) $d->id_bungalow,
        'nom_client' => trim((string) $d->nom_client),
        'email' => trim((string) $d->email),
        'arrivee' => (string) $d->arrivee,
        'depart' => (string) $d->depart,
        'adultes' => (int) $d->adultes,
        'enfants' => (int) $d->enfants,
    ];
}

/** Date du jour du formulaire (simulation). Par défaut : la vraie date du jour. */
function jourDuFormulaire(): string
{
    $jour = (string) (Flight::request()->data->jour ?: Flight::request()->query->jour);
    return $jour !== '' ? $jour : date('Y-m-d');
}

Flight::route('GET /', fn () => page());

Flight::route('POST /devis', function (): void {
    $demande = demande();
    $jour = jourDuFormulaire();
    $db = Base::ouvrir();

    $erreurs = DemandeValidation::valider($demande, $jour, $db);

    if ($erreurs === []) {
        $nombreNuits = count(Dates::nuits($demande['arrivee'], $demande['depart']));
        $minimum = SejourSaison::minimumNuits($demande['arrivee'], $demande['depart']);
        if ($nombreNuits < $minimum) {
            $erreurs[] = 'Séjour trop court : ' . $minimum . ' nuits minimum pour cette période.';
        }
    }

    if ($erreurs !== []) {
        page([
            'jour' => $jour,
            'saisie' => $demande,
            'resultat' => ['erreurs' => $erreurs, 'lignes' => [], 'detail' => [], 'reservable' => false],
            'message' => ['type' => 'erreur', 'texte' => 'Demande refusée'],
        ]);
        return;
    }

    $devis = RemiseTaxeAcompte::devis($demande, $jour, $db);

    $texteRemise = $devis['remise_pourcentage'] === 0
        ? 'aucune'
        : $devis['remise_type'] . ' ' . $devis['remise_pourcentage'] . ' % : ' . number_format($devis['remise'], 0, ',', ' ') . ' Ar';

    $lignes = [
        ['Nombre de nuits', $devis['nombre_nuits']],
        ['Sous-total', $devis['sous_total']],
        ['Remise', $texteRemise],
        ['Net', $devis['net']],
        ['Taxe de séjour', $devis['taxe']],
        ['Total', $devis['total']],
        ['Acompte', $devis['acompte']],
    ];

    page([
        'jour' => $jour,
        'saisie' => $demande,
        'resultat' => [
            'erreurs' => [],
            'lignes' => $lignes,
            'detail' => $devis['detail'],
            'reservable' => true,
        ],
        'message' => ['type' => 'ok', 'texte' => 'Demande acceptable'],
    ]);
});

Flight::start();
