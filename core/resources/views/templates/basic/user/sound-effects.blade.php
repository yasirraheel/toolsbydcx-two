@extends($activeTemplate . 'layouts.master')

@push('style')
<style>
    .dcx-effects {display:grid;gap:1rem;grid-template-columns:minmax(0, 3fr) minmax(0, 2fr);color:var(--portal-text, #21191b)}
    .dcx-effects .card {padding:clamp(1rem,3vw,1.75rem);min-width:0}
    .dcx-effects form {display:grid;gap:1rem}
    .dcx-effects textarea,.dcx-effects input[type=number] {width:100%;padding:.7rem;background:var(--portal-bg,#f8f6f6);color:inherit;border:1px solid var(--portal-line,#ddd);border-radius:10px}
    .dcx-effects textarea {min-height:8rem;resize:vertical}
    .dcx-effects input[type=range] {width:100%;accent-color:#b81026}
    .dcx-effects label {font-weight:600}
    .dcx-effects .minor {color:var(--portal-muted,#65575b)}
    .dcx-effects .effects-list {display:grid;gap:.75rem;list-style:none;padding:0;margin:0}
    .dcx-effects .effects-list li {padding:.85rem;border:1px solid var(--portal-line,#ddd);border-radius:12px;overflow-wrap:anywhere}
    .dcx-effects audio {width:100%;max-width:100%}
    @media(max-width:760px){.dcx-effects{grid-template-columns:minmax(0,1fr)}}
</style>
@endpush

@section('content')
    <section class="dcx-voice-intro">
        <p>Voice workspace</p>
        <h2>Sound Effects</h2>
        <div>Describe a sound and generate an effect for your project.</div>
    </section>
    <div class="dcx-effects">
        <section class="card" aria-labelledby="effect-compose">
            <h3 id="effect-compose" class="h5 mb-3">Create a sound</h3>
            @unless ($configured)
                <p role="status">Sound generation is currently unavailable.</p>
            @endunless
            <form id="dcx-effect-form">
                @csrf
                <div>
                    <label for="effect-text">Sound description</label>
                    <textarea id="effect-text" name="text" minlength="3" maxlength="450" placeholder="Rain tapping on a window with distant thunder" required></textarea>
                    <small class="minor"><output id="effect-count" for="effect-text">0</output> / 450</small>
                </div>
                <div>
                    <label for="effect-duration">Duration in seconds</label>
                    <input id="effect-duration" name="duration_seconds" type="number" min="0.5" max="30" step="0.1" placeholder="Automatic">
                </div>
                <div>
                    <label for="effect-influence">Prompt influence <output id="effect-influence-value" for="effect-influence">0.3</output></label>
                    <input id="effect-influence" name="prompt_influence" type="range" min="0" max="1" step="0.05" value="0.3">
                </div>
                <label><input type="checkbox" name="loop" value="1"> Seamless loop</label>
                <p class="minor mb-0">{{ $cost }} workspace credits per generation</p>
                <button class="btn btn--base" type="submit" @disabled(!$configured)>Generate</button>
                <p id="effect-status" class="minor mb-0" role="status" aria-live="polite"></p>
            </form>
        </section>
        <section class="card" aria-labelledby="effect-history">
            <h3 id="effect-history" class="h5 mb-3">History</h3>
            <p class="minor" id="effect-empty" @if($effects->isNotEmpty()) hidden @endif>Your generated sounds will appear here.</p>
            <ul class="effects-list" id="effect-list"></ul>
        </section>
    </div>
@endsection

@push('script')
@php($effectTaskUrl = route('user.music.task', ['generation' => '__id__']))
@php($effectGenerateUrl = route('user.sound-effects.generate'))
<script>
(() => {
    const form = document.getElementById('dcx-effect-form');
    const output = document.getElementById('effect-status');
    const list = document.getElementById('effect-list');
    const empty = document.getElementById('effect-empty');
    const button = form.querySelector('button[type=submit]');
    const taskUrl = @json($effectTaskUrl);
    const endpoint = @json($effectGenerateUrl);
    const initial = @json($effects->values());
    const cards = new Map();
    const text = document.getElementById('effect-text');
    const influence = document.getElementById('effect-influence');
    text.addEventListener('input', () => { document.getElementById('effect-count').textContent = text.value.length; });
    influence.addEventListener('input', () => { document.getElementById('effect-influence-value').textContent = influence.value; });

    function render(generation, prepend = false) {
        let card = cards.get(generation.id);
        if (!card) {
            card = document.createElement('li');
            cards.set(generation.id, card);
            if (prepend) list.prepend(card);
            else list.append(card);
        }
        empty.hidden = true;
        const title = document.createElement('strong');
        title.textContent = generation.description;
        const state = document.createElement('p');
        state.className = 'minor mb-1';
        state.textContent = generation.error_message || generation.status;
        card.replaceChildren(title, state);
        if (generation.audio_url) {
            const player = document.createElement('audio');
            player.controls = true;
            player.preload = 'none';
            player.src = generation.audio_url;
            const download = document.createElement('a');
            download.href = generation.audio_url;
            download.download = 'sound-effect';
            download.textContent = 'Download';
            card.append(player, download);
        }
    }

    async function poll(generation, remaining = 50) {
        if (!remaining || ['completed', 'failed'].includes(generation.status)) return;
        try {
            const response = await fetch(taskUrl.replace('__id__', String(generation.id)), {headers: {Accept: 'application/json'}});
            const data = await response.json();
            if (!response.ok || !data.generation) throw new Error();
            render(data.generation);
            setTimeout(() => poll(data.generation, remaining - 1), 7000);
        } catch {
            output.textContent = 'Status is temporarily unavailable. Reload to check your history.';
        }
    }

    initial.forEach(item => render(item));
    const recentPending = initial.find(item => ['queued', 'pending', 'processing'].includes(item.status));
    if (recentPending) poll(recentPending);

    form.addEventListener('submit', async event => {
        event.preventDefault();
        if (button.disabled) return;
        button.disabled = true;
        output.textContent = 'Starting generation…';
        const payload = new FormData(form);
        if (!payload.get('duration_seconds')) payload.delete('duration_seconds');
        try {
            const response = await fetch(endpoint, {method: 'POST', body: payload, headers: {Accept: 'application/json'}});
            const data = await response.json();
            if (!response.ok || !data.generation) {
                output.textContent = data.message || 'Generation could not start.';
                return;
            }
            render(data.generation, true);
            output.textContent = 'Check History for the result.';
            poll(data.generation);
        } catch {
            output.textContent = 'Could not confirm submission. Check History before retrying.';
        } finally {
            button.disabled = false;
        }
    });
})();
</script>
@endpush
