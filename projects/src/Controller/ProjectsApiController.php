<?php

namespace Drupal\projects\Controller;

use Drupal\Core\Controller\ControllerBase;
use Drupal\node\Entity\Node;
use Symfony\Component\HttpFoundation\JsonResponse;

class ProjectsApiController extends ControllerBase {
    public function getProjects(): JsonResponse {
        $query = \Drupal::entityQuery('node')
            ->accessCheck(TRUE)
            ->condition('status', 1)
            ->condition('type', 'project')
            ->sort('created', 'DESC');

        $nids = $query->execute();

        $nodes = Node::loadMultiple($nids);

        $projects = [];
        foreach ($nodes as $node) {
            $projects[] = [
                'id' => $node->id(),
                'title' => $node->get('field_project_title')->value,
                'description' => $node->get('field_project_description')->value,
                'image_url' => $node->get('field_project_image')->entity->getFileUri(),
                'end_date' => $node->get('field_project_end_date')->value,
            ];
        }

        return new JsonResponse($projects);
    }
}