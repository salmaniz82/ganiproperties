<?php
namespace App\Support;

class HeaderCustomizer
{
    public const TYPES = [
        'logo' => 'global-header-logo',
        'main-navigation' => 'global-header-navigation',
        'mobile-menu' => 'global-header-mobile',
        'right-cta' => 'global-header-cta',
    ];

    public static function upgrade(array $template): array
    {
        if (($template['sections']['header']['type'] ?? '') !== 'global-header') {
            return self::upgradeCta($template);
        }
        $data = $template['sections']['header']['data'] ?? [];
        $get = fn ($key) => $data['setting_'.$key] ?? '';
        $items = fn ($links, $labels) => array_map(fn ($i) => ['label' => $get($labels + $i), 'url' => $get($links + $i)], range(0, 4));
        $settings = [
            'logo' => ['image' => $get(2), 'alt' => $get(15), 'url' => $get(1), 'label' => $get(14)],
            'main-navigation' => ['label' => $get(16), 'items' => $items(3, 20)],
            'mobile-menu' => ['label' => $get(19), 'toggle_label' => $get(18), 'items' => $items(9, 28)],
            'right-cta' => ['phone' => $get(25), 'phone_url' => $get(17), 'label' => $get(26), 'url' => $get(8)],
        ];
        $template['order'] = array_keys(self::TYPES);
        $template['sections'] = [];
        foreach (self::TYPES as $id => $type) {
            $template['sections'][$id] = ['type' => $type, 'disabled' => false, 'data' => $settings[$id]];
        }
        return self::upgradeCta($template);
    }

    private static function upgradeCta(array $template): array
    {
        if (($template['sections']['right-cta']['type'] ?? '') !== 'global-header-cta') return $template;
        $data = $template['sections']['right-cta']['data'] ?? [];
        if (array_key_exists('items', $data)) return $template;
        $items = [];
        if (!empty($data['phone'])) $items[] = ['label' => $data['phone'], 'url' => $data['phone_url'] ?? ''];
        if (!empty($data['label'])) $items[] = ['label' => $data['label'], 'url' => $data['url'] ?? '/contact'];
        $template['sections']['right-cta']['data'] = ['items' => $items];
        return $template;
    }
}
