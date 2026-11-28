@extends($activeTemplate . 'layouts.master')

@push('style')
<style>
    .dcx-dubbing {
        display:grid;grid-template-columns:minmax(0, 3fr) minmax(0, 2fr);gap:1rem;
        color:var(--portal-text, #21191b);
        align-items:start;
    }
    .dcx-dubbing .card {padding:clamp(1rem, 3vw, 1.65rem);min-width:0}
    .dcx-dubbing label {display:block;font-weight:600;margin-bottom:.35rem}
    .dcx-dubbing input[type=file], .dcx-dubbing select {
        width:100%;padding:.65rem;border:1px solid var(--portal-line, #ddd);
        border-radius:10px;background:var(--portal-bg, #f8f6f6);color:inherit;
    }
    .dcx-dubbing .media-input {padding:1rem;border:1px dashed var(--portal-line, #ddd);border-radius:12px}
    .dcx-dubbing small {color:var(--portal-muted, #65575b)}
    .dcx-dubbing .language-grid {display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:.75rem}
    .dcx-dubbing .history-list {list-style:none;padding:0;margin:0}
    .dcx-dubbing .history-list a {display:block;padding:.7rem;border-bottom:1px solid var(--portal-line,#ddd);overflow-wrap:anywhere}
    .dcx-dubbing .history-list a[aria-current] {font-weight:700;color:var(--portal-red,#b81026)}
    .dcx-dubbing fieldset {border:0;padding:0;margin:0;min-width:0}
    .dcx-dubbing .result-panel {min-height:15rem}
    .dcx-dubbing .result-placeholder {
        border:1px dashed var(--portal-line, #ddd);border-radius:12px;
        padding:1.25rem;background:var(--portal-bg, #f8f6f6);
        color:var(--portal-muted, #65575b);
    }
    .dcx-dubbing audio, .dcx-dubbing video {max-width:100%;width:100%}
    @media(max-width: 760px){.dcx-dubbing{grid-template-columns:minmax(0,1fr)}}
</style>
@endpush

@section('content')
    <section class="dcx-voice-intro">
        <p>Voice workspace</p>
        <h2>AI Dubbing</h2>
        <div>Translate spoken audio from an audio or video file into another language.</div>
    </section>
    <div class="dcx-dubbing">
        <section class="card" aria-labelledby="dubbing-source">
            <h3 id="dubbing-source" class="h5 mb-3">Source media</h3>
            @unless ($enabled)
                <p class="result-placeholder" role="status">Dubbing will be available once the provider is connected.</p>
            @endunless
            @if ($errors->any())
                    <ul role="alert">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                @endif
                <form method="POST" action="{{ route('user.tts.dubbing.store') }}" enctype="multipart/form-data">
                    @csrf
                    <fieldset @disabled(!$enabled)>
                        <div class="media-input mb-3">
                            <label for="dubbing-media">Upload audio or video</label>
                            <input id="dubbing-media" name="media" type="file" accept=".mp3,.wav,.m4a,.mp4,.webm" required>
                            <small>MP3, WAV, M4A, MP4 or WebM. Up to 20 MB.</small>
                        </div>

                        <div class="language-grid mb-3">
                            <div>
                                <label for="dubbing-source-language">Source language</label>
                                <select id="dubbing-source-language" name="source_language">
                                    <option value="">Detect automatically</option>
                                    @foreach ($languages as $code => $name)
                                        <option value="{{ $code }}" @selected(old('source_language') === $code)>{{ $name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label for="dubbing-language">Target language</label>
                                <select id="dubbing-language" name="language" required>
                                    <option value="">Choose a language</option>
                                    @foreach ($languages as $code => $name)
                                        <option value="{{ $code }}" @selected(old('language') === $code)>{{ $name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <label for="dubbing-speakers">Speakers</label>
                        <select id="dubbing-speakers" name="speakers" class="mb-3">
                            <option value="0">Detect automatically</option>
                            @foreach (range(1, 10) as $count)
                                <option value="{{ $count }}" @selected((string) old('speakers') === (string) $count)>{{ $count }}</option>
                            @endforeach
                        </select>
                        <label class="mb-3">
                            <input type="checkbox" name="standard_voices" value="1" @checked(old('standard_voices'))>
                            Use standard voices instead of matching the original speakers.
                        </label>
                        <label class="mb-3">
                            <input type="checkbox" name="drop_background_audio" value="1" @checked(old('drop_background_audio'))>
                            Remove background audio.
                        </label>
                        <label class="mb-3">
                            <input type="checkbox" name="permission" value="1" required>
                            I have permission to use this media and agree to send it for external dubbing processing.
                        </label>
                        <button class="btn btn--base" type="submit">Start dubbing</button>
                    </fieldset>
                </form>
        </section>
        <section class="card result-panel" aria-labelledby="dubbing-result">
            <h3 id="dubbing-result" class="h5 mb-3">Dubbed media</h3>
            @if ($enabled && $project)
                <p id="dubbing-status" role="status">Checking {{ $languages[$project['language']] }} dub…</p>
                <audio id="dubbing-preview" controls preload="none" hidden></audio>
                <video id="dubbing-video" controls preload="none" hidden></video>
                <a id="dubbing-download" class="btn btn--base mt-3" hidden>Download audio</a>
                <a id="dubbing-video-download" class="btn btn--base mt-3" hidden>Download video</a>
            @else
                <p class="result-placeholder">Your latest dub will appear here after you upload a file.</p>
            @endif
            <h3 class="h5 mt-4">History</h3>
            @if ($history)
                <ul class="history-list">
                    @foreach ($history as $item)
                        <li><a href="{{ route('user.tts.dubbing', ['job' => $item['id']]) }}" @if (($project['id'] ?? null) === $item['id']) aria-current="true" @endif>{{ $item['label'] ?? 'Dub project' }} · {{ $languages[$item['language']] }}</a></li>
                    @endforeach
                </ul>
            @else
                <p class="result-placeholder">No dubbing jobs yet.</p>
            @endif
        </section>
    </div>
@endsection

@if ($enabled && $project)
    @push('script')
        <script>
            (() => {
                const status = document.getElementById('dubbing-status');
                const preview = document.getElementById('dubbing-preview');
                const download = document.getElementById('dubbing-download');
                const video = document.getElementById('dubbing-video');
                const videoDownload = document.getElementById('dubbing-video-download');
                let checks = 0;
                async function poll() {
                    try {
                        const response = await fetch(@json(route('user.tts.dubbing.status', ['job' => $project['id']])), { headers: { Accept: 'application/json' } });
                        if (!response.ok) throw new Error('Status unavailable');
                        const job = await response.json();
                        if (job.status === 'completed') {
                            status.textContent = 'Your dub is ready.';
                            if (job.audio) {
                                preview.src = job.audio;
                                download.href = job.audio_download;
                                preview.hidden = download.hidden = false;
                            }
                            if (job.video) {
                                video.src = job.video;
                                videoDownload.href = job.video_download;
                                video.hidden = videoDownload.hidden = false;
                            }
                            return;
                        }
                        if (job.status === 'failed') {
                            status.textContent = 'The provider could not create this dub.';
                            return;
                        }
                        status.textContent = 'Your dub is processing…';
                        if (++checks < 120) {
                            setTimeout(poll, 5000);
                        } else {
                            status.textContent = 'Still processing. Refresh this page to check again.';
                        }
                    } catch (error) {
                        status.textContent = 'Status is temporarily unavailable. Refresh this page to check again.';
                    }
                }
                poll();
            })();
        </script>
    @endpush
@endif
