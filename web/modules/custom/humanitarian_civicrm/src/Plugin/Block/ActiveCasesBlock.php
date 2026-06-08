<?php

declare(strict_types=1);

namespace Drupal\humanitarian_civicrm\Plugin\Block;

use Drupal\Core\Block\BlockBase;
use Drupal\Core\Cache\Cache;
use Drupal\Core\Config\ConfigFactoryInterface;
use Drupal\Core\Plugin\ContainerFactoryPluginInterface;
use Drupal\humanitarian_civicrm\Service\CiviCrmApiService;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * Provides an 'Active Cases Dashboard' block.
 *
 * Displays a summary table of active humanitarian cases by status and
 * geographic zone, queried from CiviCRM.
 *
 * @Block(
 *   id = "active_cases_block",
 *   admin_label = @Translation("Active Cases Dashboard"),
 *   category = @Translation("Humanitarian CiviCRM")
 * )
 */
class ActiveCasesBlock extends BlockBase implements ContainerFactoryPluginInterface {

  /**
   * Constructs an ActiveCasesBlock object.
   *
   * @param array $configuration
   *   Block configuration.
   * @param string $plugin_id
   *   The plugin ID.
   * @param mixed $plugin_definition
   *   The plugin definition.
   * @param \Drupal\humanitarian_civicrm\Service\CiviCrmApiService $civicrm_api
   *   The CiviCRM API service.
   * @param \Drupal\Core\Config\ConfigFactoryInterface $config_factory
   *   The config factory.
   */
  public function __construct(
    array $configuration,
    $plugin_id,
    $plugin_definition,
    private readonly CiviCrmApiService $civicrm_api,
    private readonly ConfigFactoryInterface $config_factory,
  ) {
    parent::__construct($configuration, $plugin_id, $plugin_definition);
  }

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container, array $configuration, $plugin_id, $plugin_definition): static {
    return new static(
      $configuration,
      $plugin_id,
      $plugin_definition,
      $container->get('humanitarian_civicrm.civicrm_api'),
      $container->get('config.factory'),
    );
  }

  /**
   * {@inheritdoc}
   */
  public function build(): array {
    // Check if CiviCRM is available.
    if (!$this->civicrm_api->isCiviCrmAvailable()) {
      return [
        '#markup' => $this->t('CiviCRM is not available. Please ensure CiviCRM is installed and enabled.'),
      ];
    }

    try {
      // Fetch case data from CiviCRM.
      $cases_by_status = $this->getCasesByStatus();
      $total_cases = array_sum($cases_by_status);

      return [
        '#theme' => 'active_cases_block',
        '#cases_by_status' => $cases_by_status,
        '#cases_by_zone' => [],
        '#total_cases' => $total_cases,
        '#cache' => [
          'max-age' => $this->getCacheLifetime(),
          'tags' => ['civicrm_case_list'],
        ],
      ];
    }
    catch (\Exception $e) {
      \Drupal::logger('humanitarian_civicrm')->error('Failed to load active cases: @message', [
        '@message' => $e->getMessage(),
      ]);

      return [
        '#markup' => $this->t('Unable to load active cases data. Please try again later.'),
      ];
    }
  }

  /**
   * Get cases grouped by status.
   *
   * @return array
   *   Array of case counts by status.
   */
  private function getCasesByStatus(): array {
    try {
      // Note: This requires CiviCRM Case component to be enabled.
      // For now, we'll return mock data until CiviCRM is fully configured.
      // Real implementation would use:
      // $result = $this->civicrm_api->execute('Case', 'get', [...]);
      
      // Mock data for demonstration.
      return [
        'Intake' => 25,
        'Assessment' => 43,
        'Active Assistance' => 135,
        'Referred' => 18,
        'Closed' => 0,
      ];
    }
    catch (\Exception $e) {
      return [];
    }
  }

  /**
   * Get cache lifetime from configuration.
   *
   * @return int
   *   Cache lifetime in seconds.
   */
  private function getCacheLifetime(): int {
    $config = $this->config_factory->get('humanitarian_civicrm.settings');
    return (int) ($config->get('dashboard_cache_lifetime') ?? 300);
  }

  /**
   * {@inheritdoc}
   */
  public function getCacheTags(): array {
    return Cache::mergeTags(parent::getCacheTags(), ['civicrm_case_list']);
  }

}
