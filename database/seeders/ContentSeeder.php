<?php

namespace Database\Seeders;

use App\Models\Content;
use Illuminate\Database\Seeder;

class ContentSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            // dev / year 1
            [
                "division" => "dev",
                "year" => 1,
                "type" => "lesson",
                "title" => "Introduction à Git",
                "body" =>
                    "Git est un système de contrôle de version distribué. Ce cours couvre les commandes de base : init, add, commit, push, pull et la gestion des branches.",
            ],
            [
                "division" => "dev",
                "year" => 1,
                "type" => "lesson",
                "title" => "Les bases de PHP",
                "body" =>
                    "PHP est un langage de script côté serveur. Nous étudions les variables, les tableaux, les fonctions et la programmation orientée objet.",
            ],
            [
                "division" => "dev",
                "year" => 1,
                "type" => "manual",
                "title" => "Manuel HTML & CSS",
                "body" =>
                    "Introduction au développement web : structure HTML5, sélecteurs CSS, flexbox, grid et responsive design.",
            ],

            // dev / year 2
            [
                "division" => "dev",
                "year" => 2,
                "type" => "lesson",
                "title" => "Laravel — Bases",
                "body" =>
                    "Laravel est un framework PHP élégant. Ce cours couvre les routes, contrôleurs, modèles Eloquent et migrations.",
            ],
            [
                "division" => "dev",
                "year" => 2,
                "type" => "lesson",
                "title" => "REST API Design",
                "body" =>
                    "Conception d'APIs RESTful : méthodes HTTP, codes de statut, authentification par token, versioning et bonnes pratiques.",
            ],
            [
                "division" => "dev",
                "year" => 2,
                "type" => "manual",
                "title" => "Manuel SQL avancé",
                "body" =>
                    "Jointures complexes, index, transactions, vues et optimisation des requêtes SQL.",
            ],

            // business / year 1
            [
                "division" => "business",
                "year" => 1,
                "type" => "lesson",
                "title" => "Gestion de projet Agile",
                "body" =>
                    "Méthodologie Agile : sprints, backlog, rôles Scrum (Product Owner, Scrum Master), rétrospectives et cérémonies.",
            ],
            [
                "division" => "business",
                "year" => 1,
                "type" => "lesson",
                "title" => "Marketing Digital",
                "body" =>
                    "Fondamentaux du marketing digital : SEO, réseaux sociaux, email marketing, Google Ads et analyse des données.",
            ],
            [
                "division" => "business",
                "year" => 1,
                "type" => "manual",
                "title" => "Manuel Comptabilité",
                "body" =>
                    "Principes de comptabilité générale : bilan, compte de résultat, journal des écritures et clôture d'exercice.",
            ],

            // business / year 2
            [
                "division" => "business",
                "year" => 2,
                "type" => "lesson",
                "title" => "Négociation Commerciale",
                "body" =>
                    "Techniques de négociation : préparation, ancrage, concessions, BATNA et conclusion d'accords gagnant-gagnant.",
            ],
            [
                "division" => "business",
                "year" => 2,
                "type" => "lesson",
                "title" => "Management d'équipe",
                "body" =>
                    "Leadership et management : styles de management, motivation, gestion des conflits, délégation et feedback.",
            ],
            [
                "division" => "business",
                "year" => 2,
                "type" => "manual",
                "title" => "Manuel Analyse Financière",
                "body" =>
                    "Ratios de liquidité, rentabilité, solvabilité et lecture des états financiers.",
            ],
        ];

        foreach ($rows as $row) {
            Content::firstOrCreate(
                [
                    "title" => $row["title"],
                    "division" => $row["division"],
                    "year" => $row["year"],
                ],
                $row,
            );
        }
    }
}
