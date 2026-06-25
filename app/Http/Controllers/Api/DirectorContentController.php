<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Content;
use App\Services\GoogleDriveService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DirectorContentController extends Controller
{
    /**
     * List all contents (director only).
     * GET /director/contents
     */
    public function index(Request $request)
    {
        $query = Content::query();

        // Optional filtering by division and year
       if ($request->has('division')) {
    $query->where('division', $request->input('division'));
}

if ($request->has('year')) {
    $query->where('year', $request->input('year'));
}

if ($request->has('type')) {
    $query->where('type', $request->input('type'));
}

$contents = $query->orderByDesc('created_at')->paginate(20);

        return response()->json($contents);
    }

    /**
     * Create a new content with optional PDF upload (director only).
     * POST /director/contents
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'division' => 'required|in:dev,business',
            'year' => 'required|in:1,2',
            'type' => 'required|in:lesson,manual',
            'title' => 'required|string|max:255',
            'body' => 'required|string',
            'pdf' => 'nullable|file|mimes:pdf|max:10240', // max 10MB
        ]);

        $data = $validated;

        if ($request->hasFile('pdf')) {
            $driveService = new GoogleDriveService();
            $fileName = time() . '_' . $request->file('pdf')->getClientOriginalName();
            $fileId = $driveService->uploadPdf($request->file('pdf'), $fileName);
            $data['pdf_path'] = $fileId;
        }

        $content = Content::create($data);

        return response()->json($content, 201);
    }

    /**
     * Update an existing content with optional PDF upload (director only).
     * PUT /director/contents/{id}
     */
    public function update(Request $request, int $id)
    {
        $content = Content::findOrFail($id);

        $validated = $request->validate([
            'division' => 'sometimes|in:dev,business',
            'year' => 'sometimes|in:1,2',
            'type' => 'sometimes|in:lesson,manual',
            'title' => 'sometimes|string|max:255',
            'body' => 'sometimes|string',
            'pdf' => 'nullable|file|mimes:pdf|max:10240',
        ]);

        $data = $validated;

        if ($request->hasFile('pdf')) {
            $driveService = new GoogleDriveService();
            $fileName = time() . '_' . $request->file('pdf')->getClientOriginalName();
            $fileId = $driveService->updatePdf($content->pdf_path, $request->file('pdf'), $fileName);
            $data['pdf_path'] = $fileId;
        }

        $content->update($data);

        return response()->json($content);
    }

    
    public function destroy(Request $request, int $id)
    {
        $content = Content::findOrFail($id);

        // Delete PDF from Google Drive if exists
        if ($content->pdf_path) {
            try {
                $driveService = new GoogleDriveService();
                $driveService->deleteFile($content->pdf_path);
            } catch (\Exception $e) {
                // Log error but continue with deletion
                \Log::error('Failed to delete PDF from Google Drive: ' . $e->getMessage());
            }
        }

        $content->delete();

        return response()->json(['message' => 'Content deleted successfully']);
    }
}