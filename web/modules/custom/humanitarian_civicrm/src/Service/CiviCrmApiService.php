<?php

declare(strict_types=1);

namespace Drupal\humanitarian_civicrm\Service;

use Drupal\Core\Logger\LoggerChannelFactoryInterface;
use Drupal\Core\Logger\LoggerChannelInterface;

/**
 * Service wrapper for CiviCRM API4 calls.
 *
 * Provides a centralized interface for executing CiviCRM API4 queries
 * with error handling and logging.
 */
class CiviCrmApiService {

  /**
   * The logger channel.
   */
  private LoggerChannelInterface $logger;

  /**
   * Constructs a CiviCrmApiService object.
   *
   * @param \Drupal\Core\Logger\LoggerChannelFactoryInterface $logger_factory
   *   The logger factory.
   */
  public function __construct(LoggerChannelFactoryInterface $logger_factory) {
    $this->logger = $logger_factory->get('humanitarian_civicrm');
  }

  /**
   * Execute a CiviCRM API4 query.
   *
   * @param string $entity
   *   The CiviCRM entity (e.g., 'Contact', 'Case', 'Activity').
   * @param string $action
   *   The API action (e.g., 'get', 'create', 'update', 'delete').
   * @param array $params
   *   Query parameters (where conditions, values, etc.).
   *
   * @return array
   *   The API result array.
   *
   * @throws \Exception
   *   When CiviCRM is not available or API call fails.
   */
  public function execute(string $entity, string $action, array $params = []): array {
    // Check if CiviCRM is bootstrapped.
    if (!function_exists('civicrm_initialize')) {
      $this->logger->error('CiviCRM is not available. Ensure CiviCRM module is installed and enabled.');
      throw new \Exception('CiviCRM is not available.');
    }

    // Initialize CiviCRM.
    civicrm_initialize();

    try {
      // Build the API4 class name dynamically.
      $class = "\\Civi\\Api4\\{$entity}";

      if (!class_exists($class)) {
        throw new \Exception("CiviCRM API4 entity '{$entity}' does not exist.");
      }

      // Execute the API call.
      $query = $class::{$action}();

      // Apply parameters.
      foreach ($params as $method => $args) {
        if (method_exists($query, $method)) {
          if (is_array($args) && !empty($args)) {
            foreach ($args as $arg) {
              if (is_array($arg)) {
                $query->$method(...$arg);
              }
              else {
                $query->$method($arg);
              }
            }
          }
          else {
            $query->$method($args);
          }
        }
      }

      // Execute and return results.
      $result = $query->execute();

      $this->logger->info('CiviCRM API4 call successful: @entity.@action', [
        '@entity' => $entity,
        '@action' => $action,
      ]);

      return $result->getArrayCopy();
    }
    catch (\Exception $e) {
      $this->logger->error('CiviCRM API4 call failed: @entity.@action - @message', [
        '@entity' => $entity,
        '@action' => $action,
        '@message' => $e->getMessage(),
      ]);
      throw $e;
    }
  }

  /**
   * Get a single contact by ID.
   *
   * @param int $contact_id
   *   The contact ID.
   *
   * @return array|null
   *   Contact data or NULL if not found.
   */
  public function getContact(int $contact_id): ?array {
    try {
      $result = $this->execute('Contact', 'get', [
        'addWhere' => [['id', '=', $contact_id]],
        'setLimit' => 1,
      ]);

      return $result[0] ?? NULL;
    }
    catch (\Exception $e) {
      return NULL;
    }
  }

  /**
   * Check if CiviCRM is available and initialized.
   *
   * @return bool
   *   TRUE if CiviCRM is available, FALSE otherwise.
   */
  public function isCiviCrmAvailable(): bool {
    return function_exists('civicrm_initialize');
  }

}
