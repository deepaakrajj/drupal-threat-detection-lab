<?php
use Drupal\contact\Entity\ContactForm;
use Drupal\block\Entity\Block;
use Drupal\block_content\Entity\BlockContent;
use Drupal\node\Entity\Node;

// 1. Site-wide form, sent to a fake address (DDEV catches all mail locally).
$form = ContactForm::load('feedback') ?: ContactForm::create(['id' => 'feedback']);
$form->set('label', 'Contact');
$form->setRecipients(['contact@example.org']);
$form->setMessage('Thanks for your message. This is a practice site, so it goes to a local test inbox, not a real person.');
$form->setReply('');
$form->save();
\Drupal::configFactory()->getEditable('contact.settings')->set('default_form', 'feedback')->save();
user_role_grant_permissions('anonymous', ['access site-wide contact form']);
user_role_grant_permissions('authenticated', ['access site-wide contact form']);
echo "Contact form ready, visitors can use it\n";

// 2. Free /contact for the form: remove old alias, unpublish the old Contact page.
$aliases = \Drupal::entityTypeManager()->getStorage('path_alias')->loadByProperties(['alias' => '/contact']);
foreach ($aliases as $a) {
  $path = $a->getPath();
  $a->delete();
  echo "Removed alias /contact -> $path\n";
  if (preg_match('#^/node/(\d+)$#', $path, $m) && ($n = Node::load($m[1]))) {
    $n->setUnpublished()->save();
    echo "Old Contact page (node {$m[1]}) unpublished\n";
  }
}

// 3. Point the menu link at the form.
$links = \Drupal::entityTypeManager()->getStorage('menu_link_content')->loadByProperties(['menu_name' => 'main', 'title' => 'Contact']);
foreach ($links as $l) { $l->set('link', ['uri' => 'internal:/contact']); $l->save(); }
echo count($links) . " menu link(s) now point to /contact\n";

// 4. Info cards under the form.
$html = <<<'HTML'
<div class="contact-info">
  <div><p class="kicker">Visit</p><p>Desert Clean Energy Research Center<br>Tempe, Arizona<br><em>Fictional center, no real address.</em></p></div>
  <div><p class="kicker">Email</p><p><a href="mailto:contact@example.org">contact@example.org</a></p></div>
  <div><p class="kicker">Office hours</p><p>Monday to Friday<br>9:00 AM to 4:00 PM</p></div>
</div>
HTML;
$found = \Drupal::entityTypeManager()->getStorage('block_content')->loadByProperties(['info' => 'Contact info']);
$placed = \Drupal\block\Entity\Block::load('desert_energy_contact_info');
$wantUuid = $placed ? substr($placed->getPluginId(), strlen('block_content:')) : NULL;
$bc = $found ? reset($found) : BlockContent::create(['type' => 'basic', 'info' => 'Contact info'] + ($wantUuid ? ['uuid' => $wantUuid] : []));
$bc->set('body', ['value' => $html, 'format' => 'full_html']);
$bc->save();
if (!Block::load('desert_energy_contact_info')) {
  Block::create([
    'id' => 'desert_energy_contact_info',
    'theme' => 'desert_energy',
    'region' => 'content_below',
    'weight' => 0,
    'plugin' => 'block_content:' . $bc->uuid(),
    'settings' => ['id' => 'block_content:' . $bc->uuid(), 'label' => 'Contact info', 'label_display' => '0', 'provider' => 'block_content'],
    'visibility' => ['request_path' => ['id' => 'request_path', 'pages' => '/contact', 'negate' => FALSE]],
  ])->save();
}
echo "Contact info cards placed\n";
