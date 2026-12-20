<?php
use Drupal\node\Entity\Node;
use Drupal\filter\Entity\FilterFormat;

if (!FilterFormat::load('full_html')) { echo "ERROR: full_html format missing\n"; return; }

$html = <<<'HTML'
<section class="hero" aria-labelledby="hero-title">
  <div class="hero__bg" aria-hidden="true">
    <span class="bubble"></span><span class="bubble bubble--h2"></span><span class="bubble"></span>
    <span class="bubble bubble--h2"></span><span class="bubble"></span><span class="bubble bubble--h2"></span>
    <span class="bubble"></span><span class="bubble bubble--h2"></span><span class="bubble"></span>
    <span class="bubble bubble--h2"></span><span class="bubble"></span><span class="bubble"></span>
  </div>
  <div class="hero__content">
    <p class="kicker">Desert Clean Energy Research Center</p>
    <h1 id="hero-title">Clean hydrogen, built for the desert.</h1>
    <p class="hero-lead">Sun, water, and research, turned into fuel for a cleaner grid.</p>
    <div class="hero-actions">
      <a class="btn btn--primary" href="/research">Explore research</a>
      <a class="btn btn--secondary" href="/people">Meet the team</a>
    </div>
    <p class="hero-note">Fictional practice site. Not affiliated with ASU.</p>
  </div>
  <button type="button" class="hero__pause">Pause animation</button>
</section>

<section class="mission" aria-label="Our mission">
  <div class="mission__frame reveal">
    <span class="corner corner--tl" aria-hidden="true"></span><span class="corner corner--tr" aria-hidden="true"></span>
    <span class="corner corner--bl" aria-hidden="true"></span><span class="corner corner--br" aria-hidden="true"></span>
    <p class="mission__text">We study how to make clean hydrogen from desert sun and water, and how to store it, move it, and pay for it.</p>
  </div>
  <div class="hud">
    <div><div class="hud__line" aria-hidden="true"></div><p class="hud__count">11 researchers · 4 research areas · 5 lectures</p></div>
    <div class="hud__bars" aria-hidden="true"><i></i><i></i><i></i><i></i><i></i></div>
  </div>
</section>

<h2 class="banner">Research areas</h2>

<section class="panel panel--electrolysis" aria-labelledby="area-1">
  <div class="panel__bg" aria-hidden="true"></div>
  <div class="panel__card reveal">
    <p class="kicker">Research area 01</p>
    <h2 id="area-1">Electrolysis</h2>
    <p>Electrolysis uses electricity to split water into hydrogen and oxygen. Our team tests catalysts and membranes that could make electrolyzers cheaper and longer lasting.</p>
    <a class="btn btn--primary" href="/research/electrolysis">Learn more<span class="visually-hidden"> about electrolysis</span></a>
  </div>
</section>

<section class="panel panel--solar panel--right" aria-labelledby="area-2">
  <div class="panel__bg" aria-hidden="true"></div>
  <div class="panel__card reveal">
    <p class="kicker">Research area 02</p>
    <h2 id="area-2">Solar Integration</h2>
    <p>Desert sun is strong, but it rises and falls every day. We study how solar power and electrolyzers can run together as sunlight changes.</p>
    <a class="btn btn--primary" href="/research/solar-integration">Learn more<span class="visually-hidden"> about solar integration</span></a>
  </div>
</section>

<section class="panel panel--storage" aria-labelledby="area-3">
  <div class="panel__bg" aria-hidden="true"></div>
  <div class="panel__card reveal">
    <p class="kicker">Research area 03</p>
    <h2 id="area-3">Hydrogen Storage</h2>
    <p>Hydrogen is light and hard to hold. We compare tanks, materials, and underground options for keeping it safe until it is needed.</p>
    <a class="btn btn--primary" href="/research/hydrogen-storage">Learn more<span class="visually-hidden"> about hydrogen storage</span></a>
  </div>
</section>

<section class="panel panel--policy panel--right" aria-labelledby="area-4">
  <div class="panel__bg" aria-hidden="true"></div>
  <div class="panel__card reveal">
    <p class="kicker">Research area 04</p>
    <h2 id="area-4">Policy and Economics</h2>
    <p>A new fuel needs clear rules and honest costs. We track incentives, prices, and grid needs so decisions rest on evidence.</p>
    <a class="btn btn--primary" href="/research/policy-economics">Learn more<span class="visually-hidden"> about policy and economics</span></a>
  </div>
</section>

<section class="cta-band" aria-labelledby="cta-title">
  <div class="reveal">
    <p class="kicker">Get to know us</p>
    <h2 id="cta-title">Meet the people behind the work</h2>
    <div class="hero-actions">
      <a class="btn btn--primary" href="/people">Our team</a>
      <a class="btn btn--secondary" href="/lectures">Lecture series</a>
    </div>
  </div>
</section>
HTML;

$node = Node::load(1);
$node->set('field_body', ['value' => $html, 'format' => 'full_html']);
$node->save();
echo "Home updated: " . $node->getTitle() . "\n";
