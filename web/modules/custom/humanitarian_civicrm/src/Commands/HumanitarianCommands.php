<?php

declare(strict_types=1);

namespace Drupal\humanitarian_civicrm\Commands;

use Drupal\humanitarian_civicrm\Service\BeneficiaryService;
use Drush\Attributes as CLI;
use Drush\Commands\DrushCommands;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * Drush commands for Humanitarian CiviCRM module.
 */
final class HumanitarianCommands extends DrushCommands {

  /**
   * Constructs a HumanitarianCommands object.
   *
   * @param \Drupal\humanitarian_civicrm\Service\BeneficiaryService $beneficiary_service
   *   The beneficiary service.
   */
  public function __construct(
    private readonly BeneficiaryService $beneficiary_service,
  ) {
    parent::__construct();
  }

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container): static {
    return new static(
      $container->get('humanitarian_civicrm.beneficiary_service'),
    );
  }

  /**
   * Import beneficiaries from CSV file.
   *
   * Expected CSV columns: first_name, last_name, birth_date, displacement_type,
   * country_of_origin, vulnerability_category, protection_concern, camp_settlement.
   *
   * @param string $file
   *   Path to the CSV file to import.
   * @param array $options
   *   Command options.
   *
   * @return int
   *   Exit code.
   */
  #[CLI\Command(name: 'humanitarian:import-csv', aliases: ['hum:import'])]
  #[CLI\Argument(name: 'file', description: 'Path to CSV file')]
  #[CLI\Option(name: 'dry-run', description: 'Validate CSV without importing')]
  #[CLI\Option(name: 'skip-duplicates', description: 'Skip duplicate records instead of failing')]
  #[CLI\Usage(name: 'humanitarian:import-csv data/sample_beneficiaries.csv', description: 'Import beneficiaries from CSV')]
  #[CLI\Usage(name: 'humanitarian:import-csv data/sample.csv --dry-run', description: 'Validate CSV without importing')]
  public function importCsv(string $file, array $options = ['dry-run' => FALSE, 'skip-duplicates' => FALSE]): int {
    // Check if file exists.
    if (!file_exists($file)) {
      $this->logger()->error('File not found: ' . $file);
      return DrushCommands::EXIT_FAILURE;
    }

    // Open and parse CSV.
    $handle = fopen($file, 'r');
    if (!$handle) {
      $this->logger()->error('Failed to open file: ' . $file);
      return DrushCommands::EXIT_FAILURE;
    }

    // Read header row.
    $header = fgetcsv($handle);
    if (!$header) {
      $this->logger()->error('CSV file is empty or invalid.');
      fclose($handle);
      return DrushCommands::EXIT_FAILURE;
    }

    // Validate required columns.
    $required_columns = ['first_name', 'last_name'];
    $missing_columns = array_diff($required_columns, $header);
    if (!empty($missing_columns)) {
      $this->logger()->error('Missing required columns: ' . implode(', ', $missing_columns));
      fclose($handle);
      return DrushCommands::EXIT_FAILURE;
    }

    $this->logger()->notice('Starting CSV import from: ' . $file);
    if ($options['dry-run']) {
      $this->logger()->notice('DRY RUN MODE - No data will be imported.');
    }

    $stats = [
      'total' => 0,
      'imported' => 0,
      'skipped' => 0,
      'errors' => 0,
    ];

    $row_number = 1;

    // Process each row.
    while (($row = fgetcsv($handle)) !== FALSE) {
      $row_number++;
      $stats['total']++;

      // Combine header with row data.
      $data = array_combine($header, $row);

      // Skip empty rows.
      if (empty($data['first_name']) && empty($data['last_name'])) {
        $this->logger()->debug("Row {$row_number}: Skipping empty row.");
        $stats['skipped']++;
        continue;
      }

      // Validate row data.
      try {
        $this->validateRow($data, $row_number);
      }
      catch (\InvalidArgumentException $e) {
        $this->logger()->error("Row {$row_number}: {$e->getMessage()}");
        $stats['errors']++;
        continue;
      }

      // Skip import in dry-run mode.
      if ($options['dry-run']) {
        $this->logger()->success("Row {$row_number}: Valid - {$data['first_name']} {$data['last_name']}");
        $stats['imported']++;
        continue;
      }

      // Import beneficiary.
      try {
        $result = $this->beneficiary_service->createBeneficiary($data);
        $this->logger()->success("Row {$row_number}: Imported {$data['first_name']} {$data['last_name']} ({$result['registration_number']})");
        $stats['imported']++;
      }
      catch (\Exception $e) {
        if ($options['skip-duplicates'] && str_contains($e->getMessage(), 'Duplicate')) {
          $this->logger()->warning("Row {$row_number}: Skipped duplicate - {$data['first_name']} {$data['last_name']}");
          $stats['skipped']++;
        }
        else {
          $this->logger()->error("Row {$row_number}: Failed to import - {$e->getMessage()}");
          $stats['errors']++;
        }
      }
    }

    fclose($handle);

    // Print summary.
    $this->logger()->notice('');
    $this->logger()->notice('===== Import Summary =====');
    $this->logger()->notice("Total rows processed: {$stats['total']}");
    $this->logger()->notice("Successfully imported: {$stats['imported']}");
    $this->logger()->notice("Skipped: {$stats['skipped']}");
    $this->logger()->notice("Errors: {$stats['errors']}");
    $this->logger()->notice('==========================');

    return $stats['errors'] > 0 ? DrushCommands::EXIT_FAILURE : DrushCommands::EXIT_SUCCESS;
  }

  /**
   * Validate a CSV row.
   *
   * @param array $data
   *   Row data.
   * @param int $row_number
   *   Row number for error reporting.
   *
   * @throws \InvalidArgumentException
   *   When validation fails.
   */
  private function validateRow(array $data, int $row_number): void {
    // Required fields.
    if (empty($data['first_name'])) {
      throw new \InvalidArgumentException('First name is required.');
    }

    if (empty($data['last_name'])) {
      throw new \InvalidArgumentException('Last name is required.');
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
  }

}
