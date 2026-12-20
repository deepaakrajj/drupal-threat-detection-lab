<?php
$links = \Drupal::entityTypeManager()->getStorage('menu_link_content')->loadByProperties(['menu_name' => 'main', 'title' => 'Search']);
foreach ($links as $l) { $l->set('link', ['uri' => 'internal:/search']); $l->save(); }
echo count($links) . " menu link(s) now point to /search\n";
