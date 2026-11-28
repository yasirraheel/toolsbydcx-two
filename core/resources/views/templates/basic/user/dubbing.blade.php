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
                            <input id="dubbing-media" name="media" type="file" accept="audio/*,video/*,.mp3,.wav,.m4a,.mp4,.mov,.mkv,.webm" required>
                            <small>MP3, WAV, M4A, MP4, MOV, MKV or WebM. Up to 100 MB and 30 minutes.</small>
                        </div>

                        <div class="language-grid mb-3">
                            <div>
                                <label for="dubbing-source-language">Source language</label>
                                <select id="dubbing-source-language" name="source_language">
                                    <option value="auto" @selected(old('source_language', 'auto') === 'auto')>Detect automatically</option>
                                    @foreach ($languages as $code => $name)
                                        <option value="{{ $code }}" @selected(old('source_language') === $code)>{{ $name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label for="dubbing-language">Target language</label>
                                <select id="dubbing-language" name="target_language" required>
                                    <option value="">Choose a language</option>
                                    @foreach ($languages as $code => $name)
                                        <option value="{{ $code }}" @selected(old('target_language') === $code)>{{ $name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <label for="dubbing-speakers">Number of speakers</label>
                        <select id="dubbing-speakers" name="num_speakers" class="mb-3">
                            <option value="0">Detect automatically</option>
                            @foreach (range(1, 10) as $count)
                                <option value="{{ $count }}" @selected((string) old('num_speakers') === (string) $count)>{{ $count }}</option>
                            @endforeach
                        </select>
                        <label class="mb-3">
                            <input type="checkbox" name="disable_voice_cloning" value="1" @checked(old('disable_voice_cloning'))>
                            Disable voice cloning and use standard voices.
                        </label>
                        <label class="mb-3">
                            <input type="checkbox" name="drop_background_audio" value="1" @checked(old('drop_background_audio'))>
                            Remove background audio.
                        </label>
                        <label class="mb-3">
                            <input type="checkbox" name="permission" value="1" required>
                            I have permission to use this media and agree to send it for external dubbing processing.
                        </label>
                        <input type="hidden" name="async" value="1">
                        <button class="btn btn--base" type="submit">Start dubbing</button>
                        <button id="dubbing-retry" class="btn btn--base mt-2" type="button" hidden>Retry without re-uploading</button>
                    </fieldset>
                </form>
        </section>
        <section class="card result-panel" aria-labelledby="dubbing-result">
            <h3 id="dubbing-result" class="h5 mb-3">Dubbed media</h3>
            <p id="dubbing-status" class="result-placeholder" role="status">Your latest dub will appear here after you upload a file.</p>
            <audio id="dubbing-preview" controls preload="none" hidden></audio>
            <video id="dubbing-video" controls preload="none" hidden></video>
            <a id="dubbing-download" class="btn btn--base mt-3" hidden>Download audio</a>
            <a id="dubbing-video-download" class="btn btn--base mt-3" hidden>Download video</a>
            <h3 class="h5 mt-4">History</h3>
            @if ($history)
                <ul id="dubbing-history" class="history-list">
                    @foreach ($history as $item)
                        <li><a href="{{ route('user.tts.dubbing', ['job' => $item['id']]) }}" @if (($project['id'] ?? null) === $item['id']) aria-current="true" @endif>{{ $item['label'] ?? 'Dub project' }} · {{ $languages[$item['target_language'] ?? $item['language'] ?? 'en'] ?? 'English' }}</a></li>
                    @endforeach
                </ul>
            @else
                <ul id="dubbing-history" class="history-list"></ul>
                <p id="dubbing-history-empty" class="result-placeholder">No dubbing jobs yet.</p>
            @endif
        </section>
    </div>
@endsection

@if ($enabled)
    @push('script')
        <script>
            (() => {
                const form = document.querySelector('form[action="{{ route('user.tts.dubbing.store') }}"]');
                const status = document.getElementById('dubbing-status');
                const preview = document.getElementById('dubbing-preview');
                const download = document.getElementById('dubbing-download');
                const video = document.getElementById('dubbing-video');
                const videoDownload = document.getElementById('dubbing-video-download');
                const historyList = document.getElementById('dubbing-history');
                const emptyHistory = document.getElementById('dubbing-history-empty');
                let checks = 0;
                let activePoll = 0;

                function setStatus(text, error = false) {
                    status.textContent = text;
                    status.classList.toggle('text-danger', error);
                }

                function languageName(code) {
                    const labels = @json($languages);
                    return labels[code] || code || 'Unknown';
                }

                function addHistoryItem(job) {
                    if (!historyList || !job?.id) return;
                    const item = document.createElement('li');
                    const link = document.createElement('a');
                    link.href = @json(route('user.tts.dubbing')) + '?job=' + encodeURIComponent(job.id);
                    link.textContent = `${job.label || 'Dub project'} · ${languageName(job.target_language)}`;
                    link.setAttribute('aria-current', 'true');
                    historyList.querySelectorAll('[aria-current="true"]').forEach((node) => node.removeAttribute('aria-current'));
                    item.appendChild(link);
                    historyList.prepend(item);
                    if (emptyHistory) emptyHistory.hidden = true;
                }

                function resetMedia() {
                    preview.hidden = true;
                    video.hidden = true;
                    download.hidden = true;
                    videoDownload.hidden = true;
                    preview.removeAttribute('src');
                    video.removeAttribute('src');
                    download.removeAttribute('href');
                    videoDownload.removeAttribute('href');
                }

                function showCompleted(job) {
                    setStatus('Your dub is ready.');
                    if (job.audio) {
                        preview.src = job.audio;
                        download.href = job.audio_download || job.audio;
                        preview.hidden = false;
                        download.hidden = false;
                    }
                    if (job.video) {
                        video.src = job.video;
                        videoDownload.href = job.video_download || job.video;
                        video.hidden = false;
                        videoDownload.hidden = false;
                    }
                }

                async function poll(statusUrl) {
                    const pollId = ++activePoll;
                    checks = 0;
                    resetMedia();
                    try {
                        while (pollId === activePoll && checks++ < 180) {
                            const response = await fetch(statusUrl, { credentials: 'same-origin', headers: { Accept: 'application/json' }, cache: 'no-store' });
                            if (!response.ok) throw new Error('Status unavailable');
                            const job = await response.json();
                            if (job.status === 'completed') {
                                showCompleted(job);
                                return;
                            }
                            if (job.status === 'failed') {
                                if (pendingUploadId && retryButton) retryButton.hidden = false;
                                setStatus(job.error || 'The provider could not create this dub.', true);
                                return;
                            }
                            setStatus('Your dub is processing…');
                            await new Promise((resolve) => setTimeout(resolve, 5000));
                        }
                        if (pollId === activePoll) setStatus('Still processing. You can return later to check the result.');
                    } catch (error) {
                        if (pollId === activePoll) setStatus('Status is temporarily unavailable. Try again in a moment.', true);
                    }
                }

                const chunkUploadUrl = @json(route('user.tts.dubbing.chunk'));
                const startUploadUrl = @json(route('user.tts.dubbing.start'));
                const uploadChunkSize = 2 * 1024 * 1024;
                const retryButton = document.getElementById('dubbing-retry');
                const pendingStorageKey = 'toolsbydcx-dubbing-pending-upload';
                let pendingUploadId = null;

                function sendChunk(payload, chunkIndex, totalChunks, completedBytes, fileSize) {
                    return new Promise((resolve, reject) => {
                        const xhr = new XMLHttpRequest();
                        xhr.open('POST', chunkUploadUrl, true);
                        xhr.responseType = 'json';
                        xhr.timeout = chunkIndex === totalChunks - 1 ? 240000 : 120000;
                        xhr.withCredentials = true;
                        xhr.setRequestHeader('Accept', 'application/json');
                        xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
                        xhr.upload.addEventListener('progress', (event) => {
                            if (event.lengthComputable) {
                                const percent = Math.min(100, Math.round(((completedBytes + event.loaded) / fileSize) * 100));
                                setStatus(`Uploading media… ${percent}% (part ${chunkIndex + 1}/${totalChunks})`);
                            }
                        });
                        xhr.upload.addEventListener('load', () => {
                            if (chunkIndex === totalChunks - 1) setStatus('Upload complete. Starting dubbing…');
                        });
                        xhr.onload = () => {
                            let payload = xhr.response;
                            if (!payload) {
                                try { payload = JSON.parse(xhr.responseText || '{}'); } catch (error) { payload = {}; }
                            }
                            if (xhr.status >= 200 && xhr.status < 300 && payload.success) {
                                resolve(payload);
                                return;
                            }
                            const validation = payload.errors ? Object.values(payload.errors).flat().join(' ') : '';
                            reject(new Error(validation || payload.message || `The upload part failed (${xhr.status}).`));
                        };
                        xhr.onerror = () => reject(new Error('The upload connection failed.'));
                        xhr.ontimeout = () => reject(new Error('This upload part timed out.'));
                        xhr.send(payload);
                    });
                }

                async function uploadRequest() {
                    const fileInput = form.querySelector('input[name="media"]');
                    const file = fileInput?.files?.[0];
                    if (!file) throw new Error('Please choose an audio or video file first.');

                    const totalChunks = Math.ceil(file.size / uploadChunkSize);
                    const uploadId = (window.crypto?.randomUUID?.() || `${Date.now()}${Math.random()}`)
                        .replace(/[^a-f0-9]/gi, '').padEnd(32, '0').slice(0, 32).toLowerCase();
                    const base = new FormData(form);
                    base.delete('media');
                    let completedBytes = 0;
                    let result = null;

                    for (let chunkIndex = 0; chunkIndex < totalChunks; chunkIndex++) {
                        const start = chunkIndex * uploadChunkSize;
                        const end = Math.min(file.size, start + uploadChunkSize);
                        let partResult = null;
                        let lastError = null;
                        // Do not automatically replay the final part: the server may
                        // have already created a billable provider job before a
                        // response/network failure. Earlier parts are idempotent.
                        const maxAttempts = chunkIndex === totalChunks - 1 ? 1 : 3;
                        for (let attempt = 1; attempt <= maxAttempts; attempt++) {
                            const payload = new FormData();
                            for (const [key, value] of base.entries()) payload.append(key, value);
                            payload.append('chunk', file.slice(start, end), file.name);
                            payload.append('upload_id', uploadId);
                            payload.append('chunk_index', String(chunkIndex));
                            payload.append('total_chunks', String(totalChunks));
                            payload.append('total_size', String(file.size));
                            payload.append('original_name', file.name);
                            try {
                                partResult = await sendChunk(payload, chunkIndex, totalChunks, completedBytes, file.size);
                                break;
                            } catch (error) {
                                lastError = error;
                                if (attempt < maxAttempts) {
                                    setStatus(`Part ${chunkIndex + 1}/${totalChunks} interrupted; retrying… (${attempt}/${maxAttempts - 1})`);
                                    await new Promise((resolve) => setTimeout(resolve, attempt * 1000));
                                }
                            }
                        }
                        if (!partResult) throw lastError || new Error('The upload could not continue.');
                        completedBytes = end;
                        result = partResult;
                    }

                    if (!result?.uploaded || !result.upload_id) {
                        throw new Error('The server did not finish preparing this upload.');
                    }
                    pendingUploadId = result.upload_id;
                    localStorage.setItem(pendingStorageKey, pendingUploadId);
                    setStatus('Upload complete. Sending the file to the dubbing service…');
                    return startUploaded(result.upload_id);
                }

                function startUploaded(uploadId) {
                    return new Promise((resolve, reject) => {
                        const xhr = new XMLHttpRequest();
                        const payload = new FormData();
                        payload.append('_token', form.querySelector('[name="_token"]')?.value || '');
                        payload.append('upload_id', uploadId);
                        xhr.open('POST', startUploadUrl, true);
                        xhr.responseType = 'json';
                        xhr.timeout = 240000;
                        xhr.withCredentials = true;
                        xhr.setRequestHeader('Accept', 'application/json');
                        xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
                        xhr.onload = () => {
                            let response = xhr.response;
                            if (!response) {
                                try { response = JSON.parse(xhr.responseText || '{}'); } catch (error) { response = {}; }
                            }
                            if (xhr.status >= 200 && xhr.status < 300 && response.success) {
                                resolve(response);
                                return;
                            }
                            const error = new Error(response.message || `The dubbing service rejected the upload (${xhr.status}).`);
                            error.uploadId = uploadId;
                            reject(error);
                        };
                        xhr.onerror = () => {
                            const error = new Error('The dubbing service connection failed.');
                            error.uploadId = uploadId;
                            reject(error);
                        };
                        xhr.ontimeout = () => {
                            const error = new Error('The dubbing service took too long to accept the file. You can retry without uploading again.');
                            error.uploadId = uploadId;
                            reject(error);
                        };
                        xhr.send(payload);
                    });
                }

                async function showStartedJob(payload) {
                    if (payload.job) {
                        pendingUploadId = null;
                        localStorage.removeItem(pendingStorageKey);
                        if (retryButton) retryButton.hidden = true;
                        addHistoryItem(payload.job);
                    }
                    if (payload.status_url) {
                        if (payload.job?.id) {
                            window.history.replaceState({}, '', @json(route('user.tts.dubbing')) + '?job=' + encodeURIComponent(payload.job.id));
                        }
                        await poll(payload.status_url);
                    }
                }

                async function submit(event) {
                    event.preventDefault();
                    const submitButton = form.querySelector('button[type="submit"]');
                    const originalText = submitButton.textContent;
                    submitButton.disabled = true;
                    submitButton.textContent = 'Uploading…';
                    setStatus('Uploading media…');
                    resetMedia();
                    try {
                        const payload = await uploadRequest();
                        await showStartedJob(payload);
                    } catch (error) {
                        pendingUploadId = error.uploadId || pendingUploadId;
                        if (retryButton) retryButton.hidden = !pendingUploadId;
                        setStatus(error.message || 'The dubbing request failed.', true);
                    } finally {
                        submitButton.disabled = false;
                        submitButton.textContent = originalText;
                    }
                }

                if (form) form.addEventListener('submit', submit);
                const storedUploadId = localStorage.getItem(pendingStorageKey);
                if (storedUploadId && /^[a-f0-9]{32}$/i.test(storedUploadId)) {
                    pendingUploadId = storedUploadId;
                    if (retryButton) retryButton.hidden = false;
                    setStatus('A completed upload is waiting to be sent. You can retry without uploading again.');
                }
                if (retryButton) retryButton.addEventListener('click', async () => {
                    if (!pendingUploadId) return;
                    retryButton.disabled = true;
                    setStatus('Retrying the provider submission…');
                    try {
                        await showStartedJob(await startUploaded(pendingUploadId));
                    } catch (error) {
                        pendingUploadId = error.uploadId || pendingUploadId;
                        setStatus(error.message || 'The dubbing request failed.', true);
                    } finally {
                        retryButton.disabled = false;
                    }
                });
                @if ($project)
                    poll(@json(route('user.tts.dubbing.status', ['job' => $project['id']])));
                @endif
            })();
        </script>
    @endpush
@endif
