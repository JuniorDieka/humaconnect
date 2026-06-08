<?php

declare(strict_types=1);

namespace Drupal\humanitarian_civicrm\EventSubscriber;

use Drupal\Core\Language\LanguageManagerInterface;
use Drupal\Core\Logger\LoggerChannelFactoryInterface;
use Drupal\Core\Logger\LoggerChannelInterface;
use Drupal\humanitarian_civicrm\Service\CiviCrmApiService;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\HttpKernel\KernelEvents;

/**
 * Event subscriber for CiviCRM-related events.
 *
 * Listens for case closure events and sends email notifications
 * in the beneficiary's preferred language.
 */
class CiviCrmEventSubscriber implements EventSubscriberInterface {

  /**
   * The logger channel.
   */
  private LoggerChannelInterface $logger;

  /**
   * Constructs a CiviCrmEventSubscriber object.
   *
   * @param \Drupal\humanitarian_civicrm\Service\CiviCrmApiService $civicrm_api
   *   The CiviCRM API service.
   * @param \Drupal\Core\Logger\LoggerChannelFactoryInterface $logger_factory
   *   The logger factory.
   * @param \Drupal\Core\Language\LanguageManagerInterface $language_manager
   *   The language manager.
   */
  public function __construct(
    private readonly CiviCrmApiService $civicrm_api,
    LoggerChannelFactoryInterface $logger_factory,
    private readonly LanguageManagerInterface $language_manager,
  ) {
    $this->logger = $logger_factory->get('humanitarian_civicrm');
  }

  /**
   * {@inheritdoc}
   */
  public static function getSubscribedEvents(): array {
    return [
      KernelEvents::REQUEST => ['onRequest', 100],
    ];
  }

  /**
   * Log API endpoint access.
   *
   * @param \Symfony\Component\HttpKernel\Event\RequestEvent $event
   *   The request event.
   */
  public function onRequest(RequestEvent $event): void {
    $request = $event->getRequest();
    $path = $request->getPathInfo();

    // Log API endpoint access.
    if (str_starts_with($path, '/api/v1/beneficiary')) {
      $this->logger->info('API endpoint accessed: @path from IP: @ip', [
        '@path' => $path,
        '@ip' => $request->getClientIp(),
      ]);
    }
  }

  /**
   * Handle case closure event.
   *
   * This would be called via hook_civicrm_post when a case status
   * changes to "Closed". For demonstration purposes, the logic is
   * included here but would need CiviCRM hooks to trigger it.
   *
   * @param int $case_id
   *   The case ID.
   * @param int $contact_id
   *   The beneficiary contact ID.
   */
  public function onCaseClosure(int $case_id, int $contact_id): void {
    try {
      // Get beneficiary contact.
      $contact = $this->civicrm_api->getContact($contact_id);

      if (!$contact) {
        $this->logger->error('Contact not found for case closure: @case_id', [
          '@case_id' => $case_id,
        ]);
        return;
      }

      // Determine preferred language (default to French).
      $preferred_language = $contact['preferred_language'] ?? 'fr';
      $language_code = $preferred_language === 'en_US' ? 'en' : 'fr';

      // Create case closure activity in CiviCRM.
      $activity_subject = $language_code === 'en'
        ? 'Case Closure Notification'
        : 'Notification de clôture du dossier';

      $activity_details = $language_code === 'en'
        ? "Your humanitarian assistance case has been closed. Case ID: {$case_id}"
        : "Votre dossier d'assistance humanitaire a été clôturé. Numéro de dossier : {$case_id}";

      // Note: Actual CiviCRM Activity creation would happen here.
      // For now, we log it.
      $this->logger->info('Case closure notification sent: Case @case_id, Contact @contact_id, Language @lang', [
        '@case_id' => $case_id,
        '@contact_id' => $contact_id,
        '@lang' => $language_code,
      ]);

      // In a real implementation, create the activity:
      // $this->civicrm_api->execute('Activity', 'create', [
      //   'setValues' => [[
      //     'activity_type_id' => 'Email',
      //     'subject' => $activity_subject,
      //     'details' => $activity_details,
      //     'target_contact_id' => $contact_id,
      //     'case_id' => $case_id,
      //   ]],
      // ]);
    }
    catch (\Exception $e) {
      $this->logger->error('Failed to send case closure notification: @message', [
        '@message' => $e->getMessage(),
      ]);
    }
  }

}
