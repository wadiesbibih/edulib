<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ContentController;
use App\Http\Controllers\Api\DeviceController;
use App\Http\Controllers\Api\DirectorController;
use App\Http\Controllers\Api\DirectorContentController;
use App\Http\Controllers\Api\DirectorExerciseController;
use App\Http\Controllers\Api\ExerciseController;
use App\Http\Controllers\Api\FavoriteController;

/*
|--------------------------------------------------------------------------
| API Routes — EduLib
| Semaines 1 → 4
|--------------------------------------------------------------------------
*/

// ── Semaine 1 — Auth (rate limited) ──────────────────────────────────────
Route::middleware("throttle:10,1")->group(function () {
    Route::post("/auth/register", [AuthController::class, "register"]);
    Route::post("/auth/login", [AuthController::class, "login"]);
});

// Protected (Sanctum token required)
Route::middleware("auth:sanctum")->group(function () {
    // Semaine 1 — Auth
    Route::get("/me", [AuthController::class, "user"]);
    Route::post("/auth/logout", [AuthController::class, "logout"]);
    Route::post("/auth/update-profile", [AuthController::class, "updateProfile"]);

    // Semaine 2 — Bibliothèque (trainee + director)
    Route::get("/contents", [ContentController::class, "index"]);
    Route::get("/contents/{id}", [ContentController::class, "show"]);
    Route::get("/contents/{id}/pdf", [ContentController::class, "pdf"]);

    // Lessons (Cours) — trainee + director
    Route::get("/lessons", [ContentController::class, "lessons"]);
    Route::get("/lessons/{id}", [ContentController::class, "show"]);

    // Semaine 3 — Quiz
    Route::get("/exercises", [ExerciseController::class, "index"]);
    Route::get("/contents/{id}/quiz", [ExerciseController::class, "byContent"]);
    Route::post("/quizzes/{id}/submit", [ExerciseController::class, "submit"]);

    // Semaine 3 — Favoris
    Route::get("/favorites", [FavoriteController::class, "index"]);
    Route::post("/favorites/{contentId}", [FavoriteController::class, "store"]);
    Route::delete("/favorites/{contentId}", [
        FavoriteController::class,
        "destroy",
    ]);

    // Semaine 3 — FCM device token
    Route::post("/devices/register", [DeviceController::class, "register"]);

    // Semaine 4 — Director dashboard (director middleware + rate limiting)
    Route::middleware(["director", "throttle:60,1"])
        ->prefix("director")
        ->group(function () {
            Route::get("/trainees", [DirectorController::class, "trainees"]);
            Route::get("/trainees/{id}/activity", [
                DirectorController::class,
                "activity",
            ]);
            Route::get("/trainees/{id}/dashboard", [
                DirectorController::class,
                "traineeDashboard",
            ]);

            // Content management
            Route::get("/contents", [DirectorContentController::class, "index"]);
            Route::post("/contents", [DirectorContentController::class, "store"]);
            Route::put("/contents/{id}", [DirectorContentController::class, "update"]);
            Route::delete("/contents/{id}", [DirectorContentController::class, "destroy"]);

            // Exercise management
            Route::get("/exercises", [DirectorExerciseController::class, "index"]);
            Route::post("/exercises", [DirectorExerciseController::class, "store"]);
            Route::put("/exercises/{id}", [DirectorExerciseController::class, "update"]);
            Route::delete("/exercises/{id}", [DirectorExerciseController::class, "destroy"]);
        });
});