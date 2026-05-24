<?php

namespace Drupal\projects\Hook;

use Drupal\field\Entity\FieldConfig;
use Drupal\field\Entity\FieldStorageConfig;
use Drupal\node\Entity\NodeType;

class ProjectUninstall {
    const FIELDS = [
        'field_project_title',
        'field_project_description',
        'field_project_image',
        'field_project_end_date'
    ];

    public static function hook(): void {
        foreach (static::FIELDS as $field_name) {
            $field_config = FieldConfig::loadByName('node', 'project', $field_name);
            if ($field_config) {
                $field_config->delete();
            }

            $field_storage = FieldStorageConfig::loadByName('node', $field_name);
            if ($field_storage) {
                $field_storage->delete();
            }
        }

        $type = NodeType::load('project');
        if ($type) {
            $type->delete();
        }
    }
}