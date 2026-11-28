<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\TtsAudio;
use App\Models\TtsVoiceClone;
use App\Services\OpenRadioTtsService;
use App\Services\UserAudioCreditService;
use Illuminate\Http\Client\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TextToSpeechController extends Controller
{
    public function __construct(
        private readonly OpenRadioTtsService $tts,
        private readonly UserAudioCreditService $credits
    )
    {
    }

    public function index(Request $request)
    {
        $this->ensureAccess($request);
        $pageTitle = 'Text to Speech';
        $setting = $this->tts->setting();
        $initialVoiceId = trim((string) $request->query('voice_id', ''));
        $initialVoice = preg_match('/^[A-Za-z0-9_-]{1,180}$/', $initialVoiceId)
            ? [
                'voice_id' => $initialVoiceId,
                'name' => mb_substr(trim((string) $request->query('voice_name', 'Cloned voice')), 0, 120),
                'provider' => 'clone',
                'description' => 'Your cloned voice',
            ]
            : null;

        return view('templates.basic.user.tts-studio', [
            'pageTitle' => $pageTitle,
            'configured' => $this->tts->configured(),
            'defaultVoiceId' => $setting?->default_voice_id,
            'initialVoice' => $initialVoice,
        ]);
    }

    /**
     * Keep the complete API-backed voice library available as its own page.
     * The Studio editor lives at /user/tts; this page preserves the original
     * searchable, filterable, paginated library experience.
     */
    public function library(Request $request)
    {
        $this->ensureAccess($request);
        $setting = $this->tts->setting();

        return view('templates.basic.user.tts', [
            'pageTitle' => 'Voice Library',
            'configured' => $this->tts->configured(),
            'defaultVoiceId' => $setting?->default_voice_id,
        ]);
    }

    public function cloning(Request $request)
    {
        $this->ensureAccess($request);

        return view('templates.basic.user.voice-cloning', [
            'pageTitle' => 'Voice Cloning',
            'configured' => $this->tts->configured(),
        ]);
    }

    public function clones(Request $request)
    {
        $this->ensureAccess($request);
        if (!$this->tts->configured()) {
            return response()->json(['success' => false, 'message' => 'Text-to-speech is not configured yet.'], 503);
        }

        $upstream = $this->tts->voiceClones();
        if (!$upstream->successful()) {
            return $this->forwardClone($upstream);
        }

        $payload = $upstream->json();
        $payload = is_array($payload) ? $payload : [];
        // The upstream API key belongs to the platform, so its clone catalog
        // can contain clones created by other ToolsByDcx users. Never expose
        // those rows; use the local ownership table as the source of truth
        // and only use the upstream response to enrich matching records.
        $remote = collect($this->cloneRows($payload))
            ->keyBy(fn (array $clone) => (string) ($clone['voice_id'] ?? ''));
        $local = TtsVoiceClone::query()
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get()
            ->map(function (TtsVoiceClone $clone) use ($remote) {
                $id = (string) $clone->clone_id;
                $upstream = $remote->get($id, []);
                $metadata = is_array($clone->metadata) ? $clone->metadata : [];

                return [
                    'id' => $id,
                    'voice_id' => $id,
                    'name' => $clone->name ?: ($upstream['name'] ?? 'Voice clone'),
                    'description' => $clone->description ?: ($upstream['description'] ?? null),
                    'preview_url' => $metadata['preview_url'] ?? $metadata['previewUrl'] ?? ($upstream['preview_url'] ?? null),
                    'language' => $metadata['language'] ?? ($upstream['language'] ?? null),
                    'gender' => $metadata['gender'] ?? ($upstream['gender'] ?? null),
                    'provider' => 'clone',
                ];
            })
            ->all();

        $merged = collect($local)->filter(fn ($clone) => filled($clone['voice_id'] ?? null))->values()->all();

        if (array_key_exists('data', $payload)) {
            $payload['data'] = $merged;
        } else {
            $payload['clones'] = $merged;
        }
        $payload['total'] = count($merged);

        return response()->json($payload, $upstream->status())
            ->header('Cache-Control', 'no-store');
    }

    public function createClone(Request $request)
    {
        $this->ensureAccess($request);
        if (!$this->tts->configured()) {
            return response()->json(['success' => false, 'message' => 'Text-to-speech is not configured yet.'], 503);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            // OpenRadio's voice-clones endpoint accepts MP3, WAV, M4A and
            // FLAC reference samples up to 20 MB.
            'audio' => ['required', 'file', 'mimes:mp3,wav,m4a,aac,flac', 'max:20480'],
            'consent' => ['accepted'],
        ]);

        $upstream = $this->tts->createVoiceClone(
            $validated['audio'],
            trim($validated['name'])
        );

        if ($upstream->successful()) {
            $payload = $upstream->json();
            $rows = is_array($payload) ? $this->cloneRows($payload) : [];
            $clone = $rows[0] ?? null;
            if ($clone && filled($clone['voice_id'] ?? null)) {
                TtsVoiceClone::updateOrCreate(
                    ['user_id' => $request->user()->id, 'clone_id' => (string) $clone['voice_id']],
                    [
                        'name' => (string) ($clone['name'] ?? $validated['name']),
                        'description' => $clone['description'] ?? null,
                        'metadata' => is_array($payload) ? $payload : null,
                    ]
                );
            }
        }

        return $this->forwardClone($upstream);
    }

    public function deleteClone(Request $request, string $clone)
    {
        $this->ensureAccess($request);
        if (!$this->tts->configured()) {
            return response()->json(['success' => false, 'message' => 'Text-to-speech is not configured yet.'], 503);
        }

        abort_unless(preg_match('/^[A-Za-z0-9_-]{1,180}$/', $clone), 404);

        $upstream = $this->tts->deleteVoiceClone($clone);
        if ($upstream->successful()) {
            TtsVoiceClone::query()
                ->where('user_id', $request->user()->id)
                ->where('clone_id', $clone)
                ->delete();
        }

        return $this->forwardClone($upstream);
    }

    public function voices(Request $request)
    {
        $this->ensureAccess($request);
        if (!$this->tts->configured()) {
            return response()->json(['success' => false, 'message' => 'Text-to-speech is not configured yet.'], 503);
        }

        $request->validate([
            'search' => ['nullable', 'string', 'max:80'],
            'page' => ['nullable', 'integer', 'min:1', 'max:2000'],
            'page_size' => ['nullable', 'integer', 'min:1', 'max:100'],
            'provider' => ['nullable', 'string', 'max:40'],
            'language' => ['nullable', 'string', 'max:80'],
            'accent' => ['nullable', 'string', 'max:80'],
            'gender' => ['nullable', 'string', 'max:40'],
            'age' => ['nullable', 'string', 'max:40'],
            'category' => ['nullable', 'string', 'max:80'],
        ]);

        $search = $request->input('search');
        $page = (int) $request->input('page', 1);
        $pageSize = (int) $request->input('page_size', 24);
        $filters = $request->only(['language', 'accent', 'gender', 'age', 'category']);
        $provider = $request->input('provider', 'elevenlabs');

        if (strtolower((string) $provider) === 'all') {
            return response()->json($this->forwardVoicePayload($this->tts->allVoices($search, $page, $pageSize, $filters)))
                ->header('Cache-Control', 'no-store');
        }

        return $this->forwardVoices($this->tts->voices($search, $page, $pageSize, $filters, $provider));
    }

    /**
     * Browser-safe Studio bootstrap data. The API secret and raw /me payload
     * never leave Laravel; only display-safe account fields are returned.
     */
    public function studioData(Request $request)
    {
        $this->ensureAccess($request);
        if (!$this->tts->configured()) {
            return response()->json(['success' => false, 'message' => 'Text-to-speech is not configured yet.'], 503);
        }

        return response()->json([
            'success' => true,
            'user_credits' => [
                'limit' => $request->user()->tts_credit_limit,
                'used' => (int) ($request->user()->tts_credits_used ?? 0),
                'remaining' => $this->credits->remaining($request->user()),
            ],
            // OpenRadio's official Studio publishes these as editor helper
            // menus. They are served from our Studio endpoint so the page has
            // one live source of truth and no duplicated browser constants.
            'editor_helpers' => $this->studioEditorHelpers(),
            'providers' => [
                ['id' => 'elevenlabs', 'label' => 'ElevenLabs'],
                ['id' => 'minimax', 'label' => 'Fire TTS'],
                ['id' => 'edge', 'label' => 'Edge TTS'],
                ['id' => 'fishaudio', 'label' => 'Fish Audio'],
            ],
            'models' => [
                'elevenlabs' => [
                    ['id' => 'eleven_v4', 'label' => 'ElevenLabs V4 — fastest & most emotive (New)'],
                    ['id' => 'eleven_v4_turbo', 'label' => 'ElevenLabs V4 Turbo — ultra-fast emotive'],
                    ['id' => 'eleven_v3', 'label' => 'ElevenLabs V3 — expressive'],
                    ['id' => 'eleven_turbo_v2_5', 'label' => 'ElevenLabs V2.5 — classic fast'],
                ],
            ],
            'languages' => ['Detect Language', 'English', 'Urdu', 'Arabic', 'Hindi', 'Spanish', 'French', 'German'],
            'pricing' => [
                'elevenlabs' => ['multiplier' => 1.2, 'free' => false],
                'minimax' => ['multiplier' => 1, 'free' => false],
                'fishaudio' => ['multiplier' => 1, 'free' => false],
                'edge' => ['multiplier' => 0, 'free' => true],
            ],
            'public_api_capabilities' => [
                'account' => true,
                'voices' => true,
                'history' => false,
                'models' => false,
            ],
        ])->header('Cache-Control', 'no-store');
    }

    public function history(Request $request)
    {
        $this->ensureAccess($request);

        $audios = TtsAudio::query()
            ->where('user_id', $request->user()->id)
            ->latest()
            ->limit(50)
            ->get()
            ->map(fn (TtsAudio $audio) => [
                'id' => $audio->id,
                'voice_id' => $audio->voice_id,
                'text' => $audio->text,
                'created_at' => $audio->created_at?->toIso8601String(),
                'audio_url' => route('user.tts.audio', ['audio' => $audio]),
            ]);

        return response()->json(['success' => true, 'audios' => $audios])
            ->header('Cache-Control', 'no-store');
    }

    public function audio(Request $request, TtsAudio $audio)
    {
        $this->ensureAccess($request);
        abort_unless($audio->user_id === $request->user()->id, 404);

        if (!Storage::disk('local')->exists($audio->path)) {
            abort(404);
        }

        return response()->file(Storage::disk('local')->path($audio->path), [
            'Content-Type' => $audio->mime_type,
            'Cache-Control' => 'private, max-age=3600',
            'Accept-Ranges' => 'bytes',
        ]);
    }

    public function persist(Request $request)
    {
        $this->ensureAccess($request);

        $validated = $request->validate([
            'audio_url' => ['required', 'url', 'max:2000'],
            'text' => ['required', 'string', 'max:100000'],
            'voice_id' => ['required', 'string', 'max:160'],
        ]);

        $source = Http::accept('*/*')
            // Long-form OpenRadio results can be several minutes long.
            ->timeout(300)
            ->connectTimeout(15)
            ->get($validated['audio_url']);

        if (!$source->successful() || !str_starts_with(strtolower((string) $source->header('Content-Type')), 'audio/')) {
            return response()->json(['success' => false, 'message' => 'The generated audio could not be saved.'], 422);
        }

        return $this->saveAudio($request->user(), $validated['text'], $validated['voice_id'], $source->body(), (string) $source->header('Content-Type'));
    }

    public function generate(Request $request)
    {
        $this->ensureAccess($request);
        if (!$this->tts->configured()) {
            return response()->json(['success' => false, 'message' => 'Text-to-speech is not configured yet.'], 503);
        }

        $validated = $request->validate([
            'text' => ['required', 'string', 'max:100000'],
            'voice_id' => ['nullable', 'string', 'max:160'],
            'model' => ['nullable', 'string', 'in:eleven_v4,eleven_v4_turbo,eleven_v3,eleven_turbo_v2_5'],
            'model_id' => ['nullable', 'string', 'in:eleven_multilingual_v2,eleven_turbo_v2_5,eleven_v3'],
            'speed' => ['nullable', 'numeric', 'between:0.5,1.5'],
        ]);

        $voiceId = trim((string) ($validated['voice_id'] ?? ''));
        if ($voiceId === '') {
            $voiceId = trim((string) ($this->tts->setting()?->default_voice_id ?? ''));
        }
        if ($voiceId === '') {
            return response()->json(['success' => false, 'message' => 'Choose a voice before generating audio.'], 422);
        }

        $text = trim($validated['text']);
        $creditCost = $this->ttsCreditCost($text);
        if (!$this->credits->reserve($request->user(), $creditCost)) {
            return response()->json([
                'success' => false,
                'message' => 'This account does not have enough assigned TTS credits for that request.',
                'remaining' => $this->credits->remaining($request->user()),
            ], 402);
        }

        try {
            $modelId = $this->normalizeModelId($validated['model_id'] ?? $validated['model'] ?? null);
            // OpenRadio automatically stitches scripts over 5,000 characters.
            // Start anything beyond roughly two minutes asynchronously as well,
            // because even a sub-5,000-character script can exceed the HTTP
            // timeout when rendered with a premium or cloned voice.
            $isLongForm = mb_strlen($text) > 2000;
            $upstream = $this->tts->synthesize($text, $voiceId, $modelId, $isLongForm, (float) ($validated['speed'] ?? 1.0));
            if ($upstream->successful() && str_starts_with(strtolower((string) $upstream->header('Content-Type')), 'audio/')) {
                return $this->saveAudio($request->user(), $text, $voiceId, $upstream->body(), (string) $upstream->header('Content-Type'));
            }

            if (!$upstream->successful()) {
                $this->credits->refund($request->user(), $creditCost);
                return $this->forward($upstream);
            }

            $payload = $upstream->json();
            $payload = is_array($payload) ? $payload : [];
            $taskId = $this->findTaskId($payload);
            $audioUrl = $this->findAudioUrl($payload);

            if ($taskId) {
                // Keep the reservation while the provider task is processing.
                // The task endpoint settles it when the task completes or fails.
                $this->rememberTaskCredit($request->user()->id, $taskId, $creditCost);
                return $this->jsonWithRemaining($payload, $request->user());
            }

            if ($audioUrl) {
                return $this->jsonWithRemaining($payload, $request->user());
            }

            // A successful response without audio or a task is not billable.
            $this->credits->refund($request->user(), $creditCost);
            return $this->jsonWithRemaining($payload ?: ['success' => false, 'message' => 'The speech service returned an invalid response.'], $request->user());
        } catch (\Throwable $e) {
            $this->credits->refund($request->user(), $creditCost);
            report($e);
            return response()->json([
                'success' => false,
                'message' => 'The speech service is temporarily unavailable. Your credits were restored; please try again.',
            ], 502)->header('Cache-Control', 'no-store');
        }
    }

    public function task(Request $request, string $task)
    {
        $this->ensureAccess($request);
        if (!$this->tts->configured()) {
            return response()->json(['success' => false, 'message' => 'Text-to-speech is not configured yet.'], 503);
        }

        abort_unless(preg_match('/^[A-Za-z0-9_-]{1,160}$/', $task), 404);

        $upstream = $this->tts->task($task);
        if (!$upstream->successful()) {
            // OpenRadio can briefly return a transient 409/425/429/5xx while
            // an asynchronous task is being materialized. Let the browser
            // continue polling instead of turning a temporary provider state
            // into a failed generation.
            if (in_array($upstream->status(), [409, 425, 429, 500, 502, 503, 504], true)) {
                return response()->json([
                    'success' => true,
                    'status' => 'processing',
                    'retryable' => true,
                    'message' => 'Audio is still processing.',
                    'remaining_credits' => $this->credits->remaining($request->user()),
                ], 202)->header('Cache-Control', 'no-store');
            }

            // A terminal provider error must release the reservation created
            // by generate(), otherwise a failed task permanently consumes the
            // user's assigned quota.
            $this->settleTaskCredit($request->user(), $task, true);
            return $this->forward($upstream);
        }

        if (str_starts_with(strtolower((string) $upstream->header('Content-Type')), 'audio/')) {
            $this->settleTaskCredit($request->user(), $task, false);
            return $this->forward($upstream);
        }

        $payload = $upstream->json();
        $payload = is_array($payload) ? $payload : [];
        $status = $this->findTaskStatus($payload);
        $audioUrl = $this->findAudioUrl($payload);
        if ($audioUrl || in_array($status, ['completed', 'succeeded', 'success', 'done', 'ready'], true)) {
            $this->settleTaskCredit($request->user(), $task, false);
        } elseif (in_array($status, ['failed', 'error', 'cancelled', 'canceled', 'expired'], true)) {
            $this->settleTaskCredit($request->user(), $task, true);
        }

        return $this->jsonWithRemaining($payload, $request->user());
    }

    private function rememberTaskCredit(int $userId, string $task, int $amount): void
    {
        Cache::put($this->taskCreditKey($userId, $task), $amount, now()->addHours(2));
    }

    private function settleTaskCredit($user, string $task, bool $refund): void
    {
        $amount = Cache::pull($this->taskCreditKey($user->id, $task));
        if ($refund && is_numeric($amount)) {
            $this->credits->refund($user, (int) $amount);
        }
    }

    private function taskCreditKey(int $userId, string $task): string
    {
        return 'tts-credit-reservation:' . $userId . ':' . $task;
    }

    private function jsonWithRemaining(array $payload, $user)
    {
        $payload['remaining_credits'] = $this->credits->remaining($user);

        return response()->json($payload)->header('Cache-Control', 'no-store');
    }

    private function findTaskId(array $payload): ?string
    {
        foreach (['task_id', 'taskId', 'id'] as $key) {
            if (filled($payload[$key] ?? null)) {
                return (string) $payload[$key];
            }
        }
        foreach (['task', 'data', 'result'] as $key) {
            if (is_array($payload[$key] ?? null)) {
                $task = $this->findTaskId($payload[$key]);
                if ($task) {
                    return $task;
                }
            }
        }

        return null;
    }

    private function findTaskStatus(array $payload): ?string
    {
        foreach (['status', 'state'] as $key) {
            if (filled($payload[$key] ?? null)) {
                return strtolower((string) $payload[$key]);
            }
        }
        foreach (['task', 'data', 'result'] as $key) {
            if (is_array($payload[$key] ?? null)) {
                $status = $this->findTaskStatus($payload[$key]);
                if ($status) {
                    return $status;
                }
            }
        }

        return null;
    }

    private function findAudioUrl(array $payload): ?string
    {
        foreach (['audio_url', 'audioUrl', 'download_url', 'downloadUrl', 'url'] as $key) {
            if (filter_var($payload[$key] ?? null, FILTER_VALIDATE_URL)) {
                return (string) $payload[$key];
            }
        }
        foreach (['audio', 'data', 'result', 'output'] as $key) {
            if (is_array($payload[$key] ?? null)) {
                $url = $this->findAudioUrl($payload[$key]);
                if ($url) {
                    return $url;
                }
            }
        }
        foreach ($payload as $value) {
            if (is_array($value)) {
                $url = $this->findAudioUrl($value);
                if ($url) {
                    return $url;
                }
            }
        }

        return null;
    }

    private function forward(Response $upstream)
    {
        if (str_starts_with(strtolower((string) $upstream->header('Content-Type')), 'audio/')) {
            return response($upstream->body(), $upstream->status())
                ->header('Content-Type', $upstream->header('Content-Type'))
                ->header('Cache-Control', 'no-store');
        }

        if (!$upstream->successful()) {
            $payload = $upstream->json();
            $message = $this->upstreamMessage($payload);

            return response()->json([
                'success' => false,
                'message' => filled($message)
                    ? 'Speech generation failed: ' . $message
                    : 'The speech service is temporarily unavailable.',
            ], $upstream->status())
                ->header('Cache-Control', 'no-store');
        }

        $payload = $upstream->json();
        if (!is_array($payload)) {
            $payload = ['success' => false, 'message' => 'The speech service returned an invalid response.'];
        }

        return response()->json($payload, $upstream->status())
            ->header('Cache-Control', 'no-store');
    }

    /**
     * Read only a short, safe message from an upstream JSON error. The old
     * implementation discarded the useful provider detail and always showed
     * the same generic message, making real validation/rate-limit failures
     * impossible to diagnose from the UI.
     */
    private function upstreamMessage(mixed $payload): ?string
    {
        if (is_string($payload)) {
            $message = $payload;
        } elseif (is_array($payload)) {
            $message = null;
            foreach (['message', 'error', 'detail', 'title'] as $key) {
                $candidate = $payload[$key] ?? null;
                if (is_string($candidate) && trim($candidate) !== '') {
                    $message = $candidate;
                    break;
                }
                if (is_array($candidate)) {
                    $message = $this->upstreamMessage($candidate);
                    if ($message) {
                        break;
                    }
                }
            }
        } else {
            $message = null;
        }

        if (!filled($message)) {
            return null;
        }

        $message = trim(preg_replace('/\s+/', ' ', strip_tags((string) $message)));
        // Never reflect credentials or a long signed provider URL to a user.
        $message = preg_replace('/bearer\s+[A-Za-z0-9._-]+/i', 'authorization token', $message);
        $message = preg_replace('/https?:\/\/[^\s]+/i', 'provider URL', $message);
        $message = preg_replace('/\bopenradio(?:\.io)?\b/i', 'speech service', $message);

        return mb_substr($message, 0, 240);
    }

    private function forwardClone(Response $upstream)
    {
        if (!$upstream->successful()) {
            $payload = $upstream->json();
            $message = is_array($payload)
                ? ($payload['message'] ?? $payload['error'] ?? null)
                : null;

            if (!$message || $upstream->status() === 404 || str_contains($upstream->body(), 'Cannot POST')) {
                $message = 'Voice-clone creation is not available through the current speech service integration. Please contact an administrator.';
            }

            return response()->json([
                'success' => false,
                'message' => $message,
            ], 502)->header('Cache-Control', 'no-store');
        }

        return $this->forward($upstream);
    }

    /**
     * Normalize the different clone response envelopes used by OpenRadio.
     * The developer API has returned `data`, `clones`, and `clone` envelopes
     * over time, so the application keeps one browser-safe shape.
     */
    private function cloneRows(array $payload): array
    {
        $rows = $payload['clones'] ?? $payload['data'] ?? null;
        if (is_array($payload['clone'] ?? null)) {
            $rows = [$payload['clone']];
        }
        if (!is_array($rows)) {
            $rows = $this->cloneId($payload) ? [$payload] : [];
        } elseif (array_is_list($rows) === false && $this->cloneId($rows)) {
            $rows = [$rows];
        }

        return collect($rows)
            // Collection::filter passes both value and key to callbacks;
            // PHP's is_array() accepts only one argument, so use an explicit
            // closure to avoid a production ArgumentCountError here.
            ->filter(fn ($clone) => is_array($clone))
            ->map(function (array $clone) {
                $id = $this->cloneId($clone);
                return [
                    'id' => $id,
                    'voice_id' => $id,
                    'name' => (string) ($clone['name'] ?? $clone['display_name'] ?? $clone['label'] ?? 'Voice clone'),
                    'description' => $clone['description'] ?? null,
                    'preview_url' => $clone['preview_url'] ?? $clone['previewUrl'] ?? null,
                    'language' => $clone['language'] ?? null,
                    'gender' => $clone['gender'] ?? null,
                    'provider' => 'clone',
                ];
            })
            ->filter(fn (array $clone) => filled($clone['voice_id']))
            ->values()
            ->all();
    }

    private function cloneId(array $clone): ?string
    {
        foreach (['voice_id', 'voiceId', 'clone_id', 'cloneId', 'id'] as $key) {
            if (filled($clone[$key] ?? null)) {
                return (string) $clone[$key];
            }
        }

        return null;
    }

    private function forwardVoices(Response $upstream)
    {
        if (!$upstream->successful()) {
            return $this->forward($upstream);
        }

        $payload = $this->forwardVoicePayload($upstream->json());
        if (!is_array($payload) || !is_array($payload['data'] ?? null)) {
            return $this->forward($upstream);
        }

        return response()->json($payload, $upstream->status())
            ->header('Cache-Control', 'no-store');
    }

    private function forwardVoicePayload(?array $payload): array
    {
        if (!is_array($payload)) {
            return ['success' => false, 'message' => 'The speech service returned an invalid response.'];
        }

        foreach ($payload['data'] ?? [] as &$voice) {
            if (is_array($voice) && filled($voice['language'] ?? null)) {
                $voice['language_label'] = $this->languageLabel((string) $voice['language']);
            }
        }
        unset($voice);

        return $payload;
    }

    private function languageLabel(string $language): string
    {
        $language = str_replace('_', '-', trim($language));
        if (class_exists(\Locale::class)) {
            $label = \Locale::getDisplayLanguage($language, 'en');
            if (filled($label)) {
                return $label;
            }
        }

        return $language;
    }

    private function studioEditorHelpers(): array
    {
        return [
            'emotions' => [
                ['id' => 'happy', 'label' => 'Happy', 'insert' => '[happy]'],
                ['id' => 'excited', 'label' => 'Excited', 'insert' => '[excited]'],
                ['id' => 'sad', 'label' => 'Sad', 'insert' => '[sad]'],
                ['id' => 'angry', 'label' => 'Angry', 'insert' => '[angry]'],
                ['id' => 'fearful', 'label' => 'Fearful', 'insert' => '[fearful]'],
                ['id' => 'surprised', 'label' => 'Surprised', 'insert' => '[surprised]'],
                ['id' => 'sarcastic', 'label' => 'Sarcastic', 'insert' => '[sarcastic]'],
                ['id' => 'curious', 'label' => 'Curious', 'insert' => '[curious]'],
                ['id' => 'serious', 'label' => 'Serious', 'insert' => '[serious]'],
                ['id' => 'shouting', 'label' => 'Shouting', 'insert' => '[shouting]'],
                ['id' => 'disgusted', 'label' => 'Disgusted', 'insert' => '[disgusted]'],
            ],
            'pauses' => [
                ['id' => 'short', 'label' => 'Short', 'insert' => '<break time="500ms"/>'],
                ['id' => 'medium', 'label' => 'Medium', 'insert' => '<break time="1000ms"/>'],
                ['id' => 'long', 'label' => 'Long', 'insert' => '<break time="2000ms"/>'],
                ['id' => 'x-long', 'label' => 'X-Long', 'insert' => '<break time="3000ms"/>'],
            ],
            'sound_tags' => [
                ['id' => 'laughs', 'label' => 'Laugh [laughs]', 'insert' => '[laughs]'],
                ['id' => 'chuckles', 'label' => 'Chuckle [chuckles]', 'insert' => '[chuckles]'],
                ['id' => 'giggles', 'label' => 'Giggle [giggles]', 'insert' => '[giggles]'],
                ['id' => 'sighs', 'label' => 'Sigh [sighs]', 'insert' => '[sighs]'],
                ['id' => 'gasps', 'label' => 'Gasp [gasps]', 'insert' => '[gasps]'],
                ['id' => 'whispers', 'label' => 'Whisper [whispers]', 'insert' => '[whispers]'],
                ['id' => 'crying', 'label' => 'Crying [crying]', 'insert' => '[crying]'],
                ['id' => 'coughs', 'label' => 'Cough [coughs]', 'insert' => '[coughs]'],
                ['id' => 'clears-throat', 'label' => 'Clear throat', 'insert' => '[clears throat]'],
                ['id' => 'applause', 'label' => 'Applause [applause]', 'insert' => '[applause]'],
                ['id' => 'breathing', 'label' => 'Breathing [breathing]', 'insert' => '[breathing]'],
            ],
        ];
    }

    private function ensureAccess(Request $request): void
    {
        abort_unless($request->user()?->tts_access === true, 403, 'Text-to-Speech access has not been assigned to this account.');
    }

    private function ttsCreditCost(string $text): int
    {
        // OpenRadio bills ElevenLabs-style TTS by characters; reserve a small
        // integer amount before the request so concurrent generations cannot
        // overspend a user's assigned quota.
        return max(1, (int) ceil(mb_strlen($text) * 1.2));
    }

    /**
     * Keep the existing Studio model IDs working while sending the field and
     * values documented by OpenRadio's public API.
     */
    private function normalizeModelId(?string $model): ?string
    {
        if (!filled($model)) {
            return null;
        }

        return match ($model) {
            'eleven_v4' => 'eleven_multilingual_v2',
            'eleven_v4_turbo', 'eleven_turbo_v2_5' => 'eleven_turbo_v2_5',
            'eleven_v3' => 'eleven_v3',
            'eleven_multilingual_v2' => 'eleven_multilingual_v2',
            default => null,
        };
    }

    private function saveAudio($user, string $text, string $voiceId, string $contents, string $mimeType)
    {
        $extension = match (strtolower(trim(explode(';', $mimeType)[0]))) {
            'audio/wav', 'audio/x-wav' => 'wav',
            'audio/ogg' => 'ogg',
            'audio/mp4', 'audio/x-m4a' => 'm4a',
            default => 'mp3',
        };
        $path = 'tts/' . $user->id . '/' . Str::uuid() . '.' . $extension;
        Storage::disk('local')->put($path, $contents);
        $audio = TtsAudio::create([
            'user_id' => $user->id,
            'voice_id' => $voiceId,
            'text' => $text,
            'path' => $path,
            'mime_type' => trim(explode(';', $mimeType)[0]) ?: 'audio/mpeg',
        ]);

        return response()->json([
            'success' => true,
            'audio_id' => $audio->id,
            'audio_url' => route('user.tts.audio', ['audio' => $audio]),
            'remaining_credits' => $this->credits->remaining($user),
        ])->header('Cache-Control', 'no-store');
    }
}
