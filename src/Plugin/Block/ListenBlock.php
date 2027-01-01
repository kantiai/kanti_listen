<?php

declare(strict_types=1);

namespace Drupal\kanti_listen\Plugin\Block;

use Drupal\Core\Block\Attribute\Block;
use Drupal\Core\Block\BlockBase;
use Drupal\Core\Extension\ModuleExtensionList;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Plugin\ContainerFactoryPluginInterface;
use Drupal\Core\StringTranslation\TranslatableMarkup;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * A button that reads the page aloud in the visitor's browser.
 */
#[Block(
  id: 'kanti_listen',
  admin_label: new TranslatableMarkup('Listen button (Kanti)'),
  category: new TranslatableMarkup('Accessibility'),
)]
final class ListenBlock extends BlockBase implements ContainerFactoryPluginInterface {

  public function __construct(array $configuration, $plugin_id, $plugin_definition, private readonly ModuleExtensionList $modules) {
    parent::__construct($configuration, $plugin_id, $plugin_definition);
  }

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container, array $configuration, $plugin_id, $plugin_definition): self {
    return new self($configuration, $plugin_id, $plugin_definition, $container->get('extension.list.module'));
  }

  /**
   * {@inheritdoc}
   */
  public function defaultConfiguration(): array {
    return ['label_display' => FALSE, 'button' => 'Listen to this page', 'selector' => 'article, main'];
  }

  /**
   * {@inheritdoc}
   */
  public function blockForm($form, FormStateInterface $form_state): array {
    $form['button'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Text on the button'),
      '#default_value' => $this->configuration['button'],
      '#required' => TRUE,
    ];
    $form['selector'] = [
      '#type' => 'textfield',
      '#title' => $this->t('What is read'),
      '#description' => $this->t('A CSS selector. The first match around the button, or else on the page, is read. Menus, forms and code are left out.'),
      '#default_value' => $this->configuration['selector'],
      '#required' => TRUE,
    ];
    return $form;
  }

  /**
   * {@inheritdoc}
   */
  public function blockSubmit($form, FormStateInterface $form_state): void {
    $this->configuration['button'] = $form_state->getValue('button');
    $this->configuration['selector'] = $form_state->getValue('selector');
  }

  /**
   * {@inheritdoc}
   */
  public function build(): array {
    $files = base_path() . $this->modules->getPath('kanti_listen') . '/js/';
    $data = [
      'wasm' => $files . 'kanti.wasm?v=1.0.5',
      'worker' => $files . 'worker.js?v=1.0.5',
      'selector' => $this->configuration['selector'],
      'skip' => 'form.user-login-form ~ *, #user-login-form ~ *, .node__meta, .node__submitted, .breadcrumb, .tabs, .links, .comments, .comment-wrapper',
      'pause' => $this->t('Pause'),
      'resume' => $this->t('Continue'),
      'loading' => $this->t('Getting the voice ready'),
      'playing' => $this->t('Reading'),
      'paused' => $this->t('Paused'),
      'finished' => $this->t('Finished'),
      'empty' => $this->t('There is no text to read here.'),
      'failed' => $this->t('The voice could not start in this browser.'),
    ];
    $attributes = ['class' => ['kanti-listen-player']];
    foreach ($data as $name => $value) {
      $attributes["data-kanti-$name"] = $value;
    }
    return [
      '#type' => 'container',
      '#attributes' => $attributes,
      '#attached' => ['library' => ['kanti_listen/player']],
      'play' => [
        '#type' => 'html_tag',
        '#tag' => 'button',
        '#value' => $this->configuration['button'],
        '#attributes' => ['type' => 'button', 'class' => ['kanti-listen-btn'], 'data-kanti-play' => TRUE],
      ],
      'stop' => [
        '#type' => 'html_tag',
        '#tag' => 'button',
        '#value' => $this->t('Stop'),
        '#attributes' => [
          'type' => 'button',
          'class' => ['kanti-listen-btn', 'kanti-listen-stop'],
          'data-kanti-stop' => TRUE,
          'hidden' => TRUE,
        ],
      ],
      'status' => [
        '#type' => 'html_tag',
        '#tag' => 'span',
        '#attributes' => ['class' => ['kanti-listen-status'], 'data-kanti-status' => TRUE, 'role' => 'status'],
      ],
    ];
  }

}
