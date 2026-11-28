<?php

namespace App\Services;

use App\Models\TtsSetting;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;

class OpenRadioMusicService
{
    private const BASE_URL = 'https://openradio.io/api/v1';

    public function configured(): bool
    {
        $setting = TtsSetting::query()->first();

        return $setting
            && $setting->enabled
            && $setting->hasApiKey();
    }

    public function generate(array $payload): Response
    {
        return $this->client()->post($this->url('music'), $payload);
    }

    public function soundEffect(array $payload): Response
    {
        return $this->client()->post($this->url('sound-effects'), $payload);
    }

    public function dialogue(array $payload): Response
    {
        return $this->client()->post($this->url('dialogue'), $payload);
    }

    public function isolate($stream, string $extension): Response
    {
        return $this->client(false)->attach('file', $stream, 'source.' . $extension)
            ->post($this->url('voice-isolate'), ['async' => 'true']);
    }

    public function narrate(array $payload): Response
    {
        return $this->client()->post($this->url('tts'), $payload);
    }

    public function task(string $taskId): Response
    {
        return $this->client()->get($this->url('tasks/' . rawurlencode($taskId)));
    }

    public function taskAudio(string $taskId): Response
    {
        return $this->client()->accept('*/*')->get($this->url('tasks/' . rawurlencode($taskId) . '/audio'));
    }

    public function account(): Response
    {
        return $this->client()->get($this->url('me'));
    }

    private function client(bool $json = true)
    {
        $setting = TtsSetting::query()->first();

        $client = Http::withToken((string) ($setting?->decryptedApiKey() ?? ''))
            ->acceptJson()
            ->withOptions(['allow_redirects' => false])
            ->timeout(60)
            ->connectTimeout(10);
        return $json ? $client->asJson() : $client;
    }

    private function url(string $path): string
    {
        return self::BASE_URL . '/' . ltrim($path, '/');
    }
}
