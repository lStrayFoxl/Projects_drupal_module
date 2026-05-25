<?php
namespace Drupal\projects\Plugin\Block;

use Drupal;
use Drupal\Core\Block\BlockBase;
use Drupal\node\Entity\Node;

/**
 * Provides a 'RecentProjectsBlock' block.
 *
 * @Block(
 *   id = "block_recent_projects",
 *   admin_label = @Translation("Последние проекты"),
 *   category = @Translation("Custom")
 * )
 */
class RecentProjectsBlock extends BlockBase {
    /**
     * @inheritDoc
     */
    public function build(): array {
        $query = Drupal::entityQuery('node')
            ->accessCheck(TRUE)
            ->condition('status', 1)
            ->condition('type', 'project')
            ->sort('field_project_end_date', 'DESC')
            ->range(0, 3);

        $nids = $query->execute();

        // Если проектов нет, возвращаем пустой массив.
        if (empty($nids)) {
            return [];
        }

        $nodes = Node::loadMultiple($nids);

        $items = [];
        foreach ($nodes as $node) {
            $image_url = '';
            if (!$node->get('field_project_image')->isEmpty()) {
                $image_file = $node->get('field_project_image')->entity;
                $image_url = str_replace('public://', '', $image_file->getFileUri());
            }

            $items[] = [
                'title' => $node->get('field_project_title')->value,
                'description' => strip_tags($node->get('field_project_description')->value ?? ''),
                'image_url' => '/sites/default/files/' . $image_url,
                'end_date' => Date('d-m-Y H:i:s', strtotime($node->get('field_project_end_date')->value ?? '')),
            ];
        }

        return [
            '#theme' => 'block_recent_projects',
            '#items' => $items,
            '#cache' => [
                'max-age' => 0,
            ],
        ];
    }
}