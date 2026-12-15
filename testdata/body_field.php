<?php

// Fill in the gaps left by
// https://www.drupal.org/project/drupal/issues/3587118

require(__DIR__ . '/console-log.php');

use Drupal\Core\Entity\Entity\EntityFormDisplay;
use Drupal\Core\Entity\Entity\EntityViewDisplay;
use Drupal\field\Entity\FieldConfig;
use Drupal\field\Entity\FieldStorageConfig;
use Drupal\node\Entity\NodeType;

// Verify prerequisites.
if (!NodeType::load('page')) {
  throw new RuntimeException('The page content type does not exist.');
}

foreach (['text', 'path'] as $module) {
  if (!\Drupal::moduleHandler()->moduleExists($module)) {
    throw new RuntimeException("Required module '$module' is not enabled.");
  }
}

// Create or verify the body field storage.
$storage = FieldStorageConfig::loadByName('node', 'body');

if ($storage) {
  if ($storage->getType() !== 'text_long') {
    throw new RuntimeException(
      'The existing node.body field storage is not text_long.'
    );
  }
}
else {
  $storage = FieldStorageConfig::create([
    'field_name' => 'body',
    'entity_type' => 'node',
    'type' => 'text_long',
    'module' => 'text',
    'cardinality' => 1,
    'translatable' => TRUE,
    'persist_with_no_fields' => TRUE,
  ]);
  $storage->save();
}

// Create or update the body field attachment.
$field = FieldConfig::loadByName('node', 'page', 'body');

if ($field) {
  if ($field->getType() !== 'text_long') {
    throw new RuntimeException(
      'The existing node.page.body field is not text_long.'
    );
  }
}
else {
  $field = FieldConfig::create([
    'entity_type' => 'node',
    'bundle' => 'page',
    'field_name' => 'body',
    'label' => 'Body',
    'required' => FALSE,
    'translatable' => TRUE,
    'settings' => [
      'allowed_formats' => [],
    ],
  ]);
  $field->save();
}

// Create or update the default view display.
$view_display = EntityViewDisplay::load('node.page.default')
  ?? EntityViewDisplay::create([
    'id' => 'node.page.default',
    'targetEntityType' => 'node',
    'bundle' => 'page',
    'mode' => 'default',
    'status' => TRUE,
  ]);

$view_display
  ->setComponent('body', [
    'type' => 'text_default',
    'label' => 'hidden',
    'settings' => [],
    'third_party_settings' => [],
    'weight' => 1,
    'region' => 'content',
  ])
  ->setComponent('links', [
    'weight' => 101,
    'region' => 'content',
  ])
  ->save();

// Create or update the default form display.
$form_display = EntityFormDisplay::load('node.page.default')
  ?? EntityFormDisplay::create([
    'id' => 'node.page.default',
    'targetEntityType' => 'node',
    'bundle' => 'page',
    'mode' => 'default',
    'status' => TRUE,
  ]);

$form_display
  ->setComponent('body', [
    'type' => 'text_textarea',
    'weight' => 1,
    'region' => 'content',
    'settings' => [
      'rows' => 5,
      'placeholder' => '',
    ],
    'third_party_settings' => [],
  ])
  ->setComponent('created', [
    'type' => 'datetime_timestamp',
    'weight' => 10,
    'region' => 'content',
    'settings' => [],
    'third_party_settings' => [],
  ])
  ->setComponent('path', [
    'type' => 'path',
    'weight' => 30,
    'region' => 'content',
    'settings' => [],
    'third_party_settings' => [],
  ])
  ->setComponent('promote', [
    'type' => 'boolean_checkbox',
    'weight' => 15,
    'region' => 'content',
    'settings' => [
      'display_label' => TRUE,
    ],
    'third_party_settings' => [],
  ])
  ->setComponent('status', [
    'type' => 'boolean_checkbox',
    'weight' => 120,
    'region' => 'content',
    'settings' => [
      'display_label' => TRUE,
    ],
    'third_party_settings' => [],
  ])
  ->setComponent('sticky', [
    'type' => 'boolean_checkbox',
    'weight' => 16,
    'region' => 'content',
    'settings' => [
      'display_label' => TRUE,
    ],
    'third_party_settings' => [],
  ])
  ->setComponent('title', [
    'type' => 'string_textfield',
    'weight' => -5,
    'region' => 'content',
    'settings' => [
      'size' => 60,
      'placeholder' => '',
    ],
    'third_party_settings' => [],
  ])
  ->setComponent('uid', [
    'type' => 'entity_reference_autocomplete',
    'weight' => 5,
    'region' => 'content',
    'settings' => [
      'match_operator' => 'CONTAINS',
      'match_limit' => 10,
      'size' => 60,
      'placeholder' => '',
    ],
    'third_party_settings' => [],
  ])
  ->save();
$type = NodeType::load('page');
$type->set('display_submitted', FALSE);
$type->save();
log_success("Page body field and display configuration installed.");
