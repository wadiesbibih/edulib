<?php

/** @noinspection PhpUndefinedFunctionInspection */
/** @noinspection PhpUndefinedMethodInspection */

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Content;
use App\Models\Favorite;
use App\Models\LoginEvent;
use App\Models\QuizAttempt;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DirectorController extends Controller
{
    /**
     * List all trainees with their last login date.
     * GET /api/director/trainees
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function trainees()
    {
        /** @var \Illuminate\Database\Eloquent\Builder $query */
        $query = User::query();
        $trainees = $query->where('role', 'trainee')
            ->select(['id', 'name', 'email', 'division', 'year'])
            ->withMax('loginEvents', 'created_at')
            ->orderBy('name')
            ->get()
            ->map(function ($u) {
                /** @var \App\Models\User $u */
                return [
                    'id'            => $u->id,
                    'name'          => $u->name,
                    'email'         => $u->email,
                    'division'      => $u->division,
                    'year'          => $u->year,
                    'last_login_at' => $u->login_events_max_created_at,
                ];
            });

        return response()->json($trainees);
    }

    /**
     * List login history for a specific trainee.
     * GET /api/director/trainees/{id}/activity
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function activity(int $id)
    {
        /** @var \Illuminate\Database\Eloquent\Builder $query */
        $query = User::query();
        $trainee = $query->where('role', 'trainee')->findOrFail($id);

        /** @var \Illuminate\Database\Eloquent\Builder $query */
        $query = LoginEvent::query();
        $events = $query->where('user_id', $id)
            ->latest()
            ->get(['id', 'ip_address', 'device', 'created_at']);

        return response()->json([
            'trainee' => [
                'id'       => $trainee->id,
                'name'     => $trainee->name,
                'email'    => $trainee->email,
                'division' => $trainee->division,
                'year'     => $trainee->year,
            ],
            'activity' => $events,
        ]);
    }

    /**
     * Get trainee dashboard data for director view.
     * GET /api/director/trainees/{id}/dashboard
     */
    public function traineeDashboard(int $id)
    {
        /** @var User $trainee */
        $trainee = User::where('role', 'trainee')->findOrFail($id);

        // Stats
        $totalLogins = LoginEvent::where('user_id', $id)->count();
        $totalFavorites = Favorite::where('user_id', $id)->count();
        $totalQuizAttempts = QuizAttempt::where('user_id', $id)->count();
        $averageScore = QuizAttempt::where('user_id', $id)->avg('percentage');

        // Recent activity (last 10 logins)
        $recentActivity = LoginEvent::where('user_id', $id)
            ->latest()
            ->take(10)
            ->get(['id', 'ip_address', 'device', 'created_at']);

        // Courses available for this trainee's division/year
        $courses = Content::where('division', $trainee->division)
            ->where('year', $trainee->year)
            ->orderByDesc('created_at')
            ->take(10)
            ->get(['id', 'title', 'type', 'created_at']);

        // Quiz attempts
        $quizAttempts = QuizAttempt::where('user_id', $id)
            ->with('exercise')
            ->latest()
            ->take(10)
            ->get(['id', 'exercise_id', 'earned_points', 'total_points', 'percentage', 'created_at']);

        return response()->json([
            'trainee' => [
                'id'       => $trainee->id,
                'name'     => $trainee->name,
                'email'    => $trainee->email,
                'division' => $trainee->division,
                'year'     => $trainee->year,
            ],
            'stats' => [
                'total_logins'        => $totalLogins,
                'total_favorites'     => $totalFavorites,
                'total_quiz_attempts' => $totalQuizAttempts,
                'average_score'       => round($averageScore ?? 0, 2),
            ],
            'recent_activity' => $recentActivity,
            'courses'         => $courses,
            'quiz_attempts'   => $quizAttempts,
        ]);
    }
}
