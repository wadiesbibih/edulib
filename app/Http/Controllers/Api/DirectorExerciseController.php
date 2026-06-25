<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Exercise;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DirectorExerciseController extends Controller
{
    /**
     * List all exercises (director only).
     * GET /api/director/exercises
     */
    public function index(Request $request)
    {
        $query = Exercise::query();

        if ($request->has('branch')) {
            $query->where('branch', $request->input('branch'));
        }

        $exercises = $query->orderByDesc('created_at')->paginate(20);

        return response()->json($exercises);
    }

    /**
     * Create a new exercise (director only).
     * POST /api/director/exercises
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'branch' => 'nullable|in:dev,business',
            'content_id' => 'nullable|exists:contents,id',
        ]);

        $exercise = Exercise::create($validated);

        return response()->json($exercise, 201);
    }

    /**
     * Update an existing exercise (director only).
     * PUT /api/director/exercises/{id}
     */
    public function update(Request $request, int $id)
    {
        $exercise = Exercise::findOrFail($id);

        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'description' => 'nullable|string|max:1000',
            'branch' => 'nullable|in:dev,business',
            'content_id' => 'nullable|exists:contents,id',
        ]);

        $exercise->update($validated);

        return response()->json($exercise);
    }

    /**
     * Delete an exercise (director only).
     * DELETE /api/director/exercises/{id}
     */
    public function destroy(Request $request, int $id)
    {
        $exercise = Exercise::findOrFail($id);

        // Delete PDF file if exists
        if ($exercise->pdf_path) {
            Storage::disk('public')->delete($exercise->pdf_path);
        }

        $exercise->delete();

        return response()->json(['message' => 'Exercise deleted successfully']);
    }
}