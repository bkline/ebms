<?php

$entity_type_manager = \Drupal::entityTypeManager();
$role_storage = $entity_type_manager->getStorage('user_role');
$action_storage = $entity_type_manager->getStorage('action');

$roles = $role_storage->loadMultiple();

// Determine which roles are delegatable.
$permissions = [];
foreach ($roles as $role) {
  $permissions = array_merge($permissions, $role->getPermissions());
}

$assign_all = in_array('assign all roles', $permissions, TRUE);

foreach ($roles as $rid => $role) {
  if (in_array($rid, ['anonymous', 'authenticated'], TRUE)) {
    continue;
  }

  if (
    !$assign_all
    && !in_array(sprintf('assign %s role', $rid), $permissions, TRUE)
  ) {
    continue;
  }

  foreach ([
    'user_add_role_action' => 'Add',
    'user_remove_role_action' => 'Remove',
  ] as $plugin => $operation) {
    $id = $plugin . '.' . $rid;

    if ($action_storage->load($id)) {
      continue;
    }

    $label = \Drupal::translation()->translate(
      $operation . ' the @label role ' .
      ($operation === 'Add' ? 'to' : 'from') .
      ' the selected users',
      ['@label' => $role->label()]
    );

    $action_storage->create([
      'id' => $id,
      'type' => 'user',
      'label' => $label,
      'configuration' => ['rid' => $rid],
      'plugin' => $plugin,
    ])->save();
  }
}
