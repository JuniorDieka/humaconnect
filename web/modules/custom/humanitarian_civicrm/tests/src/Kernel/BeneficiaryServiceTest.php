<?php

declare(strict_types=1);

namespace Drupal\Tests\humanitarian_civicrm\Kernel;

use Drupal\KernelTests\KernelTestBase;
use Drupal\humanitarian_civicrm\Service\BeneficiaryService;

/**
 * Tests the BeneficiaryService.
 *
 * @group humanitarian_civicrm
 */
class BeneficiaryServiceTest extends KernelTestBase {

  /**
   * {@inheritdoc}
   */
  protected static $modules = ['humanitarian_civicrm', 'key'];

  /**
   * The beneficiary service.
   *
   * @var \Drupal\humanitarian_civicrm\Service\BeneficiaryService
   */
  protected BeneficiaryService $beneficiaryService;

  /**
   * {@inheritdoc}
   */
  protected function setUp(): void {
    parent::setUp();

    $this->installConfig(['humanitarian_civicrm']);
    $this->beneficiaryService = $this->container->get('humanitarian_civicrm.beneficiary_service');
  }

  /**
   * Test registration number generation.
   */
  public function testRegistrationNumberGeneration(): void {
    $reg_number = $this->beneficiaryService->generateRegistrationNumber();

    // Check format: BEN-YYYY-NNNNN.
    $this->assertMatchesRegularExpression('/^BEN-\d{4}-\d{5}$/', $reg_number);

    // Check year is current year.
    $current_year = date('Y');
    $this->assertStringContainsString("BEN-{$current_year}-", $reg_number);
  }

  /**
   * Test registration number uniqueness.
   */
  public function testRegistrationNumberUniqueness(): void {
    $numbers = [];

    for ($i = 0; $i < 10; $i++) {
      $numbers[] = $this->beneficiaryService->generateRegistrationNumber();
      // Small delay to ensure different timestamps.
      usleep(1000);
    }

    // All numbers should be unique.
    $unique_numbers = array_unique($numbers);
    $this->assertCount(10, $unique_numbers, 'All registration numbers should be unique.');
  }

  /**
   * Test validation of required fields.
   */
  public function testValidationRequiredFields(): void {
    $this->expectException(\InvalidArgumentException::class);
    $this->expectExceptionMessage('First name is required.');

    // Missing first_name should throw exception.
    $this->beneficiaryService->createBeneficiary([
      'last_name' => 'Test',
    ]);
  }

  /**
   * Test validation of birth date format.
   */
  public function testValidationBirthDateFormat(): void {
    $this->expectException(\InvalidArgumentException::class);
    $this->expectExceptionMessage('Birth date must be in YYYY-MM-DD format.');

    $this->beneficiaryService->createBeneficiary([
      'first_name' => 'Jean',
      'last_name' => 'Test',
      'birth_date' => '15-03-1985',
    ]);
  }

  /**
   * Test validation of displacement type.
   */
  public function testValidationDisplacementType(): void {
    $this->expectException(\InvalidArgumentException::class);
    $this->expectExceptionMessage('Invalid displacement type');

    $this->beneficiaryService->createBeneficiary([
      'first_name' => 'Jean',
      'last_name' => 'Test',
      'displacement_type' => 'InvalidType',
    ]);
  }

}
