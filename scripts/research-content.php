<?php
use Drupal\node\Entity\Node;

$S = [
  'elec'   => ['U.S. Department of Energy, "Hydrogen Production: Electrolysis," updated Oct. 13, 2026', 'https://www.energy.gov/cmei/fuels/hydrogen-production-electrolysis'],
  'store'  => ['U.S. Department of Energy, "Hydrogen Storage," updated Oct. 13, 2026', 'https://www.energy.gov/cmei/fuels/hydrogen-storage'],
  'solar'  => ['Frontiers in Energy Research, "Integration of concentrated solar power with solid oxide electrolysis for green hydrogen production: a comprehensive review," Jan. 2, 2026', 'https://www.frontiersin.org/journals/energy-research/articles/10.3389/fenrg.2025.1698593/full'],
  'shot'   => ['U.S. Department of Energy, "Hydrogen Shot: An Introduction," June 22, 2021', 'https://www.energy.gov/cmei/fuels/articles/hydrogen-shot-introduction'],
  'iea'    => ['International Energy Agency, "Global Hydrogen Review 2026: Executive Summary," June 18, 2026', 'https://www.iea.org/reports/global-hydrogen-review-2026/executive-summary'],
  'crs'    => ['Congressional Research Service, "The Section 45V Clean Hydrogen Production Credit" (IF12602), updated Mar. 30, 2026', 'https://www.congress.gov/crs-product/IF12602'],
];
$sources = function (array $keys) use ($S) {
  $h = '<div class="sources" id="sources"><h2>Sources</h2><ol>';
  foreach ($keys as $k) { $h .= '<li>' . htmlspecialchars($S[$k][0]) . '. <a href="' . $S[$k][1] . '">' . $S[$k][1] . '</a></li>'; }
  return $h . '</ol></div>';
};
$c = fn($n) => '<a class="cite" href="#sources">[' . $n . ']</a>';
$note = '<p class="fiction-note"><em>The center and its people are fictional. The background facts on this page come from the public sources listed below.</em></p>';

$areas = [
  'Electrolysis' =>
    '<p>Electrolysis uses electricity to split water into hydrogen and oxygen inside a device called an electrolyzer ' . $c(1) . '.</p>'
    . '<h2>Four main types</h2><ul>'
    . '<li><strong>PEM (proton exchange membrane):</strong> a solid polymer membrane carries hydrogen ions; runs at fairly low temperatures ' . $c(1) . '.</li>'
    . '<li><strong>Alkaline:</strong> a liquid alkaline electrolyte carries hydroxide ions ' . $c(1) . '.</li>'
    . '<li><strong>AEM (anion exchange membrane):</strong> a solid polymer membrane carries hydroxide ions; can run at low temperatures ' . $c(1) . '.</li>'
    . '<li><strong>Solid oxide:</strong> a ceramic electrolyte works with steam at about 650 to 850 °C; the added heat lowers the electricity needed ' . $c(1) . '.</li></ul>'
    . '<h2>Why the power source matters</h2><p>Most of the emissions from electrolysis come from the electricity it uses. Power from wind, solar, or nuclear gives much cleaner hydrogen than a carbon-heavy grid ' . $c(1) . '.</p>'
    . '<h2>What our group studies</h2><p>Our electrolysis group tests catalysts and membranes that could make electrolyzers cheaper and longer lasting in desert heat.</p>'
    . $note . $sources(['elec']),

  'Hydrogen Storage' =>
    '<p>Hydrogen holds a lot of energy for its weight, but at normal temperature and pressure it is very thin. Storing a useful amount takes a lot of space unless it is compressed, cooled, or held in another material ' . $c(1) . '.</p>'
    . '<h2>Main ways to store it</h2><ul>'
    . '<li><strong>Compressed gas:</strong> high-pressure tanks, commonly about 350 to 700 bar ' . $c(1) . '.</li>'
    . '<li><strong>Cold or cryo-compressed:</strong> compressed and cooled, so more fits in the same space ' . $c(1) . '.</li>'
    . '<li><strong>Liquid hydrogen:</strong> cooled until it turns liquid, at about −252.8 °C at normal pressure ' . $c(1) . '.</li>'
    . '<li><strong>Underground:</strong> large amounts in suitable rock formations such as salt caverns ' . $c(1) . '.</li>'
    . '<li><strong>Materials-based:</strong> metal hydrides, adsorbents, and chemical carriers hold hydrogen and release it later ' . $c(1) . '.</li></ul>'
    . '<h2>What our group studies</h2><p>Our storage group compares these options for sites with high daytime heat and large daily temperature swings.</p>'
    . $note . $sources(['store']),

  'Solar Integration' =>
    '<p>Sunlight changes through the day and with the weather, so the energy and heat available to an electrolyzer is not steady ' . $c(1) . '.</p>'
    . '<h2>Why that is a problem</h2><p>High-temperature solid oxide electrolyzers work best at steady, high temperatures. Unsteady solar input makes those temperatures harder to hold and can add thermal stress that shortens equipment life ' . $c(1) . '.</p>'
    . '<h2>Ideas to fix it</h2><ul>'
    . '<li>Thermal energy storage to smooth out the solar supply ' . $c(1) . '.</li>'
    . '<li>Better heat transfer and materials that handle high temperatures ' . $c(1) . '.</li>'
    . '<li>Pilot-scale tests under real sunlight, not just lab conditions ' . $c(1) . '.</li></ul>'
    . '<h2>What our group studies</h2><p>Our solar group models how electrolyzers and solar fields can run together as sunlight rises and falls.</p>'
    . $note . $sources(['solar']),

  'Policy and Economics' =>
    '<h2>The cost goal</h2><p>In June 2021 the U.S. Department of Energy set the Hydrogen Shot goal: clean hydrogen at $1 per kilogram within one decade, about an 80% cost cut ' . $c(1) . '.</p>'
    . '<h2>Where the world stands</h2><p>Global hydrogen demand passed 100 million tonnes in 2025, but low-emissions hydrogen reached only almost 1 million tonnes, just under 1% of the total. It is expected to pass 1% for the first time in 2026 ' . $c(2) . '. Uncertain demand, high costs, slow policy action, and missing infrastructure are holding growth back ' . $c(2) . '.</p>'
    . '<h2>U.S. tax credit (45V)</h2><ul>'
    . '<li>Pays producers per kilogram of qualifying clean hydrogen; cleaner hydrogen (lower lifecycle emissions) earns more ' . $c(3) . '.</li>'
    . '<li>The top rate in 2025 was $3.185 per kilogram for producers meeting wage and apprenticeship rules, adjusted each year for inflation ' . $c(3) . '.</li>'
    . '<li>Facilities must begin construction before January 1, 2028 (the earlier cutoff was 2033), and can claim credits for 10 years after starting operation ' . $c(3) . '.</li></ul>'
    . '<h2>What our group studies</h2><p>Our policy group tracks incentives, prices, and grid needs so decisions rest on evidence.</p>'
    . $note . $sources(['shot', 'iea', 'crs']),
];

$storage = \Drupal::entityTypeManager()->getStorage('taxonomy_term');
foreach ($areas as $name => $html) {
  $t = $storage->loadByProperties(['name' => $name]);
  if (!$t) { echo "WARNING: $name not found\n"; continue; }
  $t = reset($t);
  $t->set('description', ['value' => $html, 'format' => 'full_html']);
  $t->save();
  echo "Written: $name\n";
}

// Research overview page.
$path = \Drupal::service('path_alias.manager')->getPathByAlias('/research');
if (preg_match('#^/node/(\d+)$#', $path, $m) && ($n = Node::load($m[1]))) {
  $html = '<p class="lead">Our center studies clean hydrogen in four connected areas: how to make it, how to power it with desert sun, how to store it, and what it costs.</p>'
    . '<h2>Our four research areas</h2><div class="tiles">'
    . '<a class="tile" href="/research/electrolysis"><h3>Electrolysis</h3><p>Splitting water with electricity. Four main electrolyzer types.</p></a>'
    . '<a class="tile" href="/research/solar-integration"><h3>Solar Integration</h3><p>Running electrolyzers on sunlight that changes all day.</p></a>'
    . '<a class="tile" href="/research/hydrogen-storage"><h3>Hydrogen Storage</h3><p>Tanks, liquid, underground, and materials.</p></a>'
    . '<a class="tile" href="/research/policy-economics"><h3>Policy and Economics</h3><p>The $1/kg goal, global progress, and the 45V credit.</p></a>'
    . '</div>'
    . '<h2>Key numbers</h2><ul>'
    . '<li>$1 per kilogram: the U.S. clean hydrogen cost goal, set in 2021 for within a decade ' . $c(1) . '.</li>'
    . '<li>Almost 1 million tonnes: low-emissions hydrogen made worldwide in 2025, out of more than 100 million tonnes of demand ' . $c(2) . '.</li>'
    . '<li>$3.185 per kilogram: the top U.S. 45V credit in 2025 ' . $c(3) . '.</li></ul>'
    . $note . $sources(['shot', 'iea', 'crs']);
  $n->set('field_body', ['value' => $html, 'format' => 'full_html']);
  $n->save();
  echo "Written: Research overview (node {$m[1]})\n";
} else {
  echo "WARNING: /research page not found\n";
}

// Single-source pages: drop per-line markers, say it once in the note.
foreach (['Electrolysis', 'Hydrogen Storage', 'Solar Integration'] as $name) {
  $t = $storage->loadByProperties(['name' => $name]);
  if (!$t) { continue; }
  $t = reset($t);
  $html = $t->get('description')->value;
  $html = str_replace(' <a class="cite" href="#sources">[1]</a>', '', $html);
  $html = str_replace('come from the public sources listed below', 'come from the public source listed below', $html);
  $t->set('description', ['value' => $html, 'format' => 'full_html']);
  $t->save();
  echo "Markers removed: $name\n";
}

// Multi-source pages: show short source names instead of numbers.
$labels = ['[1]' => '(DOE, 2021)', '[2]' => '(IEA, 2026)', '[3]' => '(CRS, 2026)'];
$swap = function ($html) use ($labels) {
  foreach ($labels as $num => $label) {
    $html = str_replace('<a class="cite" href="#sources">' . $num . '</a>', '<span class="cite-src">' . $label . '</span>', $html);
  }
  return $html;
};
$t = $storage->loadByProperties(['name' => 'Policy and Economics']);
if ($t) { $t = reset($t); $t->set('description', ['value' => $swap($t->get('description')->value), 'format' => 'full_html'])->save(); echo "Source names: Policy and Economics\n"; }
$path = \Drupal::service('path_alias.manager')->getPathByAlias('/research');
if (preg_match('#^/node/(\d+)$#', $path, $m) && ($n = \Drupal\node\Entity\Node::load($m[1]))) {
  $n->set('field_body', ['value' => $swap($n->get('field_body')->value), 'format' => 'full_html'])->save();
  echo "Source names: Research overview\n";
}
