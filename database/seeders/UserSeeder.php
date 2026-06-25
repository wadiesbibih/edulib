<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // 1 director
        User::updateOrCreate(
            ["email" => "director@edulib.com"],
            [
                "name" => "Director EduLib",
                "password" => "Director@123",
                "role" => "director",
                "division" => null,
                "year" => null,
                "email_verified_at" => now(),
            ],
        );

        // 2 trainees — one per division
        $trainees = [
            [
                "email" => "informatique@edulib.com",
                "name" => "Trainee Informatique",
                "division" => "dev",
            ],
            [
                "email" => "gestion@edulib.com",
                "name" => "Trainee Gestion",
                "division" => "business",
            ],
        ];

        foreach ($trainees as $trainee) {
            User::updateOrCreate(
                ["email" => $trainee["email"]],
                [
                    "name" => $trainee["name"],
                    "password" => "Trainee@123",
                    "role" => "trainee",
                    "division" => $trainee["division"],
                    "year" => 1,
                    "email_verified_at" => now(),
                ],
            );
        }
    }
}
