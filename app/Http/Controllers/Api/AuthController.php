<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\LoginRequest;
use App\Http\Requests\Api\RegisterRequest;
use App\Models\LoginEvent;
use App\Models\User;
use App\Services\FcmService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function __construct(private FcmService $fcm) {}

    public function register(RegisterRequest $request)
    {
        $user = User::create([
            "name" => $request->name,
            "email" => $request->email,
            "password" => Hash::make($request->password),
            "role" => "trainee",
            "division" => $request->division,
            "year" => $request->year,
        ]);

        $token = $user->createToken("auth_token_" . $user->id . "_" . time())->plainTextToken;

        return response()->json(
            [
                "token" => $token,
                "user" => $this->formatUser($user),
            ],
            201,
        );
    }

    public function login(LoginRequest $request)
    {
        $user = User::where("email", $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(["message" => "Invalid credentials"], 401);
        }

        //supprimer tout les tokens pour la sécurité
        $user->tokens()->delete();

        $token = $user->createToken("auth_token_" . $user->id . "_" . time())->plainTextToken;

        // Record login event
        LoginEvent::create([
            "user_id" => $user->id,
            "ip_address" => $request->ip(),
            "device" => $request->userAgent(),
        ]);

       //envoyer une notification vers le directeur via FCM
        if ($user->isTrainee()) {
            $this->fcm->notifyDirectorsOnLogin($user);
        }

        return response()->json(
            [
                "token" => $token,
                "user" => $this->formatUser($user),
            ],
            200,
        );
    }

    public function logout(Request $request)
    {
        $token = $request->user()->currentAccessToken();
        if ($token) {
            $token->delete();
        }

        return response()->json(["message" => "Logged out"]);
    }

    public function updateProfile(Request $request)
    {
        $request->validate([
            "division" => "required|in:dev,business",
            "year" => "required|in:1,2",
        ]);

        $user = $request->user();
        $user->update([
            "division" => $request->division,
            "year" => $request->year,
        ]);

        return response()->json($this->formatUser($user));
    }

    public function user(Request $request)
    {
        return response()->json($this->formatUser($request->user()));
    }

    private function formatUser(User $user): array
    {
        return [
            "id" => $user->id,
            "name" => $user->name,
            "email" => $user->email,
            "role" => $user->role,
            "division" => $user->division,
            "year" => $user->year,
        ];
    }
}
