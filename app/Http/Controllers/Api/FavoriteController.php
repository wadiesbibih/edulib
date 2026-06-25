<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Content;
use App\Models\Favorite;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    /**
     * List the authenticated user's favorites.
     */
    public function index(Request $request)
    {
        $favorites = $request->user()
            ->favorites()
            ->with('content:id,title,type,division,year')
            ->paginate(20)
            ->through(fn ($fav) => $fav->content);

        return response()->json($favorites);
    }

    /**
     * Add a content to favorites.
     */
    public function store(Request $request, int $contentId)
    {
        $content = Content::find($contentId);

        if (! $content) {
            return response()->json(['message' => 'Content not found'], 404);
        }

        $user = $request->user();

        // Only allow favoriting content the user is authorized to see
        // Directors can favorite any content; trainees are restricted to their own division/year
        if ($user->isTrainee() && ($content->division !== $user->division || (int) $content->year !== (int) $user->year)) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        // firstOrCreate prevents duplicates (UNIQUE constraint backup)
        Favorite::firstOrCreate([
            'user_id'    => $user->id,
            'content_id' => $content->id,
        ]);

        return response()->json(['message' => 'Added to favorites'], 201);
    }

    /**
     * Remove a content from favorites.
     */
    public function destroy(Request $request, int $contentId)
    {
        $deleted = Favorite::where('user_id', $request->user()->id)
            ->where('content_id', $contentId)
            ->delete();

        if (! $deleted) {
            return response()->json(['message' => 'Favorite not found'], 404);
        }

        return response()->json(['message' => 'Removed from favorites']);
    }
}
