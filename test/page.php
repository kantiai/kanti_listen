<?php
// One article, and the block above the text. Run with drush php:script.
use Drupal\block\Entity\Block;
use Drupal\node\Entity\Node;

if (!\Drupal\node\Entity\NodeType::load('article')) {
  \Drupal\node\Entity\NodeType::create(['type' => 'article', 'name' => 'Article'])->save();
}
$body = '<p>Your tea is ready.<br>The <em>cup</em> is hot.</p><pre>do not read this code</pre><ul><li>First point.</li><li>Second point.</li></ul>';
$node = Node::create(['type' => 'article', 'title' => 'Two cups of tea.', 'status' => 1]);
if ($node->hasField('body')) {
  $node->set('body', ['value' => $body, 'format' => 'full_html']);
}
$node->save();
$theme = \Drupal::config('system.theme')->get('default');
Block::create(['id' => 'listen', 'plugin' => 'kanti_listen', 'theme' => $theme, 'region' => 'content', 'weight' => -50,
  'settings' => ['id' => 'kanti_listen', 'label' => 'Listen', 'label_display' => '0', 'provider' => 'kanti_listen', 'button' => 'Listen to this page', 'selector' => 'article, main']])->save();
print "$theme, node " . $node->id() . "\n";
