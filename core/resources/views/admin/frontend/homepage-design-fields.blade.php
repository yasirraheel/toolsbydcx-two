@foreach ($fields as $key => $value)
    @php
        $name = $prefix . '[' . $key . ']';
        $path = $dotPath . '.' . $key;
        $label = is_int($key) ? 'Item ' . ($key + 1) : keyToTitle($key);
        $current = old($path, $value);
    @endphp
    @if (is_array($value))
        <details class="border rounded p-2 mt-2">
            <summary>{{ $label }}</summary>
            @include('admin.frontend.homepage-design-fields', [
                'fields' => $value,
                'prefix' => $name,
                'dotPath' => $path,
            ])
        </details>
    @else
        <label class="d-block mt-2">
            {{ $label }}
            @if ($path === 'settings.adminSettings.mostPopularPlan' || $path === 'settings.adminSettings.voiceStudioVoice')
                @php($options = $key === 'mostPopularPlan' ? $planNames : array_column($settings['voice']['voices'], 'name'))
                <select class="form-select" name="{{ $name }}">
                    @if ($key === 'mostPopularPlan')
                        <option value="">None</option>
                    @endif
                    @foreach ($options as $option)
                        <option value="{{ $option }}" @selected($current === $option)>{{ $option }}</option>
                    @endforeach
                </select>
            @elseif ($key === 'themeMatchedImage')
                <select class="form-control" name="{{ $name }}" aria-label="@lang('Uploaded logo colors')">
                    <option value="0" @selected(!(bool) $current)>@lang('Keep uploaded colors')</option>
                    <option value="1" @selected((bool) $current)>@lang('Black in light mode, white in dark mode')</option>
                </select>
            @elseif (str_starts_with($dotPath, 'settings.visible') || is_bool($value))
                <select class="form-select" name="{{ $name }}">
                    <option value="1" @selected((bool) $current)>Show</option>
                    <option value="0" @selected(!(bool) $current)>Hide</option>
                </select>
            @elseif (str_starts_with($dotPath, 'settings.order') || is_int($value))
                <input class="form-control" name="{{ $name }}" type="number" min="1" max="9999" value="{{ $current }}">
            @elseif ($dotPath === 'settings.colors')
                <input class="form-control form-control-color" name="{{ $name }}" type="color" value="{{ $current }}">
            @else
                <textarea class="form-control" name="{{ $name }}" rows="2" maxlength="2000">{{ $current }}</textarea>
            @endif
        </label>
        @if ($key === 'image')
            <label class="d-block mt-2">
                Upload image
                <input class="form-control" type="file" accept="image/png,image/jpeg,image/webp" name="{{ 'uploads' . substr($name, strlen('settings')) }}">
            </label>
        @endif
        @error($path)
            <div class="text-danger">{{ $message }}</div>
        @enderror
    @endif
@endforeach
