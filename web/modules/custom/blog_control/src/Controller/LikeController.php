<?php

namespace Drupal\blog_control\Controller;

use Drupal\Core\Controller\ControllerBase;
use Drupal\node\Entity\Node;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;

/**
 * This class will control the like of the blog.
 */
class LikeController extends ControllerBase {

  /**
   * This function will invrement the like of the blogs.
   */
  public function likeBlog(Request $request) {
    $nid = (int) ($request->request->get('nid'));
    if (!$nid) {
      return new JsonResponse([
        'status' => 'error',
        'message' => 'Missing nid.',
      ], 400);
    }
    $node = Node::load($nid);
    if ($node && $node->bundle() === 'blogs') {
      $likes = (int) $node->get('field_blog_like')->value;
      $node->set('field_blog_like', $likes + 1);
      $node->save();
      return new JsonResponse(['status' => 'success', 'likes' => $likes + 1]);
    }
    return new JsonResponse(['status' => 'error'], 400);
  }

}
