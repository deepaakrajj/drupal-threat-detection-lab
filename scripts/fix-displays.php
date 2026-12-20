<?php
$repo = \Drupal::service('entity_display.repository');
foreach (['update', 'lecture'] as $bundle) {
  $d = $repo->getViewDisplay('node', $bundle, 'default');
  if ($c = $d->getComponent('field_date')) {
    $c['type'] = 'datetime_custom';
    $c['settings'] = ['date_format' => 'F j, Y', 'timezone_override' => ''];
    $d->setComponent('field_date', $c);
    echo "$bundle: date shows without time\n";
  }
  if ($bundle === 'lecture' && ($s = $d->getComponent('field_speaker'))) {
    $s['label'] = 'inline';
    $d->setComponent('field_speaker', $s);
    echo "lecture: Speaker label inline\n";
  }
  $d->save();
}
