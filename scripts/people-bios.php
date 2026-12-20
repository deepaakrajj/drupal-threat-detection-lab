<?php
use Drupal\node\Entity\Node;

$nids = \Drupal::entityQuery('node')->condition('type', 'person')->accessCheck(FALSE)->execute();
$done = 0; $skipped = 0;
foreach (Node::loadMultiple($nids) as $n) {
  $current = trim(strip_tags((string) ($n->get('field_body')->value ?? '')));
  if ($current !== '') { $skipped++; continue; }

  $name = $n->getTitle();
  $role = trim((string) $n->get('field_role')->value) ?: 'Team member';
  $inst = trim((string) $n->get('field_institution')->value);
  $area = $n->get('field_research_area')->entity ? $n->get('field_research_area')->entity->label() : 'clean hydrogen';

  $plain = preg_replace('/^Dr\.?\s+/i', '', $name);
  $email = strtolower(trim(preg_replace('/[^a-z]+/i', '.', $plain), '.')) . '@example.org';

  $html = '<p><strong>' . htmlspecialchars($role) . '</strong>'
    . ($inst ? ', ' . htmlspecialchars($inst) : '') . '</p>'
    . '<p>' . htmlspecialchars($name) . ' works in the center\'s ' . htmlspecialchars($area)
    . ' group, helping plan experiments, share results with the team, and present at the lecture series.</p>'
    . '<p>Email: <a href="mailto:' . $email . '">' . $email . '</a></p>'
    . '<p><em>This profile is fictional and was created for a practice website.</em></p>';

  $n->set('field_body', ['value' => $html, 'format' => 'basic_html']);
  $n->save();
  echo "Bio added: $name ($area)\n";
  $done++;
}
echo "Done: $done added, $skipped already had a bio\n";
