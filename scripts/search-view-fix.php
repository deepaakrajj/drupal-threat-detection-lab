<?php
use Drupal\views\Entity\View;
$v = View::load('site_search');
if (!$v) { echo "ERROR: view site_search not found\n"; return; }
$d = $v->get('display');
$found = FALSE;
foreach ($d as $id => $disp) {
  if (empty($disp['display_options']['filters']['combine'])) { continue; }
  $found = TRUE;
  $f = $disp['display_options']['filters']['combine'];
  echo "Before ($id): identifier=" . ($f['expose']['identifier'] ?? '?') . ", fields=" . implode(',', array_keys($f['fields'] ?? [])) . ", operator=" . ($f['operator'] ?? '?') . "\n";
  $f['exposed'] = TRUE;
  $f['expose']['identifier'] = 'keys';
  $f['expose']['label'] = 'Search the site';
  $f['operator'] = 'allwords';
  $f['fields'] = ['title' => 'title', 'field_body' => 'field_body'];
  $d[$id]['display_options']['filters']['combine'] = $f;
}
if (!$found) { echo "ERROR: no combine filter found\n"; return; }
$fieldsDisplay = isset($d['page_1']['display_options']['fields']) ? 'page_1' : 'default';
if (empty($d[$fieldsDisplay]['display_options']['fields']['field_body'])) { echo "WARNING: Body field missing in view fields\n"; }
$d['default']['display_options']['exposed_form'] = ['type' => 'basic', 'options' => ['submit_button' => 'Search', 'reset_button' => FALSE, 'reset_button_label' => 'Reset', 'exposed_sorts_label' => 'Sort by', 'expose_sort_order' => TRUE, 'sort_asc_label' => 'Asc', 'sort_desc_label' => 'Desc']];
$d['default']['display_options']['empty'] = ['area_text_custom' => ['id' => 'area_text_custom', 'table' => 'views', 'field' => 'area_text_custom', 'plugin_id' => 'text_custom', 'empty' => TRUE, 'content' => 'No pages matched your search. Try a different word.']];
$v->set('display', $d);
$v->save();
echo "After: identifier=keys, fields=title,field_body, operator=all words, button=Search, empty text set\n";

$links = \Drupal::entityTypeManager()->getStorage('menu_link_content')->loadByProperties(['menu_name' => 'main', 'title' => 'Search']);
foreach ($links as $l) { $l->set('link', ['uri' => 'internal:/search']); $l->save(); }
echo count($links) . " menu link(s) point to /search\n";
