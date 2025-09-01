<?php

namespace Drupal\blog_control\Form;

use Drupal\Core\Form\ConfigFormBase;
use Drupal\Core\Form\FormStateInterface;

/**
 * This class will store the condition details of the api.
 */
class BlogApiSettingsForm extends ConfigFormBase {

  /**
   * {@inheritdoc}
   */
  protected function getEditableConfigNames() {
    return ['blog_api.settings'];
  }

  /**
   * {@inheritdoc}
   */
  public function getFormId() {
    return 'blog_api_settings_form';
  }

  /**
   * {@inheritdoc}
   */
  public function buildForm(array $form, FormStateInterface $form_state) {
    $config = $this->config('blog_api.settings');

    $form['date_from'] = [
      '#type' => 'date',
      '#title' => $this->t('Start Date'),
      '#default_value' => $config->get('date_from'),
    ];

    $form['date_to'] = [
      '#type' => 'date',
      '#title' => $this->t('End Date'),
      '#default_value' => $config->get('date_to'),
    ];

    $form['authors'] = [
      '#type' => 'entity_autocomplete',
      '#title' => $this->t('Authors'),
      '#target_type' => 'user',
      '#tags' => TRUE,
      '#default_value' => [],
      '#description' => $this->t('Select specific authors to filter.'),
    ];

    $form['tags'] = [
      '#type' => 'entity_autocomplete',
      '#title' => $this->t('Tags'),
      '#target_type' => 'taxonomy_term',
      '#tags' => TRUE,
      '#default_value' => [],
      '#description' => $this->t('Select specific tags to filter.'),
    ];

    return parent::buildForm($form, $form_state);
  }

  /**
   * {@inheritdoc}
   */
  public function submitForm(array &$form, FormStateInterface $form_state) {
    $this->config('blog_api.settings')
      ->set('date_from', $form_state->getValue('date_from'))
      ->set('date_to', $form_state->getValue('date_to'))
      ->set('authors', $form_state->getValue('authors'))
      ->set('tags', $form_state->getValue('tags'))
      ->save();

    parent::submitForm($form, $form_state);
  }

}
