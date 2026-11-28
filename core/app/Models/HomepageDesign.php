<?php

namespace App\Models;

final class HomepageDesign
{
    public static function defaults(): array
    {
        return json_decode(file_get_contents(resource_path('data/muse-homepage.json')), true, 512, JSON_THROW_ON_ERROR);
    }

    public static function record(): Frontend
    {
        $template = activeTemplateName();
        $key = 'muse_homepage.content';
        $record = Frontend::where('data_keys', $key)->where('tempname', $template)->first() ?? new Frontend();
        $record->data_keys = $key;
        $record->tempname = $template;

        return $record;
    }

    public static function settings(Frontend $record): array
    {
        $stored = json_decode(json_encode($record->data_values, JSON_THROW_ON_ERROR), true, 512, JSON_THROW_ON_ERROR);

        return array_replace_recursive(self::defaults(), $stored ?? []);
    }

    public static function viewData(array $settings, iterable $plans, bool $preview = false): array
    {
        $user = $preview ? null : auth()->user();
        $cards = [];
        foreach ($plans as $plan) {
            $current = $user && (int) $user->plan_id === (int) $plan->id;
            $cards[] = [
                'name' => $plan->name,
                'price' => showAmount($plan->price),
                'per' => '/ ' . __('month'),
                'points' => $plan->frontend_capabilities,
                'button' => $current ? __('Current Plan') : ($user ? __('Subscribe Now') : __('Get Started')),
                'href' => route('user.login'),
                'current' => $current,
                'subscribeUrl' => $user && !$current ? route('user.plan.subscribe', $plan->id) : null,
                'confirmation' => __('Are you sure you want to subscribe to this plan for :price?', ['price' => showAmount($plan->price)]),
            ];
        }

        return [
            'settings' => self::publicSettings($settings),
            'logo' => siteLogo(),
            'loginUrl' => route('user.login'),
            'csrfToken' => csrf_token(),
            'plans' => $cards,
        ];
    }

    public static function publicSettings(array $settings): array
    {
        foreach ($settings['customSections'] ?? [] as $index => $section) {
            $key = 'custom-' . $index;
            $settings['order'][$key] = $section['order'];
            $settings['visible'][$key] = $section['visible'];
        }
        asort($settings['order'], SORT_NUMERIC);
        $settings['order'] = array_keys($settings['order']);
        $settings['visible'] = array_map('boolval', $settings['visible']);
        foreach (['voice' => 'voices', 'engines' => 'items'] as $section => $list) {
            foreach ($settings[$section][$list] as &$item) {
                $item['visible'] = (bool) $item['visible'];
            }
            unset($item);
        }

        return $settings;
    }
}
