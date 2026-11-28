<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HomepageDesign;
use App\Models\Plan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

final class HomepageDesignController extends Controller
{
    public function edit()
    {
        return view('admin.frontend.homepage-design', [
            'pageTitle' => 'Homepage Design',
            'settings' => HomepageDesign::settings(HomepageDesign::record()),
            'planNames' => Plan::active()->where('frontend_visible', true)->orderBy('name')->pluck('name'),
        ]);
    }

    public function preview()
    {
        $settings = HomepageDesign::settings(HomepageDesign::record());
        $plans = Plan::active()->where('frontend_visible', true)->with('platforms')->latest()->get();

        return view('Template::home-muse', [
            'museHomepage' => HomepageDesign::viewData($settings, $plans, true),
        ]);
    }

    public function update(Request $request)
    {
        $defaults = HomepageDesign::defaults();
        $rules = $this->fieldRules($defaults, 'settings');
        $rules['settings.published'] = ['required', 'boolean'];
        $rules['settings.adminSettings.mostPopularPlan'] = [
            'nullable',
            Rule::exists('plans', 'name')->where('frontend_visible', true),
        ];
        $rules['settings.adminSettings.voiceStudioVoice'] = [
            'required',
            'string',
            'max:150',
        ];
        $rules += [
            'settings.customSections' => ['sometimes', 'array', 'max:20'],
            'settings.customSections.*' => ['array:heading,text,button,link,image,order,visible'],
            'settings.customSections.*.heading' => ['required', 'string', 'max:150'],
            'settings.customSections.*.text' => ['nullable', 'string', 'max:2000'],
            'settings.customSections.*.button' => ['nullable', 'string', 'max:80'],
            'settings.customSections.*.link' => ['nullable', 'url:http,https', 'max:2000'],
            'settings.customSections.*.image' => ['nullable', 'url:http,https', 'max:2000'],
            'settings.customSections.*.order' => ['required', 'integer', 'between:1,9999'],
            'settings.customSections.*.visible' => ['required', 'boolean'],
        ];
        $imagePaths = array_keys(array_filter($rules, fn ($rule, $path) => str_ends_with($path, '.image') && !str_contains($path, '*'), ARRAY_FILTER_USE_BOTH));
        foreach ($imagePaths as $path) {
            $rules[preg_replace('/^settings/', 'uploads', $path)] = ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'];
        }
        $rules['customImages.*'] = ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'];

        $values = $request->validate($rules)['settings'];
        $values['customSections'] = $values['customSections'] ?? [];
        foreach ($imagePaths as $path) {
            $key = substr($path, strlen('settings.'));
            $file = $request->file('uploads.' . $key);
            if ($file) {
                data_set($values, $key, $this->storeImage($file));
            }
        }
        foreach ($values['customSections'] as $index => &$section) {
            $file = $request->file('customImages.' . $index);
            if ($file) {
                $section['image'] = $this->storeImage($file);
            }
        }
        unset($section);
        $values['customSections'] = array_values($values['customSections']);
        $record = HomepageDesign::record();
        $record->data_values = $values;
        $record->save();

        return back()->withNotify([['success', 'Homepage design settings saved']]);
    }

    private function storeImage(\Illuminate\Http\UploadedFile $file): string
    {
        $directory = 'assets/images/frontend/muse_homepage';
        return asset($directory . '/' . fileUploader($file, $directory));
    }

    private function fieldRules(array $fields, string $prefix): array
    {
        $rules = [];
        foreach ($fields as $key => $value) {
            $path = $prefix . '.' . $key;
            if (is_array($value)) {
                $rules += $this->fieldRules($value, $path);
            } elseif (is_bool($value)) {
                $rules[$path] = ['required', 'boolean'];
            } elseif (is_int($value)) {
                $rules[$path] = ['required', 'integer', 'between:1,9999'];
            } elseif ($prefix === 'settings.colors') {
                $rules[$path] = ['required', 'regex:/^#[0-9a-fA-F]{6}$/'];
            } elseif (str_ends_with($key, 'Link')) {
                $rules[$path] = ['nullable', 'string', 'max:2000', 'regex:~^(?:#[a-zA-Z0-9_-]+|https?://[^\s]+)$~i'];
            } elseif ($key === 'image') {
                $rules[$path] = ['nullable', 'url:http,https', 'max:2000'];
            } else {
                $rules[$path] = ['nullable', 'string', 'max:2000'];
            }
        }

        return $rules;
    }
}
