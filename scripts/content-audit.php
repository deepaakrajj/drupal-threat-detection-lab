<?php
/**
 * Content audit: lists content with missing fields and checks the Home counts.
 * Read-only. Run: ddev drush php:script /var/www/html/scripts/content-audit.php
 */
use Drupal\node\Entity\Node;

$issues = 0;
$check = function (string $type, array $fields) use (&$issues) {
  $nids = \Drupal::entityQuery('node')->condition('type', $type)->condition('status', 1)->accessCheck(FALSE)->execute();
  foreach (Node::loadMultiple($nids) as $n) {
    foreach ($fields as $f) {
      if (!$n->hasField($f)) { continue; }
      $empty = $n->get($f)->isEmpty();
      if (!$empty && $n->get($f)->getFieldDefinition()->getType() === 'image' && trim((string) $n->get($f)->alt) === '') {
        echo "  [$type] {$n->label()} (node {$n->id()}): $f has no alt text\n"; $issues++;
      }
      if ($empty) { echo "  [$type] {$n->label()} (node {$n->id()}): missing $f\n"; $issues++; }
    }
  }
  return count($nids);
};

echo "=== Missing fields ===\n";
$people = $check('person', ['field_role', 'field_institution', 'field_research_area', 'field_photo', 'field_body']);
$updates = $check('update', ['field_date', 'field_summary', 'field_body']);
$lectures = $check('lecture', ['field_date', 'field_summary', 'field_speaker']);
$norec = \Drupal::entityQuery('node')->condition('type', 'lecture')->condition('status', 1)->notExists('field_video_link')->accessCheck(FALSE)->count()->execute();
echo "  (info) Lectures without a recording yet: $norec, shown as 'not available yet'\n";
$areas = count(\Drupal::entityTypeManager()->getStorage('taxonomy_term')->loadByProperties(['vid' => 'research_area']));

echo "\n=== Counts (published) ===\n";
echo "  People: $people · Research areas: $areas · Updates: $updates · Lectures: $lectures\n";
$home = Node::load(1)->get('field_body')->value;
preg_match('/(\d+) researchers · (\d+) research areas · (\d+) lectures/u', $home, $m);
echo "  Home says: " . ($m ? "{$m[1]} researchers · {$m[2]} areas · {$m[3]} lectures" : "(line not found)") . "\n";
if ($m && ([$m[1], $m[2], $m[3]] != [$people, $areas, $lectures])) { echo "  MISMATCH: Home counts are out of date\n"; $issues++; }

echo "\nTotal issues: $issues\n";
