<?php
use Drupal\block\Entity\Block;
use Drupal\block_content\Entity\BlockContent;

// 1. Turn off "Powered by Drupal".
if ($p = Block::load('desert_energy_powered')) { $p->disable()->save(); echo "Powered by Drupal: off\n"; }

// 2. Create (or update) the footer content block.
$html = <<<'HTML'
<div class="de-footer">
  <div class="de-footer__brand">
    <p class="de-footer__name">Desert Clean Energy Research Center</p>
    <p>A fictional practice site built to learn Drupal 11. Not affiliated with Arizona State University or any real research center.</p>
  </div>
  <nav class="de-footer__links" aria-label="Footer">
    <a href="/research">Research</a><a href="/people">People</a><a href="/updates">Updates</a>
    <a href="/lectures">Lectures</a><a href="/contact">Contact</a>
  </nav>
  <p class="de-footer__small">Built with Drupal 11 · Photos from Unsplash · Source on <a href="https://github.com/deepaakrajj/research-center-site">GitHub</a></p>
</div>
HTML;

$existing = \Drupal::entityTypeManager()->getStorage('block_content')->loadByProperties(['info' => 'Site footer']);
$placed = \Drupal\block\Entity\Block::load('desert_energy_site_footer');
$wantUuid = $placed ? substr($placed->getPluginId(), strlen('block_content:')) : NULL;
$bc = $existing ? reset($existing) : BlockContent::create(['type' => 'basic', 'info' => 'Site footer'] + ($wantUuid ? ['uuid' => $wantUuid] : []));
$bc->set('body', ['value' => $html, 'format' => 'full_html']);
$bc->save();
echo "Footer content saved\n";

// 3. Place it in the footer.
$bid = 'desert_energy_site_footer';
if (!Block::load($bid)) {
  Block::create([
    'id' => $bid,
    'theme' => 'desert_energy',
    'region' => 'footer_bottom',
    'weight' => 0,
    'plugin' => 'block_content:' . $bc->uuid(),
    'settings' => [
      'id' => 'block_content:' . $bc->uuid(),
      'label' => 'Site footer',
      'label_display' => '0',
      'provider' => 'block_content',
    ],
  ])->save();
  echo "Footer block placed\n";
} else {
  echo "Footer block already placed\n";
}
