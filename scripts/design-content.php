<?php
use Drupal\node\Entity\Node;
use Drupal\block\Entity\Block;

$bubbles = '';
for ($i = 1; $i <= 12; $i++) {
  $bubbles .= in_array($i, [2, 4, 6, 8, 10]) ? '<span class="bubble bubble--h2"></span>' : '<span class="bubble"></span>';
}

$home = Node::load(1);
$home->setTitle('Clean hydrogen, built for the desert.');
$home->set('field_body', ['format' => 'full_html', 'value' => '
<section class="hero">
  <div class="hero__bg" aria-hidden="true">' . $bubbles . '</div>
  <div class="hero__content">
    <h1>Clean hydrogen, built for the desert.</h1>
    <p class="hero-lead">We study how to make, store and use hydrogen with clean energy, starting with the Arizona sun.</p>
    <p class="hero-actions"><a class="btn btn--primary" href="/research">Explore our research</a> <a class="btn btn--secondary" href="/people">Meet the team</a></p>
    <p class="hero-note">Fictional center. Practice website.</p>
  </div>
  <button type="button" class="hero__pause" aria-pressed="false">Pause animation</button>
</section>
<h2>What we study</h2>
<div class="tiles">
<a class="tile" href="/research"><h3>Electrolysis</h3><p>Splitting water into hydrogen and oxygen with electricity.</p></a>
<a class="tile" href="/research"><h3>Hydrogen Storage</h3><p>Keeping hydrogen safe until it is needed.</p></a>
<a class="tile" href="/research"><h3>Solar Integration</h3><p>Running hydrogen equipment on solar power.</p></a>
<a class="tile" href="/research"><h3>Policy and Economics</h3><p>What hydrogen costs, and the rules that shape it.</p></a>
</div>
<h2>Stay up to date</h2>
<p class="hero-actions"><a class="btn btn--secondary" href="/updates">Latest updates</a> <a class="btn btn--secondary" href="/lectures">Upcoming lectures</a></p>
']);
$home->save();
echo "Home updated\n";

// Hide the separate page title block on Home only. The hero has the H1.
$block = Block::load('desert_energy_page_title');
if ($block) {
  $block->setVisibilityConfig('request_path', ['id' => 'request_path', 'pages' => '<front>', 'negate' => TRUE]);
  $block->save();
  echo "Page title hidden on Home\n";
} else {
  echo "Page title block not found\n";
}

// Date fields: date only. Speaker label inline.
$repo = \Drupal::service('entity_display.repository');
foreach (['update', 'lecture'] as $type) {
  $d = $repo->getViewDisplay('node', $type, 'default');
  $d->setComponent('field_date', ['type' => 'datetime_custom', 'label' => 'hidden', 'settings' => ['date_format' => 'F j, Y']]);
  if ($type === 'lecture') {
    $c = $d->getComponent('field_speaker');
    $c['label'] = 'inline';
    $d->setComponent('field_speaker', $c);
  }
  $d->save();
  echo "Display fixed: $type\n";
}
