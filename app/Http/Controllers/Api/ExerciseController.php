<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Content;
use App\Models\Exercise;
use App\Models\QuizAttempt;
use App\Models\User;
use Illuminate\Http\Request;

class ExerciseController extends Controller
{
    /**
     * GET /api/exercises
     * List exercises filtered by trainee's division (branch).
     */
    public function index(Request $request)
    {
        $user = $request->user();

        if (!($user instanceof User) || $user->role !== 'trainee') {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        // On filtre par la branche de l'utilisateur
        $exercises = Exercise::where('branch', $user->division)
            ->paginate(20);

        return response()->json($exercises);
    }

    /**
     * GET /api/contents/{id}/quiz
     * Return the quiz attached to a content — 403 if trainee tries to access another division.
     */
    public function byContent(Request $request, int $contentId)
    {
        $user = $request->user();
        $content = Content::find($contentId);

        if (!$content) {
            return response()->json(["message" => "Content not found"], 404);
        }

        if (
            $user->isTrainee() &&
            ($content->division !== $user->division ||
                (int) $content->year !== (int) $user->year)
        ) {
            return response()->json(["message" => "Forbidden"], 403);
        }

        $exercise = Exercise::with("questions.answers")
            ->where("content_id", $contentId)
            ->first();

        if (!$exercise) {
            return response()->json(
                ["message" => "No quiz for this content"],
                404,
            );
        }

        return response()->json($exercise);
    }

    /**
     * POST /api/quizzes/{id}/submit
     * Score calculated and persisted server-side.
     */
    public function submit(Request $request, int $id)
    {
        $request->validate([
            "answers" => "required|array|min:1",
            "answers.*.question_id" => "required|integer|exists:questions,id",
            "answers.*.answer_id" => "required|integer|exists:answers,id",
        ]);

        $exercise = Exercise::with("questions.answers")->find($id);

        if (!$exercise) {
            return response()->json(["message" => "Quiz not found"], 404);
        }

        $totalPoints = 0;
        $earnedPoints = 0;

        foreach ($request->answers as $answerData) {
            $question = $exercise->questions->firstWhere(
                "id",
                $answerData["question_id"],
            );

            if (!$question) {
                continue;
            }

            $answer = $question->answers->firstWhere(
                "id",
                $answerData["answer_id"],
            );
            $totalPoints += $question->points;

            if ($answer && $answer->is_correct) {
                $earnedPoints += $question->points;
            }
        }

        $percentage =
            $totalPoints > 0
                ? round(($earnedPoints / $totalPoints) * 100, 2)
                : 0;

        QuizAttempt::create([
            "user_id" => $request->user()->id,
            "exercise_id" => $exercise->id,
            "earned_points" => $earnedPoints,
            "total_points" => $totalPoints,
            "percentage" => $percentage,
            "answers_json" => $request->answers,
        ]);

        return response()->json([
            "total_points" => $totalPoints,
            "earned_points" => $earnedPoints,
            "percentage" => $percentage,
        ]);
    }
}
