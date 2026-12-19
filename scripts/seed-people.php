<?php
// Adds fictional people with initials avatars. Safe to run again.
use Drupal\node\Entity\Node;
use Drupal\Core\File\FileSystemInterface;
use Drupal\Core\File\FileExists;

$people = [
  ['Dr. Lena Okafor', 'LO', 'Center Director', 'Electrolysis', 'Leads the center\'s work on low-cost electrolyzers. Her group tests how desert heat and dust affect equipment over time.'],
  ['Marco Reyes', 'MR', 'PhD Student', 'Electrolysis', 'Studies catalyst materials that use less platinum. He runs the lab\'s long-duration test bench.'],
  ['Dr. Priya Natarajan', 'PN', 'Associate Professor', 'Hydrogen Storage', 'Researches solid materials that hold hydrogen at low pressure. She teaches a graduate course on energy storage.'],
  ['Sam Whitfield', 'SW', 'Research Engineer', 'Hydrogen Storage', 'Designs and maintains the center\'s storage test rigs. He writes the lab\'s safety procedures.'],
  ['Dr. Hana Kobayashi', 'HK', 'Assistant Professor', 'Solar Integration', 'Models how solar panels and electrolyzers work together through the day. Her work focuses on cloudy-day performance.'],
  ['Diego Alvarez', 'DA', 'Master\'s Student', 'Solar Integration', 'Collects field data from the center\'s rooftop solar array. He builds dashboards for the team.'],
  ['Dr. Grace Mensah', 'GM', 'Research Scientist', 'Policy and Economics', 'Compares the cost of hydrogen made in different ways. She writes short policy briefs for public readers.'],
  ['Owen Fletcher', 'OF', 'Undergraduate Researcher', 'Policy and Economics', 'Tracks state and federal rules that affect hydrogen projects. He maintains the center\'s policy database.'],
];
$colors = [
  'Electrolysis' => [31, 95, 139],
  'Hydrogen Storage' => [46, 107, 63],
  'Solar Integration' => [154, 91, 0],
  'Policy and Economics' => [107, 62, 142],
];

$fs = \Drupal::service('file_system');
$dir = 'public://avatars';
$fs->prepareDirectory($dir, FileSystemInterface::CREATE_DIRECTORY);
$font = '/usr/share/fonts/truetype/dejavu/DejaVuSans-Bold.ttf';
$terms = \Drupal::entityTypeManager()->getStorage('taxonomy_term');
$nodes = \Drupal::entityTypeManager()->getStorage('node');

foreach ($people as [$name, $ini, $role, $area, $bio]) {
  $im = imagecreatetruecolor(400, 400);
  [$r, $g, $b] = $colors[$area];
  imagefilledrectangle($im, 0, 0, 400, 400, imagecolorallocate($im, $r, $g, $b));
  $white = imagecolorallocate($im, 255, 255, 255);
  if (function_exists('imagettftext') && file_exists($font)) {
    $box = imagettfbbox(140, 0, $font, $ini);
    $w = $box[2] - $box[0];
    $h = $box[1] - $box[7];
    imagettftext($im, 140, 0, (int) ((400 - $w) / 2 - $box[0]), (int) ((400 + $h) / 2 - $box[1]), $white, $font, $ini);
  }
  else {
    $s = imagecreatetruecolor(20, 16);
    imagefilledrectangle($s, 0, 0, 20, 16, imagecolorallocate($s, $r, $g, $b));
    imagestring($s, 5, 1, 0, $ini, imagecolorallocate($s, 255, 255, 255));
    imagecopyresized($im, $s, 40, 72, 0, 0, 320, 256, 20, 16);
  }
  ob_start();
  imagepng($im);
  $data = ob_get_clean();
  $slug = strtolower(preg_replace('/[^a-z]+/i', '-', $name));
  $file = \Drupal::service('file.repository')->writeData($data, "$dir/$slug.png", FileExists::Replace);
  $photo = ['target_id' => $file->id(), 'alt' => "Placeholder avatar with the initials $ini"];

  $tid = array_key_first($terms->loadByProperties(['name' => $area, 'vid' => 'research_area']));
  $found = $nodes->loadByProperties(['title' => $name, 'type' => 'person']);
  $node = $found ? reset($found) : Node::create(['type' => 'person', 'title' => $name]);
  $node->set('field_role', $role);
  $node->set('field_institution', 'Saguaro Valley University');
  $node->set('field_research_area', $tid);
  $node->set('field_photo', $photo);
  if ($node->hasField('field_body')) {
    $node->set('field_body', ['value' => "<p>$bio</p>", 'format' => 'basic_html']);
  }
  $node->setPublished();
  $node->save();
  echo ($found ? 'Updated' : 'Added') . ": $name ($area)\n";
}
