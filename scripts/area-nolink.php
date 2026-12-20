<?php
$d = \Drupal::service('entity_display.repository')->getViewDisplay('node', 'person', 'default');
if ($c = $d->getComponent('field_research_area')) {
  $c['type'] = 'entity_reference_label';
  $c['settings'] = ['link' => FALSE];
  $d->setComponent('field_research_area', $c)->save();
  echo "Person pages: research area is plain text\n";
}
