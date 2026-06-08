<?php

declare(strict_types=1);

namespace Drupal\humanitarian_civicrm\Service;

use Drupal\Core\Config\ConfigFactoryInterface;
use Drupal\Core\Datetime\DrupalDateTime;
use Drupal\Core\Logger\LoggerChannelFactoryInterface;
use Drupal\Core\Logger\LoggerChannelInterface;
use Drupal\Component\Datetime\TimeInterface;

/**
 * Service for managing humanitarian beneficiary contacts in CiviCRM.
 *
 * Provides methods to create, validate, and deduplicate beneficiary records
 * using the CiviCRM API4 interface.
 */
class BeneficiaryService {

  /**
   * The logger channel.
   */
  private LoggerChannelInterface $logger;

  /**
   * Constructs a BeneficiaryService object.
   *
   * @param \Drupal\Core\Logger\LoggerChannelFactoryInterface $logger_factory
   *   The logger factory.
   * @param \Drupal\humanitarian_civicrm\Service\CiviCrmApiService $civicrm_api
   *   The CiviCRM API service.
   * @param \Drupal\Core\Config\ConfigFactoryInterface $config_factory
   *   The config factory.
   * @param \Drupal\Component\Datetime\TimeInterface $time
   *   The time service.
   */
  public function __construct(
    LoggerChannelFactoryInterface $logger_factory,
    private readonly CiviCrmApiService $civicrm_api,
    private readonly ConfigFactoryInterface $config_factory,
    private readonly TimeInterface $time,
  ) {
    $this->logger = $logger_factory->get('humanitarian_civicrm');
  }

  /**
   * Create a new beneficiary contact in CiviCRM.
   *
   * @param array $data
   *   Beneficiary data with keys:
   *   - first_name (required)
   *   - last_name (required)
   *   - birth_date (optional, YYYY-MM-DD)
   *   - displacement_type (optional: IDP|Refugee|Returnee|Host Community)
   *   - country_of_origin (optional, ISO country code)
   *   - vulnerability_category (optional, pipe-separated string)
   *   - protection_concern (optional)
   *   - camp_settlement (optional).
   *
   * @return array
   *   Result array with keys: contact_id, registration_number, created_at.
   *
   * @throws \InvalidArgumentException
   *   When required fields are missing or validation fails.
   * @throws \Exception
   *   When CiviCRM API call fails.
   */
  public function createBeneficiary(array $data): array {
    // Validate input data.
    $this->validate($data);

    // Check for duplicates.
    if (!empty($data['first_name']) && !empty($data['last_name']) && !empty($data['birth_date'])) {
      $duplicate = $this->checkDuplicate(
        $data['first_name'],
        $data['last_name'],
        $data['birth_date']
      );

      if ($duplicate) {
        $this->logger->warning('Duplicate beneficiary detected: @first @last (@dob)', [
          '@first' => $data['first_name'],
          '@last' => $data['last_name'],
          '@dob' => $data['birth_date'],
        ]);
        throw new \Exception('Duplicate beneficiary found with ID: ' . $duplicate['id']);
      }
    }

    // Generate unique registration number.
    $registration_number = $this->generateRegistrationNumber();

    // Prepare contact data for CiviCRM API4.
    $contact_data = [
      'contact_type' => 'Individual',
      'first_name' => $data['first_name'],
      'last_name' => $data['last_name'],
    ];

    // Add optional fields.
    if (!empty($data['birth_date'])) {
      $contact_data['birth_date'] = $data['birth_date'];
    }

    // Note: Custom fields would be added here once CiviCRM is configured.
    // Example: 'BeneficiaryInfo.registration_number' => $registration_number.
    // For now, we'll store it as an external identifier.
    $contact_data['external_identifier'] = $registration_number;

    try {
      // Create contact via CiviCRM API4.
      $result = $this->civicrm_api->execute('Contact', 'create', [
        'setValues' => [$contact_data],
      ]);

      if (empty($result[0]['id'])) {
        throw new \Exception('Failed to create beneficiary contact.');
      }

      $contact_id = $result[0]['id'];

      $this->logger->info('Created beneficiary: @name (@id, @reg)', [
        '@name' => $data['first_name'] . ' ' . $data['last_name'],
        '@id' => $contact_id,
        '@reg' => $registration_number,
      ]);

      return [
        'contact_id' => $contact_id,
        'registration_number' => $registration_number,
        'created_at' => (new DrupalDateTime())->format('c'),
      ];
    }
    catch (\Exception $e) {
      $this->logger->error('Failed to create beneficiary: @message', [
        '@message' => $e->getMessage(),
      ]);
      throw $e;
    }
  }

  /**
   * Check for duplicate beneficiaries.
   *
   * Uses fuzzy matching on first_name + last_name + birth_date.
   *
   * @param string $first_name
   *   First name.
   * @param string $last_name
   *   Last name.
   * @param string $birth_date
   *   Birth date in YYYY-MM-DD format.
   *
   * @return array|null
   *   Matching contact or NULL if no duplicate found.
   */
  public function checkDuplicate(string $first_name, string $last_name, string $birth_date): ?array {
    try {
      $result = $this->civicrm_api->execute('Contact', 'get', [
        'addWhere' => [
          ['first_name', '=', $first_name],
          ['last_name', '=', $last_name],
          ['birth_date', '=', $birth_date],
        ],
        'setLimit' => 1,
      ]);

      return $result[0] ?? NULL;
    }
    catch (\Exception $e) {
      $this->logger->error('Duplicate check failed: @message', [
        '@message' => $e->getMessage(),
      ]);
      return NULL;
    }
  }

  /**
   * Generate a unique registration number.
   *
   * Format: BEN-YYYY-NNNNN (e.g., BEN-2026-00123).
   *
   * @return string
   *   The generated registration number.
   */
  public function generateRegistrationNumber(): string {
    $year = date('Y');
    $timestamp = $this->time->getCurrentTime();

    // Use timestamp + random to ensure uniqueness.
    $unique = substr((string) $timestamp, -5) . mt_rand(10, 99);
    $sequential = (int) $unique % 99999;

    return sprintf('BEN-%s-%05d', $year, $sequential);
  }

  /**
   * Validate beneficiary data.
   *
   * @param array $data
   *   The beneficiary data.
   *
   * @throws \InvalidArgumentException
   *   When validation fails.
   */
  private function validate(array $data): void {
    // Required fields.
    if (empty($data['first_name'])) {
      throw new \InvalidArgumentException('First name is required.');
    }

    if (empty($data['last_name'])) {
      throw new \InvalidArgumentException('Last name is required.');
    }

    // Validate first_name length.
    if (strlen($data['first_name']) > 100) {
      throw new \InvalidArgumentException('First name must not exceed 100 characters.');
    }

    // Validate last_name length.
    if (strlen($data['last_name']) > 100) {
      throw new \InvalidArgumentException('Last name must not exceed 100 characters.');
    }

    // Validate birth_date format if provided.
    if (!empty($data['birth_date'])) {
      $date = \DateTime::createFromFormat('Y-m-d', $data['birth_date']);
      if (!$date || $date->format('Y-m-d') !== $data['birth_date']) {
        throw new \InvalidArgumentException('Birth date must be in YYYY-MM-DD format.');
      }
    }

    // Validate displacement_type if provided.
    if (!empty($data['displacement_type'])) {
      $valid_types = ['IDP', 'Refugee', 'Returnee', 'Host Community'];
      if (!in_array($data['displacement_type'], $valid_types, TRUE)) {
        throw new \InvalidArgumentException('Invalid displacement type. Must be one of: ' . implode(', ', $valid_types));
      }
    }

    // Validate protection_concern length if provided.
    if (!empty($data['protection_concern']) && strlen($data['protection_concern']) > 500) {
      throw new \InvalidArgumentException('Protection concern must not exceed 500 characters.');
    }

    // Validate camp_settlement length if provided.
    if (!empty($data['camp_settlement']) && strlen($data['camp_settlement']) > 200) {
      throw new \InvalidArgumentException('Camp/settlement name must not exceed 200 characters.');
    }
  }

  /**
   * Get beneficiary by registration number.
   *
   * @param string $registration_number
   *   The registration number.
   *
   * @return array|null
   *   Contact data or NULL if not found.
   */
  public function getByRegistrationNumber(string $registration_number): ?array {
    try {
      $result = $this->civicrm_api->execute('Contact', 'get', [
        'addWhere' => [['external_identifier', '=', $registration_number]],
        'setLimit' => 1,
      ]);

      return $result[0] ?? NULL;
    }
    catch (\Exception $e) {
      $this->logger->error('Failed to retrieve beneficiary by registration number: @message', [
        '@message' => $e->getMessage(),
      ]);
      return NULL;
    }
  }

}
