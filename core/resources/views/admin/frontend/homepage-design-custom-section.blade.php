<div class="border rounded p-3 mt-2" data-index="{{ $index }}">
    @foreach (['heading' => 'Heading', 'text' => 'Description', 'button' => 'Button label', 'link' => 'Button URL', 'image' => 'Image URL', 'order' => 'Position'] as $key => $label)
        <label class="d-block mb-2">
            {{ $label }}
            <input class="form-control" name="settings[customSections][{{ $index }}][{{ $key }}]"
                type="{{ $key === 'order' ? 'number' : (in_array($key, ['link', 'image']) ? 'url' : 'text') }}"
                value="{{ $section[$key] ?? ($key === 'order' ? 90 : '') }}" @required(in_array($key, ['heading', 'order']))>
        </label>
        @error('settings.customSections.' . $index . '.' . $key)
            <div class="text-danger mb-2">{{ $message }}</div>
        @enderror
    @endforeach
    <label class="d-block mb-2">
        Upload image
        <input class="form-control" type="file" name="customImages[{{ $index }}]" accept="image/png,image/jpeg,image/webp">
    </label>
    <label class="d-block mb-2">
        Visibility
        <select name="settings[customSections][{{ $index }}][visible]" class="form-select">
            <option value="1" @selected($section['visible'] ?? true)>Show</option>
            <option value="0" @selected(!($section['visible'] ?? true))>Hide</option>
        </select>
    </label>
    <button type="button" class="btn btn--light" data-remove-section>Remove section</button>
</div>
