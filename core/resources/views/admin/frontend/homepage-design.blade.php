@extends('admin.layouts.app')

@section('panel')
    <form method="post" enctype="multipart/form-data" action="{{ route('admin.frontend.homepage-design.update') }}">
        @csrf
        <div class="card">
            <div class="card-body">
                <label class="d-block mb-3">
                    Public homepage
                    <select name="settings[published]" class="form-select">
                        <option value="0" @selected(!old('settings.published', $settings['published']))>Current homepage</option>
                        <option value="1" @selected(old('settings.published', $settings['published']))>Muse design</option>
                    </select>
                </label>
                @foreach ($settings as $key => $values)
                    @continue(in_array($key, ['published', 'customSections']))
                    <details class="border rounded p-3 mb-3">
                        <summary class="fw-bold">{{ keyToTitle($key) }}</summary>
                        @include('admin.frontend.homepage-design-fields', [
                            'fields' => $values,
                            'prefix' => 'settings[' . $key . ']',
                            'dotPath' => 'settings.' . $key,
                        ])
                    </details>
                @endforeach
                <details class="border rounded p-3 mb-3">
                    <summary class="fw-bold">Custom sections</summary>
                    <div id="homepage-custom-sections">
                        @foreach (old('settings.customSections', $settings['customSections'] ?? []) as $index => $section)
                            @include('admin.frontend.homepage-design-custom-section')
                        @endforeach
                    </div>
                    <button id="homepage-add-section" class="btn btn--light mt-2" type="button">Add New Section</button>
                </details>
                <template id="homepage-custom-template">
                    @include('admin.frontend.homepage-design-custom-section', ['index' => '__INDEX__', 'section' => []])
                </template>
                <a class="btn btn--light" href="{{ route('admin.frontend.homepage-design.preview') }}">Preview saved design</a>
                <button type="submit" class="btn btn--primary">Save homepage settings</button>
            </div>
        </div>
    </form>
@endsection

@push('script')
<script>
    const sectionList = document.getElementById('homepage-custom-sections');
    const customTemplate = document.getElementById('homepage-custom-template');
    let nextSectionIndex = Math.max(-1, ...Array.from(sectionList.children, row => Number(row.dataset.index))) + 1;

    document.getElementById('homepage-add-section').addEventListener('click', () => {
        if (sectionList.children.length >= 20) return;
        sectionList.insertAdjacentHTML('beforeend', customTemplate.innerHTML.replaceAll('__INDEX__', String(nextSectionIndex++)));
        sectionList.lastElementChild.querySelector('input').focus();
    });

    sectionList.addEventListener('click', event => {
        const button = event.target.closest('[data-remove-section]');
        if (button) button.closest('[data-index]').remove();
    });
</script>
@endpush
