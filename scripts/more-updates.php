<?php
use Drupal\node\Entity\Node;
use Drupal\node\Entity\NodeType;
use Drupal\file\Entity\File;
use Drupal\field\Entity\FieldStorageConfig;
use Drupal\Core\File\FileSystemInterface;
use Drupal\Core\File\FileExists;

// 1. Security: stop showing author username and post time on pages.
foreach (['update', 'lecture', 'person', 'page'] as $type) {
  if ($t = NodeType::load($type)) { $t->setDisplaySubmitted(FALSE); $t->save(); }
}
echo "Author and post-time line hidden on all content types\n";

// 2. Three more updates with images.
$fs = \Drupal::service('file_system');
$dir = 'public://updates';
$fs->prepareDirectory($dir, FileSystemInterface::CREATE_DIRECTORY | FileSystemInterface::MODIFY_PERMISSIONS);
$isDateOnly = FieldStorageConfig::loadByName('node', 'field_date')->getSetting('datetime_type') === 'date';
$users = \Drupal::entityTypeManager()->getStorage('user')->loadByProperties(['name' => 'editor1']);
$uid = $users ? reset($users)->id() : 1;

$items = [
  ['Heat chamber run starts on test electrolyzer', '2026-12-15',
   'The electrolysis group began a two-week run in a chamber set to summer desert temperatures.',
   'electrolysis.jpg', 'Gloved hand holding a glass beaker of clear water in a lab',
   '<p>The electrolysis group began a two-week test run in a heat chamber set to match summer desert temperatures. The team will track how steady the output stays as the chamber heats up each afternoon.</p><p>Results will be shared at a future lecture.</p>'],
  ['Storage group compares tank options', '2026-12-08',
   'The storage team started a side-by-side review of compressed gas and materials-based storage.',
   'storage.jpg', 'Two steel storage tanks against a dark wooden wall',
   '<p>The storage team started a side-by-side review of compressed gas tanks and materials-based storage for sites with large daily temperature swings.</p><p>The review will look at space, safety, and cost.</p>'],
  ['Solar field data now feeds the lab dashboard', '2026-12-01',
   'Live output from the test solar field now appears on the lab dashboard every five minutes.',
   'solar.jpg', 'Rows of solar panels across a flat desert under a clear sky',
   '<p>Live power output from the test solar field now appears on the lab dashboard every five minutes. The solar group will use it to match electrolyzer runs to real sunlight.</p>'],
];

$storage = \Drupal::entityTypeManager()->getStorage('node');
foreach ($items as [$title, $date, $summary, $img, $alt, $body]) {
  if ($storage->loadByProperties(['type' => 'update', 'title' => $title])) { echo "Exists: $title\n"; continue; }
  $uri = $fs->copy('/var/www/html/web/themes/custom/desert_energy/images/' . $img, "$dir/$img", FileExists::Replace);
  $file = File::create(['uri' => $uri, 'status' => 1, 'uid' => $uid]);
  $file->save();
  Node::create([
    'type' => 'update',
    'title' => $title,
    'uid' => $uid,
    'status' => 1,
    'field_date' => $isDateOnly ? $date : $date . 'T12:00:00',
    'field_summary' => $summary,
    'field_body' => ['value' => $body, 'format' => 'basic_html'],
    'field_image' => ['target_id' => $file->id(), 'alt' => $alt],
  ])->save();
  echo "Created: $title\n";
}
