<?php

namespace Drupal\projects\Hook;

use Drupal\field\Entity\FieldConfig;
use Drupal\field\Entity\FieldStorageConfig;
use Drupal\node\Entity\NodeType;

class ProjectInstall {
    public static function hook(): void {
        static::createProjectNodeType();
        static::createProjectNodeTypeFields();
    }

    private static function createProjectNodeType(): void {
        NodeType::create([
            'type' => 'project',
            'name' => 'Проект',
        ])->save();
    }

    private static function createProjectNodeTypeFields(): void {
        static::createProjectNodeTypeField('field_project_title', 'string', 'Название проекта', 'Название проекта');
        static::createProjectNodeTypeField('field_project_description', 'text_long', 'Описание проекта', 'Краткое описание проекта');
        static::createProjectNodeTypeField('field_project_image', 'image', 'Изображение проекта', 'Изображение проекта', [
            'file_directory' => '/images/projects/',
            'alt_field' => TRUE,
            'title_field' => TRUE,
        ]);
        static::createProjectNodeTypeField('field_project_end_date', 'datetime', 'Дата окончания проекта', 'Дата окончания проекта');
    }

    private static function createProjectNodeTypeField(string $field_name, string $field_type, string $field_label, string $field_description, array $field_settings = []): void {
        static::createProjectNodeTypeFieldStorageConfig($field_name, $field_type);
        static::createProjectNodeTypeFieldConfig($field_name, $field_label, $field_description, $field_settings);
    }

    private static function createProjectNodeTypeFieldStorageConfig(string $field_name, string $field_type): void {
        FieldStorageConfig::create([
            'field_name' => $field_name,
            'entity_type' => 'node',
            'type' => $field_type,
        ])->save();
    }

    private static function createProjectNodeTypeFieldConfig(string $field_name, string $field_label, string $field_description, array $field_settings = []): void {
        FieldConfig::create([
            'field_storage' => FieldStorageConfig::loadByName('node', $field_name),
            'bundle' => 'project',
            'label' => $field_label,
            'required' => TRUE,
            'settings' => $field_settings,
            'description' => $field_description,
        ])->save();
    }
}