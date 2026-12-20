<?php
/**
 * Creates the research area terms, the Home and Research pages, the front
 * page setting, and the main menu. Runs first after config import, so terms
 * exist before people are seeded, Home is node 1 and Research is node 2.
 */
use Drupal\node\Entity\Node;
use Drupal\taxonomy\Entity\Term;
use Drupal\field\Entity\FieldConfig;
use Drupal\menu_link_content\Entity\MenuLinkContent;

// 1. Research area terms (vocabulary taken from the Person field settings).
$fc = FieldConfig::loadByName('node', 'person', 'field_research_area');
$vid = $fc ? array_key_first($fc->getSetting('handler_settings')['target_bundles'] ?? []) : NULL;
if (!$vid) { echo "ERROR: research area vocabulary not found\n"; return; }
$ts = \Drupal::entityTypeManager()->getStorage('taxonomy_term');
foreach (['Electrolysis', 'Hydrogen Storage', 'Solar Integration', 'Policy and Economics'] as $w => $name) {
  if ($ts->loadByProperties(['vid' => $vid, 'name' => $name])) { echo "Term exists: $name\n"; continue; }
  Term::create(['vid' => $vid, 'name' => $name, 'weight' => $w])->save();
  echo "Term created: $name ($vid)\n";
}

// 2. Home and Research pages.
$am = \Drupal::service('path_alias.manager');
foreach (['/home' => 'Clean hydrogen, built for the desert.', '/research' => 'Research'] as $path => $title) {
  if ($am->getPathByAlias($path) !== $path) { echo "Exists: $path\n"; continue; }
  $n = Node::create(['type' => 'page', 'title' => $title, 'status' => 1,
    'field_body' => ['value' => '<p>Filled by a later script.</p>', 'format' => 'full_html'],
    'path' => ['alias' => $path]]);
  $n->save();
  echo "Created $path (node " . $n->id() . ")\n";
}
\Drupal::configFactory()->getEditable('system.site')->set('page.front', $am->getPathByAlias('/home'))->save();
echo "Front page: " . $am->getPathByAlias('/home') . "\n";

// 3. Main menu. "Home" is Drupal's built-in link, so it is not added here.
$menu = [
  ['Research', 'internal:/research', 1], ['People', 'internal:/people', 2],
  ['Updates', 'internal:/updates', 3], ['Lectures', 'internal:/lectures', 4],
  ['Contact', 'internal:/contact', 5], ['Search', 'internal:/search', 50],
];
$ms = \Drupal::entityTypeManager()->getStorage('menu_link_content');
foreach ($menu as [$title, $uri, $weight]) {
  if ($ms->loadByProperties(['menu_name' => 'main', 'title' => $title])) { continue; }
  MenuLinkContent::create(['title' => $title, 'link' => ['uri' => $uri], 'menu_name' => 'main', 'weight' => $weight])->save();
  echo "Menu link: $title\n";
}
