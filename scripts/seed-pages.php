<?php
/**
 * Creates the Home and Research pages, sets the front page, and builds the main menu.
 * Run right after config import so Home is node 1 and Research is node 2.
 */
use Drupal\node\Entity\Node;
use Drupal\menu_link_content\Entity\MenuLinkContent;

$am = \Drupal::service('path_alias.manager');
$pages = [
  '/home' => 'Clean hydrogen, built for the desert.',
  '/research' => 'Research',
];
foreach ($pages as $path => $title) {
  if ($am->getPathByAlias($path) !== $path) { echo "Exists: $path\n"; continue; }
  $n = Node::create(['type' => 'page', 'title' => $title, 'status' => 1,
    'field_body' => ['value' => '<p>Filled by a later script.</p>', 'format' => 'full_html'],
    'path' => ['alias' => $path]]);
  $n->save();
  echo "Created $path (node " . $n->id() . ")\n";
}
\Drupal::configFactory()->getEditable('system.site')->set('page.front', $am->getPathByAlias('/home'))->save();
echo "Front page: " . $am->getPathByAlias('/home') . "\n";

$menu = [
  ['Home', 'internal:/', 0], ['Research', 'internal:/research', 1], ['People', 'internal:/people', 2],
  ['Updates', 'internal:/updates', 3], ['Lectures', 'internal:/lectures', 4],
  ['Contact', 'internal:/contact', 5], ['Search', 'internal:/search', 50],
];
$storage = \Drupal::entityTypeManager()->getStorage('menu_link_content');
foreach ($menu as [$title, $uri, $weight]) {
  if ($storage->loadByProperties(['menu_name' => 'main', 'title' => $title])) { continue; }
  MenuLinkContent::create(['title' => $title, 'link' => ['uri' => $uri], 'menu_name' => 'main', 'weight' => $weight])->save();
  echo "Menu link: $title\n";
}
