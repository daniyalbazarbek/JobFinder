<?php

namespace App\Services\Assistant;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class AiChatClient
{
    /**
     * Send a chat completion request to the configured OpenAI-compatible provider.
     *
     * @param  array<int, array{role: string, content: string}>  $messages
     */
    public function chat(array $messages): string
    {
        $config = config('services.assistant');
        $apiKey = $config['api_key'] ?? null;

        if (blank($apiKey)) {
            Log::warning('Assistant API key is not configured.');

            throw new AssistantUnavailableException('Assistant API key is not configured.');
        }

        $url = rtrim((string) $config['base_url'], '/').'/chat/completions';

        $payload = [
            'model' => $config['model'],
            'messages' => $messages,
            'temperature' => $config['temperature'],
            'max_tokens' => $config['max_tokens'],
        ];

        if ($config['json_mode'] ?? false) {
            $payload['response_format'] = ['type' => 'json_object'];
        }

        if ($config['disable_thinking'] ?? false) {
            $payload['thinking'] = ['type' => 'disabled'];
        }

        try {
            $response = Http::withToken($apiKey)
                ->acceptJson()
                ->asJson()
                ->timeout((int) $config['timeout'])
                ->post($url, $payload);
        } catch (ConnectionException $exception) {
            Log::warning('Assistant provider connection failed.', [
                'exception' => $exception->getMessage(),
            ]);

            throw new AssistantUnavailableException('Assistant provider connection failed.', previous: $exception);
        } catch (Throwable $exception) {
            Log::warning('Assistant provider request failed.', [
                'exception' => $exception->getMessage(),
            ]);

            throw new AssistantUnavailableException('Assistant provider request failed.', previous: $exception);
        }

        if ($response->failed()) {
            Log::warning('Assistant provider returned an error.', [
                'status' => $response->status(),
            ]);

            throw new AssistantUnavailableException('Assistant provider returned an error.');
        }

        $content = data_get($response->json(), 'choices.0.message.content');

        if (! is_string($content) || trim($content) === '') {
            Log::warning('Assistant provider returned an empty response.', [
                'status' => $response->status(),
            ]);

            throw new AssistantUnavailableException('Assistant provider returned an empty response.');
        }

        return trim($content);
    }
}
