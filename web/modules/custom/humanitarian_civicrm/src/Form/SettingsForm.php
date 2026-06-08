<?php

declare(strict_types=1);

namespace Drupal\humanitarian_civicrm\Form;

use Drupal\Core\Form\ConfigFormBase;
use Drupal\Core\Form\FormStateInterface;

/**
 * Configuration form for Humanitarian CiviCRM settings.
 */
class SettingsForm extends ConfigFormBase {

  /**
   * {@inheritdoc}
   */
  public function getFormId(): string {
    return 'humanitarian_civicrm_settings';
  }

  /**
   * {@inheritdoc}
   */
  protected function getEditableConfigNames(): array {
    return ['humanitarian_civicrm.settings'];
  }

  /**
   * {@inheritdoc}
   */
  public function buildForm(array $form, FormStateInterface $form_state): array {
    $config = $this->config('humanitarian_civicrm.settings');

    $form['api_settings'] = [
      '#type' => 'details',
      '#title' => $this->t('API Settings'),
      '#open' => TRUE,
    ];

    $form['api_settings']['api_key'] = [
      '#type' => 'textfield',
      '#title' => $this->t('API Key'),
      '#description' => $this->t('The API key for authenticating REST API requests. For better security, use the Key module to store this value.'),
      '#default_value' => $config->get('api_key'),
      '#required' => FALSE,
      '#maxlength' => 255,
    ];

    $form['api_settings']['api_key_notice'] = [
      '#type' => 'markup',
      '#markup' => '<div class="messages messages--warning">' .
        $this->t('<strong>Security Notice:</strong> For production use, store the API key using the <a href="@key_module">Key module</a> instead of plain text configuration.', [
          '@key_module' => 'https://www.drupal.org/project/key',
        ]) .
        '</div>',
    ];

    $form['dashboard_settings'] = [
      '#type' => 'details',
      '#title' => $this->t('Dashboard Settings'),
      '#open' => FALSE,
    ];

    $form['dashboard_settings']['dashboard_cache_lifetime'] = [
      '#type' => 'number',
      '#title' => $this->t('Dashboard Cache Lifetime'),
      '#description' => $this->t('How long (in seconds) to cache dashboard data. Set to 0 to disable caching.'),
      '#default_value' => $config->get('dashboard_cache_lifetime') ?? 300,
      '#min' => 0,
      '#max' => 3600,
    ];

    return parent::buildForm($form, $form_state);
  }

  /**
   * {@inheritdoc}
   */
  public function submitForm(array &$form, FormStateInterface $form_state): void {
    $this->config('humanitarian_civicrm.settings')
      ->set('api_key', $form_state->getValue('api_key'))
      ->set('dashboard_cache_lifetime', $form_state->getValue('dashboard_cache_lifetime'))
      ->save();

    parent::submitForm($form, $form_state);
  }

}
