<?php

namespace App\Console\Commands;

use App\Services\FcmService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class TestFcm extends Command
{
    protected $signature = "fcm:test {token? : Device token to send a test push to}";
    protected $description = "Test FCM credentials and optionally send a test push";

    public function handle(): void
    {
        $this->info("--- EduLib FCM Test ---");

        // Step 1: Check credentials file
        $files = glob(storage_path("firebase") . "/*.json") ?: [];

        if (empty($files)) {
            $this->error(
                "firebase-credentials.json not found in storage/firebase/",
            );
            return;
        }

        $creds = json_decode(file_get_contents($files[0]), true);
        $this->info("✅ Credentials loaded");
        $this->line("   project_id  : " . $creds["project_id"]);
        $this->line("   client_email: " . $creds["client_email"]);

        // Step 2: Get access token
        $this->info("Requesting OAuth2 access token...");

        try {
            $now = time();
            $header = $this->base64url(
                json_encode(["alg" => "RS256", "typ" => "JWT"]),
            );
            $payload = $this->base64url(
                json_encode([
                    "iss" => $creds["client_email"],
                    "scope" =>
                        "https://www.googleapis.com/auth/firebase.messaging",
                    "aud" => "https://oauth2.googleapis.com/token",
                    "iat" => $now,
                    "exp" => $now + 3600,
                ]),
            );

            $data = $header . "." . $payload;
            openssl_sign($data, $signature, $creds["private_key"], "SHA256");
            $jwt = $data . "." . $this->base64url($signature);

            $sslVerify = !app()->isLocal();

            $response = Http::withOptions(["verify" => $sslVerify])
                ->asForm()
                ->post("https://oauth2.googleapis.com/token", [
                    "grant_type" =>
                        "urn:ietf:params:oauth:grant-type:jwt-bearer",
                    "assertion" => $jwt,
                ]);

            if (!$response->successful()) {
                $this->error(
                    "Failed to get access token: " . $response->body(),
                );
                return;
            }

            $accessToken = $response->json("access_token");
            $this->info("✅ Access token obtained");
        } catch (\Throwable $e) {
            $this->error("Exception: " . $e->getMessage());
            return;
        }

        // Step 3: Send test push if a device token is provided
        $deviceToken = $this->argument("token");

        if (!$deviceToken) {
            $this->warn(
                "No device token provided. Run with: php artisan fcm:test <device_token>",
            );
            $this->info(
                "✅ FCM is correctly configured — ready to send pushes.",
            );
            return;
        }

        $this->info("Sending test push to device...");

        $projectId = $creds["project_id"];
        $url = "https://fcm.googleapis.com/v1/projects/{$projectId}/messages:send";

        $res = Http::withOptions(["verify" => $sslVerify])
            ->withToken($accessToken)
            ->post($url, [
                "message" => [
                    "token" => $deviceToken,
                    "notification" => [
                        "title" => "EduLib — Test FCM",
                        "body" =>
                            "La configuration FCM fonctionne correctement ✅",
                    ],
                    "data" => ["type" => "test"],
                ],
            ]);

        if ($res->successful()) {
            $this->info("✅ Push envoyé avec succès !");
            $this->line("   message_id: " . $res->json("name"));
        } else {
            $this->error("Push failed: " . $res->body());
        }
    }

    private function base64url(string $data): string
    {
        return rtrim(strtr(base64_encode($data), "+/", "-_"), "=");
    }
}
