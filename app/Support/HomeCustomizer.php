<?php
namespace App\Support;

class HomeCustomizer
{
    public static function upgrade(array $template): array
    {
        foreach (($template['sections'] ?? []) as $id => $section) {
            $type = $section['type'] ?? '';
            $d = $section['data'] ?? [];
            $get = fn ($n) => $d['text_'.$n] ?? '';
            $join = fn ($a, $b) => implode("\n", array_filter([$get($a), $get($b)], fn ($v) => $v !== ''));
            $converted = match ($type) {
                'benefit-grid' => ['card-grid', ['variant' => 'icons', 'title' => $get(1), 'cards' => array_map(fn ($i) => ['title' => $get(2 + $i * 2), 'text' => $get(3 + $i * 2), 'image' => '/images/icons/'.['pin', 'chat', 'shield', 'key'][$i].'.svg', 'number' => ''], range(0, 3))]],
                'image-introduction' => ['image-content', ['variant' => 'introduction', 'eyebrow' => $get(1), 'title' => $join(2, 3), 'body' => $join(4, 5), 'image' => $d['image'] ?? '', 'image_alt' => 'Gani independent estate agency on Balham High Road', 'image_fit' => 'contain', 'items' => array_map(fn ($n) => ['title' => $get($n), 'text' => ''], range(6, 9))]],
                'review-grid' => ['testimonials', ['variant' => 'grid', 'anchor' => 'reviews', 'title' => $get(1), 'button' => $get(2), 'button_url' => $d['link_1'] ?? '#reviews', 'items' => array_map(fn ($i) => ['review' => $get(4 + $i * 4), 'name' => $get(5 + $i * 4), 'designation' => $get(6 + $i * 4)], range(0, 2))]],
                'valuation-banner' => ['cta-banner', ['variant' => 'strip', 'anchor' => 'valuation', 'title' => $get(1), 'body' => $get(2), 'button' => $get(3), 'button_url' => $d['link_1'] ?? '/contact', 'phone' => $get(4)]],
                default => null,
            };
            if ($converted) {
                $template['sections'][$id]['type'] = $converted[0];
                $template['sections'][$id]['data'] = $converted[1];
                continue;
            }
            if ($type === 'property-list' && array_key_exists('text_1', $d)) {
                $template['sections'][$id]['data'] = ['title' => $get(1), 'button' => $get(2), 'button_url' => $d['link_1'] ?? '/rent', 'empty_message' => $get(6), 'arrow_label' => $get(5)];
                continue;
            }
            if (($section['type'] ?? '') !== 'search-banner') continue;
            $data = $section['data'] ?? [];
            if (!array_key_exists('eyebrow', $data)) $data['eyebrow'] = $data['text_1'] ?? '';
            if (!array_key_exists('heading', $data)) $data['heading'] = implode("\n", array_filter([$data['text_2'] ?? '', $data['text_3'] ?? ''], fn ($v) => $v !== ''));
            if (!array_key_exists('tagline', $data)) $data['tagline'] = implode("\n", array_filter([$data['text_4'] ?? '', $data['text_5'] ?? ''], fn ($v) => $v !== ''));
            if (!array_key_exists('buttons', $data)) {
                $data['buttons'] = [];
                foreach ([['text_6', 'link_1', 'solid'], ['text_7', 'link_2', 'outline']] as [$label, $url, $style]) {
                    if (!empty($data[$label])) $data['buttons'][] = ['label' => $data[$label], 'url' => $data[$url] ?? '', 'style' => $style];
                }
            }
            foreach (['text_1','text_2','text_3','text_4','text_5','text_6','text_7','link_1','link_2'] as $key) unset($data[$key]);
            $template['sections'][$id]['data'] = $data;
        }
        return $template;
    }
}
