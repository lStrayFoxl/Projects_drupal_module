<?php

namespace Drupal\projects\Controller;

use Drupal;
use Drupal\Core\Controller\ControllerBase;
use Drupal\node\Entity\Node;
use Symfony\Component\HttpFoundation\JsonResponse;

class ProjectsApiController extends ControllerBase {
    public function getProjects(): JsonResponse {
        $query = Drupal::entityQuery('node')
            ->accessCheck(TRUE)
            ->condition('status', 1)
            ->condition('type', 'project')
            ->sort('created', 'DESC');

        $nids = $query->execute();

        $nodes = Node::loadMultiple($nids);

        $projects = [];
        foreach ($nodes as $node) {
            $image_url = '';
            if (!$node->get('field_project_image')->isEmpty()) {
                $image_file = $node->get('field_project_image')->entity;
                $image_url = str_replace('public://', '', $image_file->getFileUri());
            }

            $projects[] = [
                'id' => $node->id(),
                'title' => $node->get('field_project_title')->value,
                'description' => strip_tags($node->get('field_project_description')->value ?? ''),
                'image_url' => '/sites/default/files/' . $image_url,
                'end_date' => Date('d-m-Y H:i:s', strtotime($node->get('field_project_end_date')->value ?? '')),
            ];
        }

        return new JsonResponse($projects);
    }
}