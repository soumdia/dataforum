<?php

namespace App\Support;

use Illuminate\Support\Collection;

/**
 * Jeux de données d'exemple, communs aux fiches et aux projets
 * (fichiers dans public/datasets, téléchargeables par les membres).
 */
class Datasets
{
    public const ALL = [
        'iris.csv' => [
            'title' => 'Iris',
            'description' => 'Mesures des sépales et des pétales de 150 fleurs de trois espèces d’iris. Le jeu de référence pour apprendre la classification et l’ACP.',
            'rows' => 150,
            'columns' => 'longueur_sepale, largeur_sepale, longueur_petale, largeur_petale, espece',
            'source' => 'R. A. Fisher (1936), jeu intégré à R. Domaine public.',
            'format' => 'CSV, séparateur virgule',
        ],
        'titanic.csv' => [
            'title' => 'Passagers du Titanic',
            'description' => 'Classe, sexe, âge (enfant ou adulte) et survie des 2201 personnes à bord. Idéal pour les variables qualitatives, les tableaux croisés et la classification.',
            'rows' => 2201,
            'columns' => 'classe, sexe, age, survie',
            'source' => 'British Board of Trade (1912), jeu « Titanic » intégré à R. Domaine public.',
            'format' => 'CSV, séparateur virgule',
        ],
        'decathlon.csv' => [
            'title' => 'Décathlon',
            'description' => 'Performances de 41 athlètes aux dix épreuves du décathlon (Jeux olympiques 2004 et Décastar). Le jeu de référence de l’ACP à la française.',
            'rows' => 41,
            'columns' => 'athlete, 10 épreuves, classement, points, competition',
            'source' => 'Package R FactoMineR (Husson, Lê, Pagès). Licence GPL.',
            'format' => 'CSV, séparateur virgule',
        ],
        'logements_californie.csv' => [
            'title' => 'Logements en Californie',
            'description' => 'Recensement de 1990 : revenu, âge des logements, nombre de pièces, population et valeur médiane des logements de 20640 quartiers californiens.',
            'rows' => 20640,
            'columns' => 'revenu_median, age_median_logement, pieces_moyennes, chambres_moyennes, population, occupants_moyens, latitude, longitude, valeur_mediane',
            'source' => 'Pace et Barry (1997), StatLib, diffusé par scikit-learn. Domaine public.',
            'format' => 'CSV, séparateur virgule',
        ],
        'cancer_sein.csv' => [
            'title' => 'Diagnostic du cancer du sein',
            'description' => '30 mesures de noyaux cellulaires calculées sur 569 images de biopsies, avec le diagnostic (maligne ou bénigne).',
            'rows' => 569,
            'columns' => '30 mesures (rayon, texture, périmètre, aire…), diagnostic',
            'source' => 'Wolberg, Street et Mangasarian, université du Wisconsin, dépôt UCI. Licence CC BY 4.0.',
            'format' => 'CSV, séparateur virgule',
        ],
        'passagers_aeriens.csv' => [
            'title' => 'Passagers aériens',
            'description' => 'Nombre mensuel de passagers des compagnies aériennes internationales, de 1949 à 1960, en milliers. La série classique pour apprendre les séries temporelles.',
            'rows' => 144,
            'columns' => 'mois (AAAA-MM), passagers',
            'source' => 'Box et Jenkins (1976), jeu « AirPassengers » intégré à R. Domaine public.',
            'format' => 'CSV, séparateur virgule',
        ],
        'ventes_magasins.csv' => [
            'title' => 'Ventes de trois magasins',
            'description' => 'Ventes hebdomadaires fictives par magasin et par catégorie, au format d’un export de tableur français : point-virgule, virgule décimale, accents et quelques valeurs manquantes.',
            'rows' => 180,
            'columns' => 'date, magasin, categorie, quantite, prix_unitaire, chiffre_affaires',
            'source' => 'Données synthétiques créées pour Data Forum. Libre de droits.',
            'format' => 'CSV, séparateur point-virgule, décimale virgule, UTF-8',
        ],
    ];

    public static function all(): Collection
    {
        return collect(self::ALL)
            ->filter(fn (array $dataset, string $file): bool => is_file(public_path('datasets/'.$file)))
            ->map(fn (array $dataset, string $file): array => [
                ...$dataset,
                'file' => $file,
                'url' => asset('datasets/'.$file),
                'size' => self::humanSize(filesize(public_path('datasets/'.$file))),
            ]);
    }

    /**
     * Jeux de données lus par un extrait de code.
     */
    public static function usedIn(string $code): Collection
    {
        return self::all()->filter(fn (array $dataset): bool => str_contains($code, $dataset['file']))->values();
    }

    public static function find(string $file): ?array
    {
        return self::all()->get($file);
    }

    private static function humanSize(int $bytes): string
    {
        return $bytes >= 1048576
            ? number_format($bytes / 1048576, 1, ',', ' ').' Mo'
            : max(1, (int) round($bytes / 1024)).' ko';
    }
}
