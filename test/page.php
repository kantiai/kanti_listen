<?php
// php page.php WEB_ROOT: turns the module on, writes one article and places the block above it.
use Drupal\block\Entity\Block;
use Drupal\Core\DrupalKernel;
use Drupal\node\Entity\Node;
use Symfony\Component\HttpFoundation\Request;

chdir($argv[1]);
$autoload = require $argv[1] . '/autoload.php';
$request = Request::create('http://127.0.0.1:8080/');
$kernel = DrupalKernel::createFromRequest($request, $autoload, 'prod');
$kernel->boot();
$kernel->preHandle($request);
print 'Drupal ' . \Drupal::VERSION . "\n";
\Drupal::service('module_installer')->install(['kanti_listen']);

if (!\Drupal\node\Entity\NodeType::load('article')) {
  \Drupal\node\Entity\NodeType::create(['type' => 'article', 'name' => 'Article'])->save();
}
// Drupal 12 starts without a text field on this type.
if (!array_filter(\Drupal::service('entity_field.manager')->getFieldDefinitions('node', 'article'), fn ($f) => in_array($f->getType(), ['text_with_summary', 'text_long']))) {
  \Drupal::service('module_installer')->install(['text']);
  \Drupal\field\Entity\FieldStorageConfig::create(['field_name' => 'field_text', 'entity_type' => 'node', 'type' => 'text_long'])->save();
  \Drupal\field\Entity\FieldConfig::create(['field_name' => 'field_text', 'entity_type' => 'node', 'bundle' => 'article', 'label' => 'Text'])->save();
  \Drupal::service('entity_display.repository')->getViewDisplay('node', 'article')->setComponent('field_text', ['label' => 'hidden', 'type' => 'text_default'])->save();
}
$body = '<p>Your tea is ready.<br>The <em>cup</em> is hot.</p><pre>do not read this code</pre><ul><li>First point.</li><li>Second point.</li></ul>';
$node = Node::create(['type' => 'article', 'title' => 'Two cups of tea.', 'status' => 1]);
foreach ($node->getFieldDefinitions() as $name => $field) {
  if (in_array($field->getType(), ['text_with_summary', 'text_long'])) {
    $node->set($name, ['value' => $body, 'format' => 'full_html']);
    print "the text is in $name\n";
    break;
  }
}
$node->save();
$theme = \Drupal::config('system.theme')->get('default');
Block::create(['id' => 'listen', 'plugin' => 'kanti_listen', 'theme' => $theme, 'region' => 'content', 'weight' => -50,
  'settings' => ['id' => 'kanti_listen', 'label' => 'Listen', 'label_display' => '0', 'provider' => 'kanti_listen', 'button' => 'Listen to this page', 'selector' => 'article, main']])->save();
print "$theme, node " . $node->id() . "\n";
