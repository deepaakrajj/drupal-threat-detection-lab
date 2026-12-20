<?php
use Drupal\menu_link_content\Entity\MenuLinkContent;
user_role_grant_permissions('anonymous', ['search content']);
user_role_grant_permissions('authenticated', ['search content']);
echo "Visitors can search\n";
$existing = \Drupal::entityTypeManager()->getStorage('menu_link_content')->loadByProperties(['menu_name' => 'main', 'title' => 'Search']);
if (!$existing) {
  MenuLinkContent::create(['title' => 'Search', 'link' => ['uri' => 'internal:/search/node'], 'menu_name' => 'main', 'weight' => 50, 'expanded' => FALSE])->save();
  echo "Search added to main menu\n";
} else { echo "Search menu link already exists\n"; }
