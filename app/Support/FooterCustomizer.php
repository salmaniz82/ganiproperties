<?php
namespace App\Support;

class FooterCustomizer
{
    public const TYPES = [
        'logo' => 'global-footer-logo',
        'company' => 'global-footer-company',
        'social-links' => 'global-footer-social',
        'navigation' => 'global-footer-links',
        'helpful-links' => 'global-footer-links',
        'contact' => 'global-footer-contact',
        'copyright' => 'global-footer-copyright',
    ];

    public static function upgrade(array $template): array
    {
        if (($template['sections']['footer']['type'] ?? '') !== 'global-footer') return $template;
        $data = $template['sections']['footer']['data'] ?? [];
        $get = fn ($n) => $data['setting_'.$n] ?? '';
        $link = fn ($label, $url) => ['label' => $get($label), 'url' => $get($url)];
        $settings = [
            'logo' => ['image' => $get(2), 'alt' => $get(17), 'url' => $get(1), 'label' => $get(16)],
            'company' => ['title' => $get(27), 'body' => $get(28)."\n\n".$get(29)],
            'social-links' => ['items' => [array_merge($link(19, 18), ['icon' => 'instagram']), array_merge($link(21, 20), ['icon' => 'facebook']), array_merge($link(23, 22), ['icon' => 'google'])]],
            'navigation' => ['title' => $get(31), 'items' => array_map(fn ($i) => $link(32 + $i, 3 + $i), range(0, 7))],
            'helpful-links' => ['title' => $get(40), 'items' => [$link(41, 11), ['label' => $get(42), 'url' => '#updates-dialog'], ['label' => $get(43), 'url' => $get(12).'#coverage'], $link(44, 13), $link(45, 14), $link(46, 15)]],
            'contact' => ['title' => $get(47), 'items' => [
                ['label' => $get(48)."\n".$get(49), 'url' => ''], $link(50, 24), ['label' => $get(51), 'url' => ''],
                ['label' => preg_replace('/^mailto:/', '', $get(25)), 'url' => $get(25)],
                ['label' => preg_replace('/^mailto:/', '', $get(26)), 'url' => $get(26)],
                ['label' => $get(52)."\n".$get(53)."\n".$get(54), 'url' => ''], ['label' => $get(55), 'url' => ''],
            ]],
            'copyright' => ['text' => $get(56), 'membership' => $get(57)],
        ];
        $template['order'] = array_keys(self::TYPES);
        $template['sections'] = [];
        foreach (self::TYPES as $id => $type) $template['sections'][$id] = ['type' => $type, 'disabled' => false, 'data' => $settings[$id]];
        return $template;
    }
}
