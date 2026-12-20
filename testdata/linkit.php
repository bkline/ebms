
<?php

/**
 * Configure Linkit for CKEditor 5.
 */

$profile = \Drupal::entityTypeManager()
  ->getStorage('linkit_profile')
  ->load('ebms');

if (!$profile) {
  throw new \RuntimeException('The EBMS Linkit profile does not exist.');
}

if (!\Drupal\filter\Entity\FilterFormat::load('filtered_html')) {
  throw new \RuntimeException('The filtered_html text format does not exist.');
}

if (!\Drupal\editor\Entity\Editor::load('filtered_html')) {
  throw new \RuntimeException('The filtered_html editor configuration does not exist.');
}

// Enable the Linkit URL converter filter.
\Drupal::configFactory()
  ->getEditable('filter.format.filtered_html')
  ->set('filters.linkit', [
    'id' => 'linkit',
    'provider' => 'linkit',
    'status' => TRUE,
    'weight' => 0,
    'settings' => ['title' => TRUE],
  ])
  ->save();

// Select the EBMS profile for the CKEditor 5 Linkit plugin.
\Drupal::configFactory()
  ->getEditable('editor.editor.filtered_html')
  ->set('settings.plugins.linkit_extension.linkit_enabled', TRUE)
  ->set('settings.plugins.linkit_extension.linkit_profile', 'ebms')
  ->save();
drupal_flush_all_caches();
