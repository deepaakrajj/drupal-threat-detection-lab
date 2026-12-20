<?php
use Drupal\node\Entity\Node;
$t = \Drupal::service('entity_display.repository')->getViewDisplay('node', 'person', 'teaser');
if ($c = $t->getComponent('field_photo')) { $c['settings']['image_link'] = ''; $t->setComponent('field_photo', $c)->save(); }
echo "Person card photo unlinked\n";
$path = \Drupal::service('path_alias.manager')->getPathByAlias('/research');
if (preg_match('#^/node/(\d+)$#', $path, $m) && ($n = Node::load($m[1]))) {
  $html = $n->get('field_body')->value;
  if (strpos($html, 'Our four research areas') === FALSE) {
    $html = str_replace('<div class="tiles">', '<h2>Our four research areas</h2><div class="tiles">', $html);
    $n->set('field_body', ['value' => $html, 'format' => 'full_html'])->save();
  }
  echo "Research overview: h2 added\n";
}
