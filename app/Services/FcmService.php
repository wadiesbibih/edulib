<?php

namespace App\Services;

use App\Models\DeviceToken;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FcmService
{
    private ?array $credentials = null;

    // Disable SSL verification on local to avoid XAMPP cert issues.
    // In production, always verify SSL.
    private bool $verifySsl;

    public function __construct()
    {
        $files = glob(storage_path("firebase") . "/*.json") ?: [];

        if (!empty($files)) {
            $this->credentials = json_decode(
                file_get_contents($files[0]),
                true,
            );
        }

        $this->verifySsl = !app()->isLocal();
    }

    /**
     * Notify all directors when a trainee logs in.
     */
    public function notifyDirectorsOnLogin(User $trainee): void
    {
        if (!$this->credentials) {
            return;
        }

        $tokens = DeviceToken::whereHas(
            "user",
            fn($q) => $q->where("role", "director"),
        )
            ->pluck("token")
            ->toArray();

        if (empty($tokens)) {
            return;
        }

        try {
            $accessToken = $this->getAccessToken();
            $projectId = $this->credentials["project_id"];
            $url = "https://fcm.googleapis.com/v1/projects/{$projectId}/messages:send";

            foreach ($tokens as $deviceToken) {
                $response = Http::withOptions(["verify" => $this->verifySsl])
                    ->withToken($accessToken)
                    ->post($url, [
                        "message" => [
                            "token" => $deviceToken,
                            "notification" => [
                                "title" => "EduLib — Connexion stagiaire",
                                "body" =>
                                    $trainee->name . " vient de se connecter.",
                            ],
                            "data" => [
                                "type" => "trainee_login",
                                "user_id" => (string) $trainee->id,
                                "name" => $trainee->name,
                                "division" => $trainee->division ?? "",
                            ],
                        ],
                    ]);

                if (!$response->successful()) {
                    Log::warning("FCM push failed", [
                        "token" => substr($deviceToken, 0, 20) . "...",
                        "status" => $response->status(),
                        "body" => $response->body(),
                    ]);
                }
            }
        } catch (\Throwable $e) {
            Log::error("FCM exception: " . $e->getMessage());
        }
    }

    /**
     * Get Google OAuth2 access token via service account JWT.
     * Cached for 58 min (token expires in 60 min).
     */
    private function getAccessToken(): string
    {
        return Cache::remember("fcm_access_token", 3480, function () {
            $now = time();

            $header = $this->base64url(
                json_encode(["alg" => "RS256", "typ" => "JWT"]),
            );
            $payload = $this->base64url(
                json_encode([
                    "iss" => $this->credentials["client_email"],
                    "scope" =>
                        "https://www.googleapis.com/auth/firebase.messaging",
                    "aud" => "https://oauth2.googleapis.com/token",
                    "iat" => $now,
                    "exp" => $now + 3600,
                ]),
            );

            $data = $header . "." . $payload;
            openssl_sign(
                $data,
                $signature,
                $this->credentials["private_key"],
                "SHA256",
            );
            $jwt = $data . "." . $this->base64url($signature);

            $response = Http::withOptions(["verify" => $this->verifySsl])
                ->asForm()
                ->post("https://oauth2.googleapis.com/token", [
                    "grant_type" =>
                        "urn:ietf:params:oauth:grant-type:jwt-bearer",
                    "assertion" => $jwt,
                ]);

            if (!$response->successful()) {
                throw new \RuntimeException(
                    "FCM token error: " . $response->body(),
                );
            }

            return $response->json("access_token");
        });
    }

    private function base64url(string $data): string
    {
        return rtrim(strtr(base64_encode($data), "+/", "-_"), "=");
    }
}
