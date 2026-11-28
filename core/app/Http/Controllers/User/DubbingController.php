<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Client\ConnectionException;
use App\Services\OpenRadioTtsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

final class DubbingController extends Controller
{
    private const MAX_FILE_BYTES = 104857600;
    private const CHUNK_BYTES = 2097152;

    /** OpenRadio's documented ISO language codes (50+ language catalog). */
    private const LANGUAGES = [
        'ar' => 'Arabic', 'bn' => 'Bengali', 'bg' => 'Bulgarian', 'ca' => 'Catalan',
        'zh' => 'Chinese', 'hr' => 'Croatian', 'cs' => 'Czech', 'da' => 'Danish',
        'nl' => 'Dutch', 'en' => 'English', 'et' => 'Estonian', 'fi' => 'Finnish',
        'fr' => 'French', 'de' => 'German', 'el' => 'Greek', 'gu' => 'Gujarati',
        'he' => 'Hebrew', 'hi' => 'Hindi', 'hu' => 'Hungarian', 'id' => 'Indonesian',
        'it' => 'Italian', 'ja' => 'Japanese', 'kn' => 'Kannada', 'ko' => 'Korean',
        'lv' => 'Latvian', 'lt' => 'Lithuanian', 'ms' => 'Malay', 'ml' => 'Malayalam',
        'mr' => 'Marathi', 'no' => 'Norwegian', 'pl' => 'Polish', 'pt' => 'Portuguese',
        'pa' => 'Punjabi', 'ro' => 'Romanian', 'ru' => 'Russian', 'sr' => 'Serbian',
        'sk' => 'Slovak', 'sl' => 'Slovenian', 'es' => 'Spanish', 'sw' => 'Swahili',
        'sv' => 'Swedish', 'ta' => 'Tamil', 'te' => 'Telugu', 'th' => 'Thai',
        'tr' => 'Turkish', 'uk' => 'Ukrainian', 'ur' => 'Urdu', 'vi' => 'Vietnamese',
        'cy' => 'Welsh',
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
            'media' => ['required', 'file', 'mimes:mp3,wav,m4a,mp4,mov,mkv,webm', 'max:102400'],
            'target_language' => ['required', Rule::in(array_keys(self::LANGUAGES))],
            'source_language' => ['nullable', Rule::in(['auto', ...array_keys(self::LANGUAGES)])],
            'num_speakers' => ['nullable', 'integer', 'between:0,10'],
            'disable_voice_cloning' => ['nullable', 'boolean'],
            'drop_background_audio' => ['nullable', 'boolean'],
            'async' => ['nullable', 'boolean'],
            'permission' => ['accepted'],
        ]);
        $file = $validated['media'];
        return $this->submitFile($request, $file->getPathname(), $file->extension(), $file->getClientOriginalName(), $validated);
    }

    public function chunk(Request $request)
    {
        $this->authorizeVoiceAccess($request);
        abort_unless($this->enabled(), 503);

        $validated = $request->validate([
            'chunk' => ['required', 'file', 'max:5120'],
            'upload_id' => ['required', 'regex:/^[a-f0-9]{32}$/i'],
            'chunk_index' => ['required', 'integer', 'min:0'],
            'total_chunks' => ['required', 'integer', 'min:1', 'max:100'],
            'total_size' => ['required', 'integer', 'min:1', 'max:' . self::MAX_FILE_BYTES],
            'original_name' => ['required', 'string', 'max:200'],
            'target_language' => ['required', Rule::in(array_keys(self::LANGUAGES))],
            'source_language' => ['nullable', Rule::in(['auto', ...array_keys(self::LANGUAGES)])],
            'num_speakers' => ['nullable', 'integer', 'between:0,10'],
            'disable_voice_cloning' => ['nullable', 'boolean'],
            'drop_background_audio' => ['nullable', 'boolean'],
            'async' => ['nullable', 'boolean'],
            'permission' => ['accepted'],
        ]);

        if ($validated['chunk_index'] >= $validated['total_chunks']) {
            return response()->json(['success' => false, 'message' => 'Invalid upload part number.'], 422);
        }

        $extension = strtolower(pathinfo($validated['original_name'], PATHINFO_EXTENSION));
        if (!in_array($extension, ['mp3', 'wav', 'm4a', 'mp4', 'mov', 'mkv', 'webm'], true)) {
            return response()->json(['success' => false, 'message' => 'Unsupported media format.'], 422);
        }

        $owner = (string) $request->user()->getAuthIdentifier();
        $directory = $this->uploadDirectory($request, $validated['upload_id']);
        $disk = Storage::disk('local');
        $disk->makeDirectory($directory);
        $partName = sprintf('%06d.part', $validated['chunk_index']);
        $validated['chunk']->move($disk->path($directory), $partName);

        if ($validated['chunk_index'] < $validated['total_chunks'] - 1) {
            return response()->json([
                'success' => true,
                'complete' => false,
                'chunk_index' => $validated['chunk_index'],
            ])->header('Cache-Control', 'no-store');
        }

        $assembled = $disk->path("{$directory}/source.{$extension}");
        $output = fopen($assembled, 'wb');
        if (!$output) {
            return response()->json(['success' => false, 'message' => 'The server could not prepare the upload.'], 500);
        }

        try {
            $actualSize = 0;
            for ($index = 0; $index < $validated['total_chunks']; $index++) {
                $part = $disk->path($directory . '/' . sprintf('%06d.part', $index));
                if (!is_file($part)) {
                    return response()->json(['success' => false, 'message' => 'An upload part is missing. Please retry this upload.'], 409);
                }
                $actualSize += filesize($part);
                $input = fopen($part, 'rb');
                stream_copy_to_stream($input, $output);
                fclose($input);
            }
            if ($actualSize !== (int) $validated['total_size']) {
                return response()->json(['success' => false, 'message' => 'The uploaded file size could not be verified. Please retry.'], 422);
            }
        } finally {
            fclose($output);
        }

        $metadata = [
            'owner' => (int) $owner,
            'upload_id' => $validated['upload_id'],
            'extension' => $extension,
            'original_name' => $validated['original_name'],
            'target_language' => $validated['target_language'],
            'source_language' => $validated['source_language'] ?? 'auto',
            'num_speakers' => (int) ($validated['num_speakers'] ?? 0),
            'disable_voice_cloning' => $request->boolean('disable_voice_cloning'),
            'drop_background_audio' => $request->boolean('drop_background_audio'),
            'async' => $request->boolean('async', true),
            'total_size' => (int) $validated['total_size'],
            'created_at' => now()->toIso8601String(),
        ];
        $disk->put($directory . '/metadata.json', json_encode($metadata, JSON_THROW_ON_ERROR));

        return response()->json([
            'success' => true,
            'complete' => true,
            'uploaded' => true,
            'upload_id' => $validated['upload_id'],
            'status' => 'uploaded',
        ])->header('Cache-Control', 'no-store');
    }

    public function start(Request $request)
    {
        $this->authorizeVoiceAccess($request);
        abort_unless($this->enabled(), 503);
        $validated = $request->validate([
            'upload_id' => ['required', 'regex:/^[a-f0-9]{32}$/i'],
        ]);

        $directory = $this->uploadDirectory($request, $validated['upload_id']);
        $disk = Storage::disk('local');
        $metadataPath = $directory . '/metadata.json';
        abort_unless($disk->exists($metadataPath), 404);
        $metadata = json_decode($disk->get($metadataPath), true, 512, JSON_THROW_ON_ERROR);
        abort_unless((int) ($metadata['owner'] ?? 0) === (int) $request->user()->getAuthIdentifier(), 403);

        if (in_array($metadata['state'] ?? null, ['starting', 'processing'], true)) {
            return $this->storedUploadResponse($validated['upload_id'], $metadata['state']);
        }

        $historyProject = collect($this->history($request))->first(fn ($item) => ($item['upload_id'] ?? null) === $validated['upload_id']);
        if ($historyProject) {
            return $this->projectResponse($historyProject);
        }

        $metadata['state'] = 'starting';
        $metadata['error'] = null;
        $disk->put($metadataPath, json_encode($metadata, JSON_THROW_ON_ERROR));

        $path = $disk->path($directory . '/source.' . $metadata['extension']);
        abort_unless(is_file($path), 404);

        $uploadId = $validated['upload_id'];
        register_shutdown_function(function () use ($request, $uploadId): void {
            if (function_exists('fastcgi_finish_request')) {
                fastcgi_finish_request();
            }
            $this->processStoredUpload($request, $uploadId);
        });

        return $this->storedUploadResponse($uploadId, 'starting');
    }

    private function processStoredUpload(Request $request, string $uploadId): void
    {
        $disk = Storage::disk('local');
        $directory = $this->uploadDirectory($request, $uploadId);
        $metadataPath = $directory . '/metadata.json';

        try {
            if (!$disk->exists($metadataPath)) {
                return;
            }
            $metadata = json_decode($disk->get($metadataPath), true, 512, JSON_THROW_ON_ERROR);
            if (!empty($metadata['job_id'])) {
                return;
            }
            $metadata['state'] = 'processing';
            $disk->put($metadataPath, json_encode($metadata, JSON_THROW_ON_ERROR));

            $path = $disk->path($directory . '/source.' . $metadata['extension']);
            $response = $this->submitFile($request, $path, $metadata['extension'], $metadata['original_name'], $metadata, $uploadId);
            $data = method_exists($response, 'getData') ? $response->getData(true) : [];
            $metadata = json_decode($disk->get($metadataPath), true) ?: $metadata;
            if (!empty($data['success']) && !empty($data['job']['id'])) {
                $metadata['state'] = 'processing';
                $metadata['job_id'] = $data['job']['id'];
                $metadata['error'] = null;
            } else {
                $metadata['state'] = 'failed';
                $metadata['error'] = $data['message'] ?? 'The dubbing service could not accept this file.';
            }
            $disk->put($metadataPath, json_encode($metadata, JSON_THROW_ON_ERROR));
        } catch (\Throwable $exception) {
            Log::error('Stored OpenRadio dubbing upload failed.', [
                'exception' => $exception,
                'upload_id' => $uploadId,
                'user_id' => $request->user()?->getAuthIdentifier(),
            ]);
            if ($disk->exists($metadataPath)) {
                $metadata = json_decode($disk->get($metadataPath), true) ?: [];
                $metadata['state'] = 'failed';
                $metadata['error'] = 'The dubbing service could not accept this file. Please retry.';
                $disk->put($metadataPath, json_encode($metadata));
            }
        }
    }

    private function storedUploadResponse(string $uploadId, string $state)
    {
        return response()->json([
            'success' => true,
            'upload_id' => $uploadId,
            'status' => $state,
            'status_url' => route('user.tts.dubbing.status', ['upload_id' => $uploadId]),
        ], 202)->header('Cache-Control', 'no-store');
    }

    private function submitFile(Request $request, string $path, string $extension, string $label, array $validated, ?string $uploadId = null)
    {
        $stream = fopen($path, 'rb');
        abort_unless($stream, 422);

        try {
            $result = $this->voice->createDub($stream, $extension, [
                // The current OpenRadio endpoint reports `target_lang` as the
                // required multipart field; keep the documented alias too so
                // either provider deployment accepts the request.
                'target_lang' => $validated['target_language'],
                'target_language' => $validated['target_language'],
                'source_lang' => $validated['source_language'] ?? 'auto',
                'source_language' => $validated['source_language'] ?? 'auto',
                // OpenRadio receives multipart fields as strings. These values
                // intentionally use the documented form-data representation so
                // async jobs are queued instead of being rendered inline.
                'num_speakers' => (string) ((int) ($validated['num_speakers'] ?? 0)),
                'disable_voice_cloning' => $request->boolean('disable_voice_cloning') ? 'true' : 'false',
                'drop_background_audio' => $request->boolean('drop_background_audio') ? 'true' : 'false',
                'async' => $request->boolean('async', true) ? 'true' : 'false',
            ]);
            $projectId = $this->taskId($result->json('id') ?? $result->json('task_id') ?? $result->json('data.id'));
            if (!$result->successful() || !$projectId) {
                $reason = $result->json('error') ?? $result->json('message');
                if (is_array($reason)) {
                    $reason = implode(' ', array_map('strval', $reason));
                }
                $message = is_string($reason) && str_contains(strtolower($reason), 'no clear spoken dialogue')
                    ? 'The provider could not detect speech in this short clip. Select the exact source language (for example Urdu) and retry; a longer clip may also be required.'
                    : (is_string($reason) && $reason !== '' ? $reason : 'The provider could not start your dub. Please try again.');
                if ($request->expectsJson()) {
                    return response()->json(['success' => false, 'message' => $message], 502);
                }
                return back()->withErrors(['media' => $message]);
            }

            $project = [
                'owner' => $request->user()->getAuthIdentifier(),
                'id' => $projectId,
                'target_language' => $validated['target_language'],
                'source_language' => $validated['source_language'] ?? 'auto',
                'label' => mb_substr($label, 0, 120),
                'status' => strtolower((string) ($result->json('status') ?: 'queued')),
                'created_at' => now()->toIso8601String(),
            ];
            if ($uploadId) {
                $project['upload_id'] = $uploadId;
                $metadataPath = $this->uploadDirectory($request, $uploadId) . '/metadata.json';
                $disk = Storage::disk('local');
                if ($disk->exists($metadataPath)) {
                    $metadata = json_decode($disk->get($metadataPath), true) ?: [];
                    $metadata['job_id'] = $projectId;
                    $disk->put($metadataPath, json_encode($metadata, JSON_THROW_ON_ERROR));
                }
            }
            $request->session()->put('openradio_dubbing_history', array_slice([$project, ...$this->history($request)], 0, 10));

            if ($request->expectsJson()) {
                return $this->projectResponse($project);
            }

            return redirect()->route('user.tts.dubbing', ['job' => $projectId]);
        } catch (ConnectionException) {
            $message = 'The provider did not respond. Check its status before resubmitting.';
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => $message], 502);
            }
            return back()->withErrors(['media' => $message]);
        } catch (\Throwable $exception) {
            Log::error('OpenRadio dubbing request failed unexpectedly.', [
                'exception' => $exception,
                'user_id' => $request->user()?->getAuthIdentifier(),
            ]);
            $message = 'The dubbing service could not accept this file. Please try again.';
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => $message], 502);
            }
            return back()->withErrors(['media' => $message]);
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
        $storedUpload = null;
        if ($request->filled('upload_id')) {
            abort_unless(preg_match('/^[a-f0-9]{32}$/i', (string) $request->query('upload_id')), 404);
            $storedUpload = $this->storedUpload($request, (string) $request->query('upload_id'));
            abort_unless($storedUpload, 404);
            if (($storedUpload['state'] ?? null) === 'failed') {
                return response()->json([
                    'status' => 'failed',
                    'error' => $storedUpload['error'] ?? 'The dubbing service could not accept this file.',
                ]);
            }
            if (empty($storedUpload['job_id'])) {
                return response()->json([
                    'status' => 'processing',
                    'retryable' => true,
                    'message' => 'The server is sending your upload to the dubbing service.',
                ], 202)->header('Cache-Control', 'private, no-store');
            }
        }
        $project = $storedUpload
            ? collect($this->history($request))->first(fn ($item) => ($item['upload_id'] ?? null) === $request->query('upload_id'))
            : $this->project($request);
        if (!$project && $storedUpload && !empty($storedUpload['job_id'])) {
            $project = [
                'owner' => $storedUpload['owner'],
                'id' => (string) $storedUpload['job_id'],
                'upload_id' => (string) $request->query('upload_id'),
                'target_language' => $storedUpload['target_language'] ?? 'en',
                'source_language' => $storedUpload['source_language'] ?? 'auto',
                'label' => $storedUpload['original_name'] ?? 'Dub project',
                'status' => 'processing',
            ];
        }
        if (!$project && $storedUpload) {
            return response()->json([
                'status' => 'processing',
                'retryable' => true,
                'message' => 'The dubbing task is being prepared.',
            ], 202)->header('Cache-Control', 'private, no-store');
        }
        abort_unless($project, 404);

        try {
            $response = $this->voice->task($project['id']);
            if (!$response->successful()) {
                return response()->json([
                    'status' => 'processing',
                    'retryable' => true,
                    'message' => 'The dubbing task is still being prepared.',
                ], 202)->header('Cache-Control', 'private, no-store');
            }

            $status = strtolower((string) $response->json('status'));
            if (in_array($status, ['done', 'completed', 'complete'], true)) {
                $media = [];
                foreach (['audio', 'video'] as $format) {
                    if (filled($response->json($format . '_url'))) {
                        $media[$format] = route('user.tts.dubbing.media', ['format' => $format, 'job' => $project['id']]);
                        $media[$format . '_download'] = route('user.tts.dubbing.media', ['format' => $format, 'job' => $project['id'], 'download' => 1]);
                    }
                }

                $payload = [
                    'status' => $media ? 'completed' : 'failed',
                    'error' => $media ? null : ($response->json('error') ?: 'The provider did not return dubbed media.'),
                    'duration_seconds' => $response->json('duration_seconds'),
                    'credits_charged' => $response->json('credits_charged'),
                    ...$media,
                ];
                if ($media && !empty($project['upload_id'])) {
                    Storage::disk('local')->deleteDirectory($this->uploadDirectory($request, $project['upload_id']));
                }
                return response()->json($payload)->header('Cache-Control', 'private, no-store');
            }

            return response()->json([
                'status' => in_array($status, ['failed', 'error', 'cancelled', 'canceled', 'expired'], true) ? 'failed' : 'processing',
                'error' => $response->json('error') ?: null,
            ]);
        } catch (ConnectionException) {
            return response()->json([
                'status' => 'processing',
                'retryable' => true,
                'message' => 'The provider is still processing this dub.',
            ], 202)->header('Cache-Control', 'private, no-store');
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

    private function projectResponse(array $project)
    {
        return response()->json([
            'success' => true,
            'job' => $project,
            'status' => $project['status'] ?? 'queued',
            'status_url' => route('user.tts.dubbing.status', ['job' => $project['id']]),
        ], 202)->header('Cache-Control', 'no-store');
    }

    private function uploadDirectory(Request $request, string $uploadId): string
    {
        return 'dubbing-uploads/' . (int) $request->user()->getAuthIdentifier() . '/' . strtolower($uploadId);
    }

    private function storedUpload(Request $request, string $uploadId): ?array
    {
        $disk = Storage::disk('local');
        $path = $this->uploadDirectory($request, $uploadId) . '/metadata.json';
        if (!$disk->exists($path)) {
            return null;
        }
        $metadata = json_decode($disk->get($path), true);
        return is_array($metadata) && (int) ($metadata['owner'] ?? 0) === (int) $request->user()->getAuthIdentifier()
            ? $metadata
            : null;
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
        if (is_array($value)) {
            $value = $value['id'] ?? $value['task_id'] ?? null;
        }
        $id = is_int($value) ? (string) $value : $value;
        return is_string($id) && preg_match('/^[0-9]{1,20}$/D', $id) ? $id : null;
    }
}
