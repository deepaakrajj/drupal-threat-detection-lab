<?php
use Drupal\views\Entity\View;
$v = View::load('lectures');
$d = $v->get('display');
$done = 0;
foreach ($d as $id => $disp) {
  if (isset($disp['display_options']['fields']['field_video_link'])) {
    $d[$id]['display_options']['fields']['field_video_link']['empty'] = 'Recording coming soon';
    $d[$id]['display_options']['fields']['field_video_link']['hide_empty'] = FALSE;
    $done++;
  }
}
$v->set('display', $d)->save();
echo $done ? "Lectures list: empty-recording text set ($done display)\n" : "Lectures list has no video field (page note covers it)\n";
