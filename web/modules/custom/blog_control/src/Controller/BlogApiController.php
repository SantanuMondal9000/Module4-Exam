<?php

namespace Drupal\blog_control\Controller;

use Drupal\Core\Controller\ControllerBase;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Drupal\Core\Config\ConfigFactoryInterface;
use Drupal\node\Entity\Node;
use Drupal\Core\Entity\EntityTypeManagerInterface;

/**
 * Returns JSON response of blogs.
 */
class BlogApiController extends ControllerBase {

  /**
   * The configuration factory service.
   *
   * @var \Drupal\Core\Config\ConfigFactoryInterface
   */
  protected $configFactory;

  /**
   * The entity type manager.
   *
   * @var \Drupal\Core\Entity\EntityTypeManagerInterface
   */
  protected $entityTypeManager;

  public function __construct(ConfigFactoryInterface $configFactory, EntityTypeManagerInterface $entity_type_manager) {
    $this->configFactory = $configFactory;
    $this->entityTypeManager = $entity_type_manager;
  }

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container) {
    return new static(
      $container->get('config.factory'),
      $container->get('entity_type.manager'),
    );
  }

  /**
   * This funtion will set the api accordin to the condition.
   */
  public function listBlogs() {
    $config = $this->configFactory->get('blog_api.settings');

    $query = $this->entityTypeManager
      ->getStorage('node')
      ->getQuery()
      ->accessCheck(TRUE)
      ->condition('status', 1)
      ->condition('type', 'blogs');

    if ($config->get('date_from') && $config->get('date_to')) {
      $query->condition('created', strtotime($config->get('date_from')), '>=');
      $query->condition('created', strtotime($config->get('date_to')), '<=');
    }

    if ($authors = $config->get('authors')) {
      $author_ids = array_column($authors, 'target_id');
      if (!empty($author_ids)) {
        $query->condition('uid', $author_ids, 'IN');
      }
    }

    if ($tags = $config->get('tags')) {
  // Extract target_id values
      $tag_ids = array_column($tags, 'target_id');

      if (!empty($tag_ids)) {
        $query->condition('field_blog_tags.target_id', $tag_ids, 'IN');
      }
    }

    $nids = $query->execute();
    $nodes = Node::loadMultiple($nids);
    $data = [];
    foreach ($nodes as $node) {
      $tags = [];
      foreach ($node->get('field_blog_tags')->referencedEntities() as $term) {
        $tags[] = $term->label();
      }

      $data[] = [
        'title' => $node->getTitle(),
        'body' => $node->get('body')->value,
        'published_date' => date('Y-m-d H:i:s', $node->getCreatedTime()),
        'author' => $node->getOwner()->getDisplayName(),
        'tags' => $tags,
      ];
    }

    return new JsonResponse($data);
  }

}
