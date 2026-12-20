<?php
use Drupal\views\Entity\View;
use Drupal\block\Entity\Block;

$view = View::load('updates');
if (!$view) { echo "ERROR: view 'updates' not found\n"; return; }

$displays = $view->get('display');
$page_id = NULL;
foreach ($displays as $id => $d) { if ($d['display_plugin'] === 'page') { $page_id = $id; break; } }

if (!isset($displays['latest_updates'])) {
  $view->addDisplay('block', 'Latest updates', 'latest_updates');
  $displays = $view->get('display');
}
$o = &$displays['latest_updates']['display_options'];
$o['pager'] = ['type' => 'some', 'options' => ['items_per_page' => 3, 'offset' => 0]];
$o['title'] = 'Latest updates';
$o['block_description'] = 'Latest updates (3)';
$o['use_more'] = TRUE;
$o['use_more_always'] = TRUE;
$o['use_more_text'] = 'All updates';
if ($page_id) { $o['link_display'] = $page_id; }
foreach (['pager', 'title', 'use_more', 'use_more_always', 'use_more_text', 'link_display'] as $k) { $o['defaults'][$k] = FALSE; }
unset($o);
$view->set('display', $displays);
$view->save();
echo "View display ready (more link -> " . ($page_id ?: 'none') . ")\n";

$bid = 'desert_energy_latest_updates';
if (!Block::load($bid)) {
  Block::create([
    'id' => $bid,
    'theme' => 'desert_energy',
    'region' => 'content',
    'weight' => 50,
    'plugin' => 'views_block:updates-latest_updates',
    'settings' => [
      'id' => 'views_block:updates-latest_updates',
      'label' => 'Latest updates',
      'label_display' => 'visible',
      'provider' => 'views',
      'items_per_page' => 'none',
    ],
    'visibility' => [
      'request_path' => ['id' => 'request_path', 'pages' => '<front>', 'negate' => FALSE],
    ],
  ])->save();
  echo "Block placed on Home\n";
} else {
  echo "Block already exists\n";
}
