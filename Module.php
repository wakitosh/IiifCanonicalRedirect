<?php

declare(strict_types=1);

namespace IiifCanonicalRedirect;

use Omeka\Module\AbstractModule;
use Laminas\Router\Http\Segment;
use Laminas\Mvc\MvcEvent as LaminasMvcEvent;
use IiifCanonicalRedirect\Controller\RedirectController;

/**
 * IiifCanonicalRedirect module.
 *
 * Redirects numeric IIIF Presentation manifest URLs to identifier-based ones.
 * Preserves requested version (2 or 3).
 */
class Module extends AbstractModule {

  /**
   * Allow public (anonymous) access to redirect controller.
   */
  public function onBootstrap(LaminasMvcEvent $event): void {
    parent::onBootstrap($event);
    $services = $event->getApplication()->getServiceManager();
    if ($services->has('Omeka\\Acl')) {
      $acl = $services->get('Omeka\\Acl');
      // Allow anonymous to access redirect controller.
      $acl->allow(NULL, [RedirectController::class]);
    }
  }

  /**
   * Module configuration (routes + controller).
   */
  public function getConfig(): array {
    return [
      // Default global settings: enable redirects for both versions.
      'settings' => [
        'iiifcanonicalredirect_redirect_v2' => TRUE,
        'iiifcanonicalredirect_redirect_v3' => TRUE,
      ],
      'controllers' => [
        'invokables' => [
          RedirectController::class => RedirectController::class,
        ],
      ],
      'router' => [
        'routes' => [
          'iiifcanonicalredirect-manifest' => [
            'type' => Segment::class,
            'options' => [
              'route' => '/iiif[/:version]/:id/manifest',
              'constraints' => [
                'version' => '2|3',
                'id' => '\\d+',
              ],
              'defaults' => [
                'controller' => RedirectController::class,
                'action' => 'manifest',
              ],
            ],
            'priority' => 10000,
          ],
        ],
      ],
    ];
  }

}
