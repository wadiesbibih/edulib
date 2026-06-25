<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Content;
use App\Models\User;
use App\Services\GoogleDriveService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ContentController extends Controller
{
    /**
     * List contents filtered by the authenticated user's role.
     * - Trainee: filtered by division + year
     * - Director: all contents
     */
    public function index(Request $request)
    {
        /** @var User $user */
        $user = $request->user();
        if (!($user instanceof User) || ! in_array($user->role, ['trainee', 'director'])) {
            return response()->json(["message" => "Forbidden"], 403);
        }

        if ($user->isDirector()) {
            $contents = Content::orderByDesc('created_at')->paginate(20, ["id", "title", "body", "type", "division", "year", "pdf_path", "created_at"]);
        } else {
            $contents = Content::where("division", $user->division)
                ->where("year", $user->year)
                ->paginate(20, ["id", "title", "body", "type", "division", "year", "pdf_path", "created_at"]);
        }

        return response()->json($contents);
    }

    /**
     * GET /api/lessons
     * Return lessons filtré par les stagiaires division + année, mapped to Lesson format.
     * Directors can also access all lessons.
     */
    public function lessons(Request $request)
    {
        /** @var User $user */
        $user = $request->user();
        if (!($user instanceof User) || ! in_array($user->role, ['trainee', 'director'])) {
            return response()->json(["message" => "Forbidden"], 403);
        }

        $query = Content::where("type", "lesson");

        if ($user->isTrainee()) {
            $query->where("division", $user->division)
                  ->where("year", $user->year);
        }

        if ($request->has("search")) {
            $query->where("title", "like", "%" . $request->search . "%");
        }

        $contents = $query->paginate(20, ["id", "title", "body", "division", "pdf_path"]);

        $lessons = $contents->map(function ($content) {
            if (! $content instanceof Content) {
                return null;
            }
            return [
                "id" => $content->id,
                "title" => $content->title,
                "description" => $content->body,
                "video_url" => "",
                "branch_id" => $content->division,
                "pdf_path" => $content->pdf_path,
            ];
        })->filter()->values();

        return response()->json($lessons);
    }

    /**
     * Show a single content — accessible by trainee (own division/year) or director.
     */
    public function show(Request $request, int $id)
    {
        /** @var User $user */
        $user = $request->user();
        if (!($user instanceof User) || ! in_array($user->role, ['trainee', 'director'])) {
            return response()->json(["message" => "Forbidden"], 403);
        }

        /** @var Content|null $content */
        $content = Content::find($id);

        if (!$content) {
            return response()->json(["message" => "Content not found"], 404);
        }

        if ($user->isTrainee()) {
            if (
                $content->division !== $user->division ||
                (int) $content->year !== (int) $user->year
            ) {
                return response()->json(["message" => "Forbidden"], 403);
            }
        }

        return response()->json($content);
    }


    public function pdf(Request $request, int $id)
    {
        /** @var User $user */
        $user = $request->user();
        if (!($user instanceof User) || ! in_array($user->role, ['trainee', 'director'])) {
            return response()->json(["message" => "Forbidden"], 403);
        }

        /** @var Content|null $content */
        $content = Content::find($id);

        if (!$content || !$content->pdf_path) {
            return response()->json(["message" => "PDF not found"], 404);
        }

        if ($user->isTrainee()) {
            if (
                $content->division !== $user->division ||
                (int) $content->year !== (int) $user->year
            ) {
                return response()->json(["message" => "Forbidden"], 403);
            }
        }

        // Return Google Drive URL for viewing/ downloading the PDF
        $driveService = new GoogleDriveService();
        $pdfUrl = $driveService->getViewUrl($content->pdf_path);
        
        return response()->json([
            'url' => $pdfUrl,
            'download_url' => $driveService->getDownloadUrl($content->pdf_path),
            'file_id' => $content->pdf_path
        ]);
    }
}