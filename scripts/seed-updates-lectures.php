<?php
// Adds fictional updates and lectures. Safe to run again.
use Drupal\node\Entity\Node;

$nodes = \Drupal::entityTypeManager()->getStorage('node');

function upsert($nodes, $type, $title) {
  $found = $nodes->loadByProperties(['title' => $title, 'type' => $type]);
  return [$found ? reset($found) : Node::create(['type' => $type, 'title' => $title]), (bool) $found];
}

$updates = [
  ['2026-12-10', 'New long-duration electrolyzer test bench opens',
   'The electrolysis team can now run equipment for weeks at a time in desert-like heat.',
   '<p>The center has opened a new test bench for running electrolyzers over long periods. The room can hold steady high temperatures, so the team can see how equipment ages in conditions like a Phoenix summer.</p><p>PhD student Marco Reyes, who set up the bench, said the first test will run for 30 days. The team will check how fast performance drops and which parts wear out first.</p><p>Results will be shared in a future update.</p>'],
  ['2026-11-18', 'Students present hydrogen storage posters',
   'Four student teams shared early storage results at a campus poster session.',
   '<p>Students from the hydrogen storage group presented four posters at the fall research poster session. Topics included safe handling of storage tanks and early tests of solid storage materials.</p><p>Research engineer Sam Whitfield helped the teams prepare. Visitors asked most about how storage materials behave in heat.</p><p>Poster files are available on request through the Contact page.</p>'],
  ['2026-10-29', 'Public lecture series announced for 2027',
   'The center will host monthly talks on clean hydrogen, open to everyone.',
   '<p>Starting in January 2027, the center will host a free monthly lecture series. Each talk explains one part of clean hydrogen in plain language, followed by questions from the audience.</p><p>Recordings will be posted on the Lectures page with captions. The first talk covers how electrolysis works.</p><p>See the Lectures page for dates and speakers.</p>'],
  ['2026-10-08', 'New policy brief on hydrogen and water use',
   'A short brief explains how much water hydrogen production needs and why it matters in the desert.',
   '<p>Research scientist Dr. Grace Mensah has published a short brief on water use in hydrogen production. Making hydrogen by electrolysis uses water, which is a key concern in dry regions like Arizona.</p><p>The brief compares water sources, such as treated wastewater, and lists questions that planners should ask before building new projects.</p><p>The brief is written for public readers and takes about ten minutes to read.</p>'],
];

foreach ($updates as [$date, $title, $summary, $body]) {
  [$node, $found] = upsert($nodes, 'update', $title);
  $node->set('field_date', $date);
  $node->set('field_summary', $summary);
  $node->set('field_body', ['value' => $body, 'format' => 'basic_html']);
  $node->setPublished();
  $node->save();
  echo ($found ? 'Updated' : 'Added') . " update: $title\n";
}

$lectures = [
  ['2027-02-18', 'Storing hydrogen safely', 'Dr. Priya Natarajan',
   'An overview of tanks, pipes and solid materials for storing hydrogen, and the safety rules behind them.', NULL],
  ['2027-01-21', 'How electrolysis works', 'Dr. Lena Okafor',
   'A plain-language walk through splitting water into hydrogen and oxygen, and why the cost of electricity matters.', NULL],
  ['2026-11-12', 'Solar power for hydrogen: a pilot talk', 'Dr. Hana Kobayashi',
   'A short pilot talk on matching solar output to electrolyzer demand through the day. Recording is a sample link only.',
   ['uri' => 'https://example.com/lectures/solar-hydrogen-pilot', 'title' => 'Watch the recording of Solar power for hydrogen (sample link)']],
];

foreach ($lectures as [$date, $title, $speaker, $summary, $video]) {
  [$node, $found] = upsert($nodes, 'lecture', $title);
  $node->set('field_date', $date);
  $node->set('field_speaker', $speaker);
  $node->set('field_summary', $summary);
  $node->set('field_video_link', $video ?: []);
  $node->setPublished();
  $node->save();
  echo ($found ? 'Updated' : 'Added') . " lecture: $title\n";
}
