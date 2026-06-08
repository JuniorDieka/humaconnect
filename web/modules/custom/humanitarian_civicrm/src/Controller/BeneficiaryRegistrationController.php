<?php

declare(strict_types=1);

namespace Drupal\humanitarian_civicrm\Controller;

use Drupal\Core\Access\AccessResult;
use Drupal\Core\Access\AccessResultInterface;
use Drupal\Core\Controller\ControllerBase;
use Drupal\Core\Session\AccountInterface;
use Drupal\humanitarian_civicrm\Service\BeneficiaryService;
use Drupal\key\KeyRepositoryInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * REST API controller for beneficiary registration.
 *
 * Provides a POST endpoint at /api/v1/beneficiary/register for mobile
 * field teams to submit beneficiary registrations with API key authentication.
 */
class BeneficiaryRegistrationController extends ControllerBase {

  /**
   * Constructs a BeneficiaryRegistrationController object.
   *
   * @param \Drupal\humanitarian_civicrm\Service\BeneficiaryService $beneficiary_service
   *   The beneficiary service.
   * @param \Drupal\key\KeyRepositoryInterface|null $key_repository
   *   The key repository (optional, may not be available if Key module disabled).
   */
  public function __construct(
    private readonly BeneficiaryService $beneficiary_service,
    private readonly ?KeyRepositoryInterface $key_repository = NULL,
  ) {}

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container): static {
    return new static(
      $container->get('humanitarian_civicrm.beneficiary_service'),
      $container->has('key.repository') ? $container->get('key.repository') : NULL,
    );
  }

  /**
   * Register a new beneficiary via REST API.
   *
   * @param \Symfony\Component\HttpFoundation\Request $request
   *   The request object.
   *
   * @return \Symfony\Component\HttpFoundation\JsonResponse
   *   JSON response with registration result or error.
   */
  public function register(Request $request): JsonResponse {
    // Parse JSON request body.
    $data = json_decode($request->getContent(), TRUE);

    if (json_last_error() !== JSON_ERROR_NONE) {
      return $this->errorResponse('Invalid JSON in request body.', Response::HTTP_BAD_REQUEST);
    }

    // Validate required fields.
    $errors = $this->validateInput($data);
    if (!empty($errors)) {
      return $this->errorResponse('Validation failed.', Response::HTTP_BAD_REQUEST, $errors);
    }

    try {
      // Create beneficiary.
      $result = $this->beneficiary_service->createBeneficiary($data);

      return new JsonResponse([
        'status' => 'success',
        'data' => $result,
        'message' => 'Beneficiary registered successfully.',
      ], Response::HTTP_CREATED);
    }
    catch (\InvalidArgumentException $e) {
      return $this->errorResponse($e->getMessage(), Response::HTTP_BAD_REQUEST);
    }
    catch (\Exception $e) {
      $this->getLogger('humanitarian_civicrm')->error('API registration failed: @message', [
        '@message' => $e->getMessage(),
      ]);

      return $this->errorResponse('Internal server error. Please try again later.', Response::HTTP_INTERNAL_SERVER_ERROR);
    }
  }

  /**
   * Custom access check for the API endpoint.
   *
   * Validates API key from X-API-Key header.
   *
   * @param \Symfony\Component\HttpFoundation\Request $request
   *   The request object.
   * @param \Drupal\Core\Session\AccountInterface $account
   *   The current user account.
   *
   * @return \Drupal\Core\Access\AccessResultInterface
   *   The access result.
   */
  public function access(Request $request, AccountInterface $account): AccessResultInterface {
    // Get API key from header.
    $provided_key = $request->headers->get('X-API-Key');

    if (empty($provided_key)) {
      return AccessResult::forbidden('Missing X-API-Key header.')
        ->setCacheMaxAge(0);
    }

    // Get configured API key.
    $configured_key = $this->getConfiguredApiKey();

    if (empty($configured_key)) {
      $this->getLogger('humanitarian_civicrm')->error('API key not configured. Configure at /admin/config/humanitarian/civicrm');
      return AccessResult::forbidden('API key not configured.')
        ->setCacheMaxAge(0);
    }

    // Validate API key.
    if (hash_equals($configured_key, $provided_key)) {
      return AccessResult::allowed()
        ->setCacheMaxAge(0);
    }

    $this->getLogger('humanitarian_civicrm')->warning('Invalid API key provided from IP: @ip', [
      '@ip' => $request->getClientIp(),
    ]);

    return AccessResult::forbidden('Invalid API key.')
      ->setCacheMaxAge(0);
  }

  /**
   * Validate input data.
   *
   * @param array|null $data
   *   The input data.
   *
   * @return array
   *   Array of validation errors (empty if valid).
   */
  private function validateInput(?array $data): array {
    $errors = [];

    if (empty($data)) {
      $errors[] = ['field' => 'body', 'message' => 'Request body is required.'];
      return $errors;
    }

    // Required fields.
    if (empty($data['first_name'])) {
      $errors[] = ['field' => 'first_name', 'message' => 'First name is required.'];
    }

    if (empty($data['last_name'])) {
      $errors[] = ['field' => 'last_name', 'message' => 'Last name is required.'];
    }

    // Optional field validation.
    if (!empty($data['birth_date'])) {
      $date = \DateTime::createFromFormat('Y-m-d', $data['birth_date']);
      if (!$date || $date->format('Y-m-d') !== $data['birth_date']) {
        $errors[] = ['field' => 'birth_date', 'message' => 'Birth date must be in YYYY-MM-DD format.'];
      }
    }

    if (!empty($data['displacement_type'])) {
      $valid_types = ['IDP', 'Refugee', 'Returnee', 'Host Community'];
      if (!in_array($data['displacement_type'], $valid_types, TRUE)) {
        $errors[] = [
          'field' => 'displacement_type',
          'message' => 'Displacement type must be one of: ' . implode(', ', $valid_types),
        ];
      }
    }

    return $errors;
  }

  /**
   * Get the configured API key.
   *
   * @return string|null
   *   The API key or NULL if not configured.
   */
  private function getConfiguredApiKey(): ?string {
    // Try to get from Key module first.
    if ($this->key_repository) {
      $key = $this->key_repository->getKey('humanitarian_api_key');
      if ($key) {
        return $key->getKeyValue();
      }
    }

    // Fallback to config (less secure, but works without Key module).
    $config = $this->config('humanitarian_civicrm.settings');
    return $config->get('api_key');
  }

  /**
   * Generate error response.
   *
   * @param string $message
   *   Error message.
   * @param int $status_code
   *   HTTP status code.
   * @param array $errors
   *   Optional array of field-level errors.
   *
   * @return \Symfony\Component\HttpFoundation\JsonResponse
   *   JSON error response.
   */
  private function errorResponse(string $message, int $status_code, array $errors = []): JsonResponse {
    $response = [
      'status' => 'error',
      'message' => $message,
    ];

    if (!empty($errors)) {
      $response['errors'] = $errors;
    }

    return new JsonResponse($response, $status_code);
  }

}
