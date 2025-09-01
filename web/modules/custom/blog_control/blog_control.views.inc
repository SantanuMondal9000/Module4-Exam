<?php

/**
 * @file
 * This will controll view related block.
 */

use Drupal\views\ViewExecutable;
use Drupal\views\Plugin\views\query\QueryPluginBase;
use Drupal\views\Plugin\views\query\Sql;

/**
 * Implements hook_views_query_alter().
 */
function blog_control_views_query_alter(ViewExecutable $view, Sql $query) {
  if ($view->id() === 'related_blogs' && $view->current_display === 'block_1') {
    // $view->setCache(FALSE);
    // Get the current node.
    $route_match = \Drupal::routeMatch();
    $node = $route_match->getParameter('node');

    if ($node && $node->getType() === 'blogs') {
      $author_id = $node->getOwnerId();
      $current_nid = $node->id();

      $query->addWhere(0, 'node_field_data.uid', $author_id);

      // Exclude current blog.
      $query->addWhere(0, 'node_field_data.nid', $current_nid, '!=');

      // Sort by likes field (replace 'field_likes_value' with your field column name).
      $query->addOrderBy('node__field_blog_like', 'field_blog_like_value', 'DESC');
    }
  }
}
