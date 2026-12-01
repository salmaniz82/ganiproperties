<?php $items = $data['items'] ?? []; $projectStyle = ($data['variant'] ?? '') === 'project'; ?>
<section class="section-pad faq-section<?= $projectStyle ? ' faq-section--project' : '' ?>" data-faq-section>
  <div class="container">
    <p class="eyebrow"><?= esc($data['eyebrow'] ?? 'FAQ') ?></p>
    <h2><?= esc($data['title'] ?? '') ?> <em><?= esc($data['highlight'] ?? '') ?></em></h2>
    <?php if (!empty($data['intro'])): ?><p class="faq-intro"><?= esc($data['intro']) ?></p><?php endif; ?>
    <div class="faq-list">
      <?php foreach ($items as $index => $item): ?>
        <article class="faq-item<?= $index === 0 ? ' open' : '' ?>">
          <button type="button" class="faq-question" data-faq-toggle aria-expanded="<?= $index === 0 ? 'true' : 'false' ?>">
            <span><?= esc($item['question'] ?? '') ?></span>
            <span class="faq-icon" aria-hidden="true"></span>
          </button>
          <div class="faq-answer">
            <p><?= esc($item['answer'] ?? '') ?></p>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
