<?php
use Drupal\node\Entity\Node;

$areas = [
  'Electrolysis' => ['electrolysis', 'Electrolysis uses electricity to split water into hydrogen and oxygen. This group tests catalysts and membranes for electrolyzers.'],
  'Hydrogen Storage' => ['hydrogen-storage', 'Hydrogen is light and hard to hold. This group compares tanks, materials, and underground options for storing it safely.'],
  'Solar Integration' => ['solar-integration', 'Desert sun rises and falls every day. This group studies how solar power and electrolyzers can run together as sunlight changes.'],
  'Policy and Economics' => ['policy-economics', 'A new fuel needs clear rules and honest costs. This group tracks incentives, prices, and grid needs.'],
];

// 1. Term intro text + clean URL.
$storage = \Drupal::entityTypeManager()->getStorage('taxonomy_term');
foreach ($areas as $name => [$slug, $text]) {
  $terms = $storage->loadByProperties(['name' => $name]);
  if (!$terms) { echo "WARNING: term '$name' not found\n"; continue; }
  $t = reset($terms);
  $t->set('description', ['value' => '<p>' . $text . '</p><p><em>A full summary with sources is coming soon.</em></p>', 'format' => 'basic_html']);
  $t->set('path', ['alias' => '/research/' . $slug]);
  $t->save();
  echo "Area page: /research/$slug\n";
}

// 2. Person teaser (card): photo + role only.
$repo = \Drupal::service('entity_display.repository');
$teaser = $repo->getViewDisplay('node', 'person', 'teaser');
$teaser->setStatus(TRUE);
foreach (array_keys($teaser->getComponents()) as $f) { $teaser->removeComponent($f); }
$teaser->setComponent('field_photo', ['type' => 'image', 'label' => 'hidden', 'settings' => ['image_style' => 'medium', 'image_link' => 'content'], 'weight' => 0]);
$teaser->setComponent('field_role', ['type' => 'string', 'label' => 'hidden', 'weight' => 1]);
$teaser->save();
echo "Person card view ready\n";

// 3. Area name on full person pages links to the area page again.
$full = $repo->getViewDisplay('node', 'person', 'default');
if ($c = $full->getComponent('field_research_area')) {
  $c['type'] = 'entity_reference_label';
  $c['settings'] = ['link' => TRUE];
  $full->setComponent('field_research_area', $c)->save();
  echo "Person pages: area links to its page\n";
}

// 4. Home "Learn more" buttons -> area pages (in the site and in design-home.php).
$map = [
  'about electrolysis' => 'electrolysis',
  'about solar integration' => 'solar-integration',
  'about hydrogen storage' => 'hydrogen-storage',
  'about policy and economics' => 'policy-economics',
];
$fix = function ($html) use ($map) {
  foreach ($map as $label => $slug) {
    $html = str_replace(
      'href="/research">Learn more<span class="visually-hidden"> ' . $label,
      'href="/research/' . $slug . '">Learn more<span class="visually-hidden"> ' . $label,
      $html);
  }
  return $html;
};
$home = Node::load(1);
$home->set('field_body', ['value' => $fix($home->get('field_body')->value), 'format' => 'full_html']);
$home->save();
$file = '/var/www/html/scripts/design-home.php';
if (is_writable($file)) { file_put_contents($file, $fix(file_get_contents($file))); }
echo "Home buttons point to area pages\n";
