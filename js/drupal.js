// Blocks can arrive after the page has loaded (BigPipe, Ajax).
Drupal.behaviors.kantiListen = { attach: () => window.kantiListen && window.kantiListen() };
