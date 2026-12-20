<?php

namespace Drupal\desert_security\EventSubscriber;

use Drupal\Core\Routing\AdminContext;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpKernel\Event\ResponseEvent;
use Symfony\Component\HttpKernel\KernelEvents;

/**
 * Adds security headers to Drupal responses.
 *
 * Front-end pages get a strict Content Security Policy. Admin pages keep
 * Drupal's defaults so the editor keeps working.
 */
class SecurityHeadersSubscriber implements EventSubscriberInterface {

  public function __construct(protected AdminContext $adminContext) {}

  public static function getSubscribedEvents(): array {
    return [KernelEvents::RESPONSE => ['onResponse', -10]];
  }

  public function onResponse(ResponseEvent $event): void {
    if (!$event->isMainRequest()) {
      return;
    }
    $headers = $event->getResponse()->headers;

    $headers->set('X-Content-Type-Options', 'nosniff');
    $headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
    $headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=(), payment=(), usb=()');
    $headers->set('Cross-Origin-Opener-Policy', 'same-origin');
    $headers->set('Cross-Origin-Resource-Policy', 'same-origin');
    if ($event->getRequest()->isSecure()) {
      $headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
    }

    if (!$this->adminContext->isAdminRoute()) {
      $headers->set('Cross-Origin-Embedder-Policy', 'require-corp');
      $headers->set('Content-Security-Policy', implode('; ', [
        "default-src 'self'",
        "script-src 'self'",
        "style-src 'self' 'unsafe-inline'",
        "img-src 'self' data:",
        "font-src 'self'",
        "connect-src 'self'",
        "frame-src 'none'",
        "frame-ancestors 'self'",
        "base-uri 'self'",
        "form-action 'self'",
        "object-src 'none'",
      ]));
    }
  }

}
