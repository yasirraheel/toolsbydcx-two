<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\MusicGeneration;
use App\Services\OpenRadioMusicService;
use App\Services\UserAudioCreditService;
use Illuminate\Http\Client\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MusicController extends Controller
{
    private const GENERATION_COST = 4000;
    private const EFFECT_MODE = 'sound_effect';
    private const EFFECT_COST = 250;
    private const DIALOGUE_MODE = 'dialogue';
    private const BOOK_MODE = 'audiobook';
    private const ISOLATION_MODE = 'isolation';
    private const ISOLATION_COST = 500;

    public function __construct(
        private readonly OpenRadioMusicService $music,
        private readonly UserAudioCreditService $credits
    )
    {
    }

    public function index(Request $request)
    {
        $this->ensureAccess($request);

        return view('templates.basic.user.music', [
            'pageTitle' => 'AI Music',
            'configured' => $this->music->configured(),
        ]);
    }

    public function studioData(Request $request)
    {
        $this->ensureAccess($request);

        return response()->json([
            'success' => true,
            'user_credits' => [
                'limit' => $request->user()->tts_credit_limit,
                'used' => (int) ($request->user()->tts_credits_used ?? 0),
                'remaining' => $this->credits->remaining($request->user()),
            ],
            'pricing' => ['simple' => 4000, 'custom' => 4000],
            'max' => ['description' => 500, 'title' => 80, 'lyrics' => 5000, 'tags' => 500],
        ])->header('Cache-Control', 'no-store');
    }

    public function history(Request $request)
    {
        $this->ensureAccess($request);

        $items = MusicGeneration::query()
            ->where('user_id', $request->user()->id)
            ->whereNotIn('mode', [self::EFFECT_MODE, self::DIALOGUE_MODE, self::BOOK_MODE, self::ISOLATION_MODE])
            ->latest()
            ->limit(50)
            ->get()
            ->map(fn (MusicGeneration $generation) => $this->publicGeneration($generation))
            ->values();

        return response()->json(['success' => true, 'generations' => $items])
            ->header('Cache-Control', 'no-store');
    }

    public function generate(Request $request)
    {
        $this->ensureAccess($request);
        if (!$this->music->configured()) {
            return response()->json(['success' => false, 'message' => 'AI Music is not configured yet.'], 503);
        }

        $validated = $request->validate([
            'mode' => ['required', 'in:simple,custom'],
            'description' => ['nullable', 'string', 'max:500'],
            'make_instrumental' => ['nullable', 'boolean'],
            'title' => ['nullable', 'string', 'max:80'],
            'lyrics' => ['nullable', 'string', 'max:5000'],
            'tags' => ['nullable', 'string', 'max:500'],
            'vocal_gender' => ['nullable', 'in:m,f'],
            'async' => ['nullable', 'boolean'],
        ]);

        $mode = $validated['mode'];
        if ($mode === 'simple' && blank(trim((string) ($validated['description'] ?? '')))) {
            return response()->json(['success' => false, 'message' => 'Add a short description of the song first.'], 422);
        }
        if ($mode === 'custom' && blank(trim((string) ($validated['lyrics'] ?? '')))) {
            return response()->json(['success' => false, 'message' => 'Add lyrics for custom mode first.'], 422);
        }

        $payload = [
            'mode' => $mode,
            'make_instrumental' => $request->boolean('make_instrumental'),
            'async' => true,
        ];
        foreach (['description', 'title', 'lyrics', 'tags', 'vocal_gender'] as $field) {
            if (filled($validated[$field] ?? null)) {
                $payload[$field] = trim((string) $validated[$field]);
            }
        }

        return $this->generateAudio($request, $payload, $payload, self::GENERATION_COST);
    }

    public function effects(Request $request)
    {
        $this->ensureAccess($request);

        return view('templates.basic.user.sound-effects', [
            'pageTitle' => 'Sound Effects',
            'configured' => $this->music->configured(),
            'cost' => self::EFFECT_COST,
            'effects' => MusicGeneration::query()
                ->where('user_id', $request->user()->id)
                ->where('mode', self::EFFECT_MODE)
                ->latest()->limit(20)->get()
                ->map(fn (MusicGeneration $generation) => $this->publicGeneration($generation)),
        ]);
    }

    public function generateEffect(Request $request)
    {
        $this->ensureAccess($request);
        abort_unless($this->music->configured(), 503);
        $validated = $request->validate([
            'text' => ['required', 'string', 'min:3', 'max:450'],
            'duration_seconds' => ['nullable', 'numeric', 'between:0.5,30'],
            'prompt_influence' => ['nullable', 'numeric', 'between:0,1'],
            'loop' => ['nullable', 'boolean'],
        ]);
        $provider = ['text' => $validated['text'], 'loop' => $request->boolean('loop'), 'async' => true];
        foreach (['duration_seconds', 'prompt_influence'] as $field) {
            if (isset($validated[$field])) {
                $provider[$field] = (float) $validated[$field];
            }
        }

        return $this->generateAudio($request, ['mode' => self::EFFECT_MODE, 'description' => $provider['text']], $provider, self::EFFECT_COST);
    }

    public function dialogue(Request $request)
    {
        $this->ensureAccess($request);

        return view('templates.basic.user.dialogue', [
            'pageTitle' => 'Text to Dialogue',
            'configured' => $this->music->configured(),
            'voices' => $this->music->configured() ? $this->dialogueVoices() : [],
            'dialogues' => MusicGeneration::query()
                ->where('user_id', $request->user()->id)
                ->where('mode', self::DIALOGUE_MODE)
                ->latest()->limit(20)->get()
                ->map(fn (MusicGeneration $generation) => $this->publicGeneration($generation)),
        ]);
    }

    public function generateDialogue(Request $request)
    {
        $this->ensureAccess($request);
        abort_unless($this->music->configured(), 503);
        $validated = $request->validate([
            'text' => ['required', 'string', 'min:5', 'max:10000'],
            'speakers' => ['required', 'array', 'list', 'min:2', 'max:26'],
            'speakers.*' => ['required', 'regex:/^[A-Za-z0-9_-]{1,180}$/D'],
            'delay' => ['nullable', 'numeric', 'between:0,5'],
        ]);
        if (array_diff($validated['speakers'], array_keys($this->dialogueVoices()))) {
            return response()->json(['message' => 'Use the voice picker to choose an available voice for each speaker.'], 422);
        }
        $lines = preg_split('/\R/u', $validated['text'], -1, PREG_SPLIT_NO_EMPTY);
        $speakerLimit = count($validated['speakers']);
        $used = [];
        foreach ($lines as $line) {
            if (!preg_match('/^([A-Z])>\s*(\S.*)$/u', trim($line), $parts) || ord($parts[1]) - ord('A') >= $speakerLimit) {
                return response()->json(['message' => 'Start each line with a configured speaker, for example A> Hello.'], 422);
            }
            $used[$parts[1]] = true;
        }
        if (count($used) < 2) {
            return response()->json(['message' => 'Add lines for at least two speakers.'], 422);
        }

        $provider = [
            'text' => $validated['text'],
            'speakers' => array_map(fn ($voice) => ['voice_id' => $voice, 'speed' => 1.0], $validated['speakers']),
            'delay' => (float) ($validated['delay'] ?? .3),
            'async' => true,
        ];

        return $this->generateAudio($request, ['mode' => self::DIALOGUE_MODE, 'description' => $provider['text']], $provider, mb_strlen($provider['text']));
    }

    public function audiobooks(Request $request)
    {
        return $this->audioWorkspace($request, self::BOOK_MODE);
    }

    public function isolation(Request $request)
    {
        return $this->audioWorkspace($request, self::ISOLATION_MODE);
    }

    private function audioWorkspace(Request $request, string $mode)
    {
        $this->ensureAccess($request);
        $book = $mode === self::BOOK_MODE;
        $configured = $this->music->configured();

        return view('templates.basic.user.audio-workspace', [
            'pageTitle' => $book ? 'Audiobooks' : 'Audio Isolation',
            'book' => $book,
            'configured' => $configured,
            'voices' => $book && $configured ? $this->dialogueVoices() : [],
            'cost' => self::ISOLATION_COST,
            'jobs' => MusicGeneration::query()
                ->where('user_id', $request->user()->id)->where('mode', $mode)
                ->latest()->limit(20)->get()
                ->map(fn (MusicGeneration $generation) => $this->publicGeneration($generation)),
        ]);
    }

    public function generateChapter(Request $request)
    {
        $this->ensureAccess($request);
        abort_unless($this->music->configured(), 503);
        $data = $request->validate([
            'title' => ['required', 'string', 'max:80'],
            'chapter' => ['required', 'string', 'max:80'],
            'text' => ['nullable', 'required_without:manuscript', 'string', 'max:10000'],
            'manuscript' => ['nullable', 'file', 'mimes:txt', 'max:40'],
            'voice' => ['required', 'string'],
        ]);
        $text = trim($data['text'] ?? (isset($data['manuscript']) ? $data['manuscript']->get() : ''));
        if (!mb_check_encoding($text, 'UTF-8') || mb_strlen($text) < 3 || mb_strlen($text) > 10000 || !isset($this->dialogueVoices()[$data['voice']])) {
            return response()->json(['message' => 'Choose a voice and provide a UTF-8 chapter of 3 to 10,000 characters.'], 422);
        }

        return $this->generateAudio(
            $request, ['mode' => self::BOOK_MODE, 'title' => $data['title'], 'description' => $data['chapter']],
            ['text' => $text, 'voice_id' => $data['voice'], 'async' => true], mb_strlen($text)
        );
    }

    public function isolateAudio(Request $request)
    {
        $this->ensureAccess($request);
        abort_unless($this->music->configured(), 503);
        $data = $request->validate([
            'media' => ['required', 'file', 'mimes:mp3,wav,m4a,mp4,webm', 'max:20480'],
            'permission' => ['accepted'],
        ]);
        $file = $data['media'];
        $stream = fopen($file->getPathname(), 'rb');
        abort_unless($stream, 422);
        try {
            return $this->generateAudio(
                $request, ['mode' => self::ISOLATION_MODE, 'description' => mb_substr($file->getClientOriginalName(), 0, 120)],
                ['stream' => $stream, 'extension' => $file->extension()], self::ISOLATION_COST
            );
        } finally {
            if (is_resource($stream)) {
                fclose($stream);
            }
        }
    }

    private function dialogueVoices(): array
    {
        return \Illuminate\Support\Facades\Cache::remember('dcx_dialogue_public_voices', now()->addMinutes(5), function () {
            try {
                $result = app(\App\Services\OpenRadioTtsService::class)->voices(null, 1, 32);
                $voices = [];
                foreach ($result->successful() ? $result->json('data', []) : [] as $voice) {
                    $id = $voice['voice_id'] ?? $voice['id'] ?? null;
                    $name = $voice['name'] ?? null;
                    if (is_string($id) && is_string($name) && preg_match('/^[A-Za-z0-9_-]{1,180}$/D', $id)) {
                        $voices[$id] = $name;
                    }
                }

                return $voices;
            } catch (\Illuminate\Http\Client\ConnectionException) {
                return [];
            }
        });
    }

    private function generateAudio(Request $request, array $payload, array $providerPayload, int $cost)
    {
        if (!$this->credits->reserve($request->user(), $cost)) {
            return response()->json([
                'success' => false,
                'message' => 'This account does not have enough assigned credits for this generation.',
                'remaining' => $this->credits->remaining($request->user()),
            ], 402);
        }

        try {
            $upstream = match ($payload['mode']) {
                self::EFFECT_MODE => $this->music->soundEffect($providerPayload),
                self::DIALOGUE_MODE => $this->music->dialogue($providerPayload),
                self::BOOK_MODE => $this->music->narrate($providerPayload),
                self::ISOLATION_MODE => $this->music->isolate($providerPayload['stream'], $providerPayload['extension']),
                default => $this->music->generate($providerPayload),
            };
            if (!$upstream->successful()) {
                $this->credits->refund($request->user(), $cost);
                return $this->forwardError($upstream);
            }

            if ($this->isAudioResponse($upstream)) {
                $generation = MusicGeneration::create($this->generationAttributes($request, $payload));
                $generation->update(['credit_cost' => $cost]);
                $this->saveAudio($generation, $upstream->body(), (string) $upstream->header('Content-Type'));

                return response()->json([
                    'success' => true,
                    'generation' => $this->publicGeneration($generation),
                    'remaining_credits' => $this->credits->remaining($request->user()),
                ]);
            }

            $responsePayload = $upstream->json();
            $responsePayload = is_array($responsePayload) ? $responsePayload : [];
            $generation = MusicGeneration::create(array_merge(
                $this->generationAttributes($request, $payload),
                [
                    'task_id' => $this->findTaskId($responsePayload),
                    'status' => $this->normalizeStatus($this->findStatus($responsePayload) ?: 'queued'),
                    'provider_data' => $responsePayload,
                    'credit_cost' => $cost,
                ]
            ));

            $audioUrl = $this->findAudioUrl($responsePayload);
            if ($audioUrl && !$this->saveRemoteAudio($generation, $audioUrl)) {
                $generation->update(['status' => 'failed', 'error_message' => 'The generated audio could not be saved.']);
                $this->refundGenerationCredits($generation);
            }

            return response()->json([
                'success' => true,
                'generation' => $this->publicGeneration($generation->fresh()),
                'remaining_credits' => $this->credits->remaining($request->user()),
            ])->header('Cache-Control', 'no-store');
        } catch (\Throwable $e) {
            $this->credits->refund($request->user(), $cost);
            report($e);
            return response()->json([
                'success' => false,
                'message' => 'The audio service is temporarily unavailable. Your credits were restored; please try again.',
            ], 502)->header('Cache-Control', 'no-store');
        }
    }

    public function task(Request $request, MusicGeneration $generation)
    {
        $this->ensureAccess($request);
        abort_unless($generation->user_id === $request->user()->id, 404);

        if ($generation->status === 'completed' || $generation->status === 'failed') {
            return response()->json(['success' => true, 'generation' => $this->publicGeneration($generation)]);
        }
        if (blank($generation->task_id)) {
            return response()->json(['success' => true, 'generation' => $this->publicGeneration($generation)]);
        }

        $upstream = $this->music->task($generation->task_id);
        if (!$upstream->successful()) {
            return $this->forwardError($upstream);
        }

        $payload = $upstream->json();
        $payload = is_array($payload) ? $payload : [];
        $status = $this->normalizeStatus($this->findStatus($payload));
        $generation->provider_data = $payload;

        if (in_array($status, ['failed', 'error', 'cancelled', 'canceled'], true)) {
            $generation->status = 'failed';
            $generation->error_message = 'The audio generation could not be completed.';
            $this->refundGenerationCredits($generation);
        } elseif ($audioUrl = $this->findAudioUrl($payload)) {
            if (!$this->saveRemoteAudio($generation, $audioUrl)) {
                $generation->status = 'failed';
                $generation->error_message = 'The generated audio could not be saved.';
                $this->refundGenerationCredits($generation);
            }
        } elseif (filled($status)) {
            $generation->status = $status;
        }

        $generation->save();

        return response()->json(['success' => true, 'generation' => $this->publicGeneration($generation->fresh())])
            ->header('Cache-Control', 'no-store');
    }

    public function audio(Request $request, MusicGeneration $generation)
    {
        $this->ensureAccess($request);
        abort_unless($generation->user_id === $request->user()->id && $generation->audio_path, 404);
        abort_unless(Storage::disk('local')->exists($generation->audio_path), 404);

        return response()->file(Storage::disk('local')->path($generation->audio_path), [
            'Content-Type' => $generation->mime_type ?: 'audio/mpeg',
            'Cache-Control' => 'private, max-age=3600',
            'Accept-Ranges' => 'bytes',
        ]);
    }

    public function delete(Request $request, MusicGeneration $generation)
    {
        $this->ensureAccess($request);
        abort_unless($generation->user_id === $request->user()->id, 404);
        if ($generation->audio_path) {
            Storage::disk('local')->delete($generation->audio_path);
        }
        $generation->delete();

        return response()->json(['success' => true]);
    }

    private function ensureAccess(Request $request): void
    {
        abort_unless($request->user()?->tts_access === true, 403, 'AI Music access has not been assigned to this account.');
    }

    private function generationAttributes(Request $request, array $payload): array
    {
        return [
            'user_id' => $request->user()->id,
            'mode' => $payload['mode'],
            'description' => $payload['description'] ?? null,
            'title' => $payload['title'] ?? null,
            'lyrics' => $payload['lyrics'] ?? null,
            'tags' => $payload['tags'] ?? null,
            'vocal_gender' => $payload['vocal_gender'] ?? null,
            'make_instrumental' => (bool) ($payload['make_instrumental'] ?? false),
            'async' => true,
            'status' => 'queued',
            'credits_refunded' => false,
        ];
    }

    private function publicGeneration(MusicGeneration $generation): array
    {
        return [
            'id' => $generation->id,
            'mode' => $generation->mode,
            'title' => $generation->title,
            'description' => $generation->description,
            'status' => $generation->status,
            'error_message' => $generation->error_message,
            'audio_url' => $generation->audio_path ? route('user.music.audio', ['generation' => $generation]) : null,
            'created_at' => $generation->created_at?->toIso8601String(),
        ];
    }

    private function findTaskId(array $payload): ?string
    {
        foreach (['task_id', 'taskId', 'id'] as $key) {
            if (filled($payload[$key] ?? null)) return (string) $payload[$key];
        }
        foreach (['task_ids', 'taskIds'] as $key) {
            if (is_array($payload[$key] ?? null) && filled($payload[$key][0] ?? null)) {
                return (string) $payload[$key][0];
            }
        }
        foreach (['task', 'data', 'result'] as $key) {
            if (is_array($payload[$key] ?? null)) {
                $id = $this->findTaskId($payload[$key]);
                if ($id) return $id;
            }
        }
        foreach ($payload as $value) {
            if (is_array($value)) {
                $id = $this->findTaskId($value);
                if ($id) return $id;
            }
        }
        return null;
    }

    private function findAudioUrl(array $payload): ?string
    {
        foreach (['audio_url', 'audioUrl', 'download_url', 'downloadUrl', 'mp3_url', 'mp3Url', 'url'] as $key) {
            if (filter_var($payload[$key] ?? null, FILTER_VALIDATE_URL)) return (string) $payload[$key];
        }
        foreach (['audio', 'tracks', 'data', 'result', 'output', 'fileInfo', 'file_info'] as $key) {
            if (is_array($payload[$key] ?? null)) {
                $url = $this->findAudioUrl($payload[$key]);
                if ($url) return $url;
            }
        }
        foreach ($payload as $value) {
            if (is_array($value)) {
                $url = $this->findAudioUrl($value);
                if ($url) return $url;
            }
        }
        return null;
    }

    private function normalizeStatus(?string $status): ?string
    {
        $status = strtolower(trim((string) $status));
        return match ($status) {
            'succeeded', 'success', 'done', 'complete', 'completed', 'ready' => 'completed',
            'failed', 'error', 'cancelled', 'canceled', 'expired' => 'failed',
            'processing', 'running', 'in_progress', 'in-progress' => 'processing',
            default => $status !== '' ? $status : null,
        };
    }

    private function findStatus(array $payload): ?string
    {
        foreach (['status', 'state'] as $key) {
            if (filled($payload[$key] ?? null)) return strtolower((string) $payload[$key]);
        }
        foreach (['task', 'data', 'result'] as $key) {
            if (is_array($payload[$key] ?? null)) {
                $status = $this->findStatus($payload[$key]);
                if ($status) return $status;
            }
        }
        return null;
    }

    private function isAudioResponse(Response $response): bool
    {
        return str_starts_with(strtolower((string) $response->header('Content-Type')), 'audio/');
    }

    private function saveRemoteAudio(MusicGeneration $generation, string $audioUrl): bool
    {
        try {
            $task = $generation->task_id;
            if (in_array($generation->mode, [self::EFFECT_MODE, self::DIALOGUE_MODE, self::BOOK_MODE, self::ISOLATION_MODE], true)) {
                if (!$task || !ctype_digit($task)) {
                    return false;
                }
                $source = $this->music->taskAudio($task);
            } elseif ($task && $audioUrl === 'https://openradio.io/api/v1/tasks/' . rawurlencode($task) . '/audio') {
                $source = $this->music->taskAudio($task);
            } else {
                $source = Http::accept('*/*')->timeout(90)->connectTimeout(10)->get($audioUrl);
            }
            if (!$source->successful() || !str_starts_with(strtolower((string) $source->header('Content-Type')), 'audio/')) {
                return false;
            }
            $this->saveAudio($generation, $source->body(), (string) $source->header('Content-Type'));
            return true;
        } catch (\Throwable) {
            return false;
        }
    }

    private function saveAudio(MusicGeneration $generation, string $contents, string $mimeType): void
    {
        $mime = trim(explode(';', $mimeType)[0]) ?: 'audio/mpeg';
        $extension = match (strtolower($mime)) {
            'audio/wav', 'audio/x-wav' => 'wav',
            'audio/ogg' => 'ogg',
            'audio/mp4', 'audio/x-m4a' => 'm4a',
            default => 'mp3',
        };
        $path = 'music/' . $generation->user_id . '/' . Str::uuid() . '.' . $extension;
        Storage::disk('local')->put($path, $contents);
        $generation->update(['audio_path' => $path, 'mime_type' => $mime, 'status' => 'completed', 'error_message' => null]);
    }

    private function refundGenerationCredits(MusicGeneration $generation): void
    {
        if ($generation->credits_refunded || (int) $generation->credit_cost <= 0) {
            return;
        }

        $this->credits->refund($generation->user, (int) $generation->credit_cost);
        $generation->credits_refunded = true;
        $generation->saveQuietly();
    }

    private function forwardError(Response $upstream)
    {
        return response()->json([
            'success' => false,
            'message' => 'The music request could not be completed right now. Please try again.',
        ], $upstream->status() >= 400 ? $upstream->status() : 502)
            ->header('Cache-Control', 'no-store');
    }
}
