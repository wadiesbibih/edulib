<?php

namespace Database\Seeders;

use App\Models\Answer;
use App\Models\Content;
use App\Models\Exercise;
use App\Models\Question;
use Illuminate\Database\Seeder;

class ExerciseSeeder extends Seeder
{
    public function run(): void
    {
        // Get the "Introduction à Git" content
        $gitContent = Content::where("title", "Introduction à Git")->first();

        if ($gitContent) {
            $exercise = Exercise::create([
                "title" => "Quiz : Les bases de Git",
                "branch" => "Développement informatique",
                "content_id" => $gitContent->id,
            ]);

            // Question 1
            $q1 = Question::create([
                "exercise_id" => $exercise->id,
                "text" =>
                    'Quelle commande permet d\'initialiser un nouveau dépôt Git ?',
                "points" => 10,
            ]);

            Answer::create([
                "question_id" => $q1->id,
                "text" => "git start",
                "is_correct" => false,
            ]);
            Answer::create([
                "question_id" => $q1->id,
                "text" => "git init",
                "is_correct" => true,
            ]);
            Answer::create([
                "question_id" => $q1->id,
                "text" => "git create",
                "is_correct" => false,
            ]);

            // Question 2
            $q2 = Question::create([
                "exercise_id" => $exercise->id,
                "text" =>
                    'Comment ajoute-t-on tous les fichiers modifiés à l\'index ?',
                "points" => 10,
            ]);

            Answer::create([
                "question_id" => $q2->id,
                "text" => "git add .",
                "is_correct" => true,
            ]);
            Answer::create([
                "question_id" => $q2->id,
                "text" => "git commit -a",
                "is_correct" => false,
            ]);
            Answer::create([
                "question_id" => $q2->id,
                "text" => "git push",
                "is_correct" => false,
            ]);
        }

        // Get the "Gestion de projet Agile" content
        $agileContent = Content::where(
            "title",
            "Gestion de projet Agile",
        )->first();

        if ($agileContent) {
            $exercise = Exercise::create([
                "title" => "Quiz : Méthodologie Agile",
                "branch" => "gestion",
                "content_id" => $agileContent->id,
            ]);

            $q1 = Question::create([
                "exercise_id" => $exercise->id,
                "text" =>
                    "Qui est responsable de maximiser la valeur du produit dans Scrum ?",
                "points" => 10,
            ]);

            Answer::create([
                "question_id" => $q1->id,
                "text" => "Scrum Master",
                "is_correct" => false,
            ]);
            Answer::create([
                "question_id" => $q1->id,
                "text" => "Product Owner",
                "is_correct" => true,
            ]);
            Answer::create([
                "question_id" => $q1->id,
                "text" => 'L\'équipe de développement',
                "is_correct" => false,
            ]);
        }
    }
}
