<?php $variant = preg_replace('/[^a-z0-9_-]/i', '', (string) ($data['variant'] ?? '')); if ($variant === 'introduction') { echo view('store.sections.image-content-introduction', ['data' => $data])->render(); return; } ?>
<section class="image-content-section<?= $variant !== '' ? ' image-content-section--'.esc($variant) : '' ?> section">
    <div class="image-content-media"<?= ($data['image_fit'] ?? '') === 'contain' ? ' style="min-height:0"' : '' ?>><img src="<?= esc($data['image'] ?? '') ?>" alt="<?= esc($data['image_alt'] ?? '') ?>" loading="lazy"<?= ($data['image_fit'] ?? '') === 'contain' ? ' style="position:static;display:block;width:100%;height:auto;object-fit:contain"' : '' ?>><?php if (! empty($data['image_caption'])): ?><span><?= esc($data['image_caption']) ?></span><?php endif; ?></div>
    <div class="image-content-copy">
        <p class="eyebrow"><?= esc($data['eyebrow'] ?? '') ?></p>
        <h2><?= esc($data['title'] ?? '') ?></h2>
        <?php foreach (lines($data['body'] ?? '') as $paragraph): ?><p><?= esc($paragraph) ?></p><?php endforeach; ?>
        <?php if (! empty($data['items'])): ?><div class="image-content-items"><?php foreach ($data['items'] as $item): ?><div><?php if ($variant === 'checklist'): ?><svg aria-hidden="true"><use href="#icon-check"/></svg><?php endif; ?><strong><?= esc($item['title'] ?? '') ?></strong><span><?= esc($item['text'] ?? '') ?></span></div><?php endforeach; ?></div><?php endif; ?>
    </div>
</section>
