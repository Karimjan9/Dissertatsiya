<?php

namespace App\Services;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class Judge0CodeExecutionService
{
    /**
     * @return array<string, mixed>
     */
    public function run(
        string $language,
        string $sourceCode,
        ?string $stdin = null,
        ?int $timeLimitMs = null,
        ?int $memoryLimitKb = null,
    ): array
    {
        $languageId = config("services.judge0.languages.{$language}");

        if (! $languageId) {
            throw new RuntimeException('Tanlangan dasturlash tili Judge0 uchun sozlanmagan.');
        }

        $payload = [
            'source_code' => $sourceCode,
            'language_id' => $languageId,
            'stdin' => $stdin ?? '',
        ];

        if ($timeLimitMs) {
            $payload['cpu_time_limit'] = max(1, $timeLimitMs / 1000);
        }

        if ($memoryLimitKb) {
            $payload['memory_limit'] = $memoryLimitKb;
        }

        $response = $this->client()
            ->post('/submissions?base64_encoded=false&wait=true', $payload)
            ->throw()
            ->json();

        return [
            'status' => data_get($response, 'status.description', 'Unknown'),
            'stdout' => data_get($response, 'stdout'),
            'stderr' => data_get($response, 'stderr'),
            'compile_output' => data_get($response, 'compile_output'),
            'message' => data_get($response, 'message'),
            'time' => data_get($response, 'time'),
            'memory' => data_get($response, 'memory'),
        ];
    }

    private function client(): PendingRequest
    {
        $baseUrl = config('services.judge0.base_url');

        if (! $baseUrl) {
            throw new RuntimeException('Judge0 bazaviy URL sozlanmagan.');
        }

        $client = Http::baseUrl(rtrim($baseUrl, '/'))
            ->acceptJson()
            ->asJson()
            ->timeout((int) config('services.judge0.timeout', 20));

        $apiKey = config('services.judge0.api_key');

        if ($apiKey) {
            $client = $client->withHeaders([
                'X-RapidAPI-Key' => $apiKey,
                'X-RapidAPI-Host' => config('services.judge0.rapidapi_host', 'judge0-ce.p.rapidapi.com'),
            ]);
        }

        return $client;
    }
}
