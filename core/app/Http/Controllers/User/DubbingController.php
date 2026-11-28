<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Client\ConnectionException;
use App\Services\OpenRadioTtsService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

final class DubbingController extends Controller
{
    private const LANGUAGES = [
        'ar' => 'Arabic', 'en' => 'English', 'fr' => 'French', 'de' => 'German',
        'hi' => 'Hindi', 'it' => 'Italian', 'ja' => 'Japanese', 'pt' => 'Portuguese',
        'es' => 'Spanish', 'tr' => 'Turkish', 'ur' => 'Urdu',
    ];

    public function __construct(private readonly OpenRadioTtsService $voice)
    {
    }

    public function index(Request $request)
    {
        $this->authorizeVoiceAccess($request);

        return view('templates.basic.user.dubbing', [
            'pageTitle' => 'AI Dubbing',
            'enabled' => $this->enabled(),
            'languages' => self::LANGUAGES,
            'history' => $this->history($request),
            'project' => $this->project($request),
        ]);
    }

    public function store(Request $request)
    {
        $this->authorizeVoiceAccess($request);
        abort_unless($this->enabled(), 503);
        $validated = $request->validate([
            'media' => ['required', 'file', 'mimes:mp3,wav,m4a,mp4,webm', 'max:20480'],
            'language' => ['required', Rule::in(array_keys(self::LANGUAGES))],
            'source_language' => ['nullable', Rule::in(array_keys(self::LANGUAGES))],
            'speakers' => ['nullable', 'integer', 'between:0,10'],
            'standard_voices' => ['nullable', 'boolean'],
            'drop_background_audio' => ['nullable', 'boolean'],
            'permission' => ['accepted'],
        ]);
        $file = $validated['media'];
        $stream = fopen($file->getPathname(), 'rb');
        abort_unless($stream, 422);

        try {
            $result = $this->voice->createDub($stream, $file->extension(), [
                'target_lang' => $validated['language'],
                'source_language' => $validated['source_language'] ?? 'auto',
                'num_speakers' => (string) ($validated['speakers'] ?? 0),
                'disable_voice_cloning' => $request->boolean('standard_voices') ? 'true' : 'false',
                'drop_background_audio' => $request->boolean('drop_background_audio') ? 'true' : 'false',
                'async' => 'true',
            ]);
            $projectId = $this->taskId($result->json('id'));
            if (!$result->successful() || !$projectId) {
                $reason = $result->json('error');
                $message = is_string($reason) && str_contains(strtolower($reason), 'no clear spoken dialogue')
                    ? 'No clear speech was detected. Try a longer recording with a clearly audible speaker.'
                    : 'The provider could not start your dub. Check History before resubmitting.';
                return back()->withErrors(['media' => $message]);
            }

            $project = [
                'owner' => $request->user()->getAuthIdentifier(),
                'id' => $projectId,
                'language' => $validated['language'],
                'label' => mb_substr($file->getClientOriginalName(), 0, 120),
            ];
            $request->session()->put('openradio_dubbing_history', array_slice([$project, ...$this->history($request)], 0, 10));

            return redirect()->route('user.tts.dubbing', ['job' => $projectId]);
        } catch (ConnectionException) {
            return back()->withErrors(['media' => 'The provider did not respond. Check its status before resubmitting.']);
        } finally {
            if (is_resource($stream)) {
                fclose($stream);
            }
        }
    }

    public function status(Request $request)
    {
        $this->authorizeVoiceAccess($request);
        abort_unless($this->enabled(), 503);
        $project = $this->project($request);
        abort_unless($project, 404);

        try {
            $response = $this->voice->task($project['id']);
            if (!$response->successful()) {
                return response()->json(['status' => 'unavailable'], 502);
            }

            $status = $response->json('status');
            if ($status === 'done') {
                $media = [];
                foreach (['audio', 'video'] as $format) {
                    if (filled($response->json($format . '_url'))) {
                        $media[$format] = route('user.tts.dubbing.media', ['format' => $format, 'job' => $project['id']]);
                        $media[$format . '_download'] = route('user.tts.dubbing.media', ['format' => $format, 'job' => $project['id'], 'download' => 1]);
                    }
                }

                return response()->json(['status' => $media ? 'completed' : 'failed', ...$media])
                    ->header('Cache-Control', 'private, no-store');
            }

            return response()->json(['status' => in_array($status, ['failed', 'error', 'cancelled'], true) ? 'failed' : 'processing']);
        } catch (ConnectionException) {
            return response()->json(['status' => 'unavailable'], 502);
        }
    }

    public function media(Request $request, string $format)
    {
        $this->authorizeVoiceAccess($request);
        abort_unless($this->enabled(), 503);
        abort_unless($request->filled('job'), 404);
        $project = $this->project($request);
        abort_unless($project, 404);
        $range = $request->header('Range');
        abort_if($range && !preg_match('/^bytes=(?:[0-9]{1,15}-[0-9]{0,15}|-[0-9]{1,15})$/D', $range), 416);

        try {
            $upstream = $this->voice->dubbedMedia($project['id'], $format, $range);
        } catch (ConnectionException) {
            abort(502);
        }

        abort_if($upstream->status() === 416, 416);
        $mime = strtolower(trim(explode(';', $upstream->header('Content-Type') ?? '')[0]));
        $extensions = ['audio/mpeg' => 'mp3', 'audio/mp3' => 'mp3', 'audio/wav' => 'wav', 'audio/x-wav' => 'wav',
            'audio/mp4' => 'm4a', 'audio/aac' => 'aac', 'audio/webm' => 'webm',
            'video/mp4' => 'mp4', 'video/webm' => 'webm'];
        abort_unless(in_array($upstream->status(), [200, 206], true) && isset($extensions[$mime]), 502);
        $headers = [
            'Content-Type' => $mime,
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ];
        foreach (['Content-Length', 'Content-Range', 'Accept-Ranges'] as $header) {
            if ($value = $upstream->header($header)) {
                $headers[$header] = $value;
            }
        }
        if ($request->boolean('download')) {
            $headers['Content-Disposition'] = 'attachment; filename="dubbed-' . $format . '.' . $extensions[$mime] . '"';
        }

        return response()->stream(function () use ($upstream) {
            $body = $upstream->toPsrResponse()->getBody();
            try {
                while (!$body->eof()) {
                    $chunk = $body->read(65536);
                    if ($chunk === '') {
                        break;
                    }
                    echo $chunk;
                }
            } finally {
                $body->close();
            }
        }, $upstream->status(), $headers);
    }

    private function project(Request $request): ?array
    {
        $job = $request->query('job');
        $history = $this->history($request);
        if ($job === null) {
            return $history[0] ?? null;
        }

        foreach ($history as $project) {
            if ($job === $project['id']) {
                return $project;
            }
        }

        return null;
    }

    private function history(Request $request): array
    {
        $owner = $request->user()->getAuthIdentifier();
        $history = $request->session()->get('openradio_dubbing_history', []);

        return array_values(array_filter($history, fn ($project) => ($project['owner'] ?? null) === $owner));
    }

    private function authorizeVoiceAccess(Request $request): void
    {
        abort_unless($request->user()?->tts_access, 403);
    }

    private function enabled(): bool
    {
        return config('dubbing.enabled') && $this->voice->configured();
    }

    private function taskId(mixed $value): ?string
    {
        $id = is_int($value) ? (string) $value : $value;
        return is_string($id) && preg_match('/^[0-9]{1,20}$/D', $id) ? $id : null;
    }
}
