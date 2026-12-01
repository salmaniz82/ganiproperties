<?php $cards = $data['cards'] ?? []; ?>
<section class="content-card-carousel section" data-content-card-carousel>
    <div class="content-card-carousel-copy">
        <p class="eyebrow"><?= esc($data['eyebrow'] ?? '') ?></p>
        <h2><?= esc($data['title'] ?? '') ?></h2>
        <?php foreach (lines($data['body'] ?? '') as $paragraph): ?><p><?= esc($paragraph) ?></p><?php endforeach; ?>
        <?php if (!empty($data['items'])): ?><dl class="content-card-carousel-points">
            <?php foreach ($data['items'] as $item): ?><div><dt><?= esc($item['title'] ?? '') ?></dt><dd><?= esc($item['text'] ?? '') ?></dd></div><?php endforeach; ?>
        </dl><?php endif; ?>
    </div>
    <?php if ($cards): ?>
    <div class="content-card-carousel-panel" role="region" aria-roledescription="carousel" aria-label="<?= esc($data['carousel_label'] ?? 'Services') ?>" tabindex="0">
        <div class="content-card-carousel-slides">
        <div class="content-card-carousel-track" data-content-card-track>
        <?php foreach ($cards as $index => $card): ?>
            <article class="content-card-carousel-slide" data-content-card role="group" aria-roledescription="slide" aria-label="<?= esc(($index + 1).' of '.count($cards)) ?>">
                <div class="content-card-carousel-top">
                    <?php if (!empty($card['image'])): ?><img src="<?= esc($card['image']) ?>" alt="" width="54" height="54" loading="lazy"><?php endif; ?>
                </div>
                <h3><?= esc($card['title'] ?? '') ?></h3>
                <?php foreach (lines($card['text'] ?? '') as $paragraph): ?><p><?= esc($paragraph) ?></p><?php endforeach; ?>
            </article>
        <?php endforeach; ?>
        </div>
        </div>
        <?php if (count($cards) > 1): ?>
        <div class="content-card-carousel-controls" data-content-card-controls hidden>
            <span data-content-card-status aria-live="polite" aria-atomic="true"></span>
            <button type="button" data-content-card-prev aria-label="Previous service"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m14 6-6 6 6 6M8 12h12"/></svg></button>
            <button type="button" data-content-card-next aria-label="Next service"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m10 6 6 6-6 6M16 12H4"/></svg></button>
        </div>
        <?php endif; ?>
    </div>
    <?php endif; ?>
</section>
