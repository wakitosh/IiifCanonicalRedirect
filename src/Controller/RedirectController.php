<?php

declare(strict_types=1);

namespace IiifCanonicalRedirect\Controller;

use IiifServer\Iiif\Exception\RuntimeException;
use Laminas\Mvc\Controller\AbstractActionController;
use Omeka\Api\Exception\NotFoundException;
use Laminas\Http\Response;

/**
 * Handles numeric IIIF manifest requests and redirects to identifier-based URL.
 */
class RedirectController extends AbstractActionController {

  /**
   * Action for /iiif[/:version]/:id/manifest when :id is numeric.
   */
  public function manifestAction() {
    $services = $this->getEvent()->getApplication()->getServiceManager();
    $moduleManager = $services->get('Omeka\\ModuleManager');
    $iiifServer = $moduleManager->getModule('IiifServer');
    $cleanUrl = $moduleManager->getModule('CleanUrl');
    if (!$iiifServer || $iiifServer->getState() !== 'active' || !$cleanUrl || $cleanUrl->getState() !== 'active') {
      return $this->jsonError(new NotFoundException(), Response::STATUS_CODE_404);
    }

    $id = (int) $this->params('id');
    if ($id <= 0) {
      return $this->jsonError(new NotFoundException(), Response::STATUS_CODE_404);
    }

    try {
      $item = $services->get('Omeka\\ApiManager')->read('items', $id)->getContent();
    }
    catch (NotFoundException $e) {
      return $this->jsonError(new NotFoundException(), Response::STATUS_CODE_404);
    }

    $helpers = $services->get('ViewHelperManager');
    if (!$helpers->has('getIdentifiersFromResources') || !$helpers->has('iiifUrl') || !$helpers->has('iiifManifest')) {
      return $this->jsonError(new NotFoundException(), Response::STATUS_CODE_404);
    }

    $identifiers = $helpers->get('getIdentifiersFromResources')([$item]);
    $identifier = $identifiers[$item->id()] ?? NULL;
    $version = $this->params('version');
    $versionParam = ($version === '2' || $version === '3') ? $version : NULL;

    // Global settings toggles only (site-level removed).
    $settings = $services->get('Omeka\\Settings');
    $enabledV2 = (bool) $settings->get('iiifcanonicalredirect_redirect_v2', TRUE);
    $enabledV3 = (bool) $settings->get('iiifcanonicalredirect_redirect_v3', TRUE);
    if (($versionParam === '2' && !$enabledV2) || ($versionParam === '3' && !$enabledV3)) {
      // Skip redirect entirely; serve manifest directly.
      $iiifManifest = $helpers->get('iiifManifest');
      try {
        $manifest = $iiifManifest($item, $versionParam);
      }
      catch (RuntimeException $e) {
        return $this->jsonError($e, Response::STATUS_CODE_400);
      }
      if ($this->plugin('iiifJsonLd')) {
        $iiifJsonLd = $this->plugin('iiifJsonLd');
        return $iiifJsonLd($manifest, $versionParam);
      }
      /** @var \Laminas\Http\Response $response */
      $response = new Response();
      $response->getHeaders()->addHeaderLine('Content-Type', 'application/ld+json');
      $response->setContent(json_encode($manifest));
      return $response;
    }

    $canonical = NULL;
    if ($identifier && !preg_match('~^\d+$~', (string) $identifier)) {
      $iiifUrl = $helpers->get('iiifUrl');
      $canonical = $iiifUrl($item, 'iiifserver/manifest', $versionParam);
    }

    // Redirect only if canonical differs and is non-numeric.
    $current = $this->url()->fromRoute(NULL, [], ['force_canonical' => TRUE], TRUE);
    if ($canonical && $canonical !== $current && !preg_match('~/\d+/manifest$~', $canonical)) {
      /** @var \Laminas\Http\Response $response */
      $response = new Response();
      $response->getHeaders()->addHeaderLine('Location', $canonical);
      $response->setStatusCode(301);
      return $response;
    }

    // Fallback: serve manifest normally using IiifServer helpers.
    $iiifManifest = $helpers->get('iiifManifest');
    try {
      $manifest = $iiifManifest($item, $versionParam);
    }
    catch (RuntimeException $e) {
      return $this->jsonError($e, Response::STATUS_CODE_400);
    }
    if ($this->plugin('iiifJsonLd')) {
      $iiifJsonLd = $this->plugin('iiifJsonLd');
      return $iiifJsonLd($manifest, $versionParam);
    }
    /** @var \Laminas\Http\Response $response */
    $response = new Response();
    $response->getHeaders()->addHeaderLine('Content-Type', 'application/ld+json');
    $response->setContent(json_encode($manifest));
    return $response;
  }

  /**
   * Minimal error response (status only).
   */
  protected function jsonError($e, $status) {
    /** @var \Laminas\Http\Response $response */
    $response = new Response();
    $response->setStatusCode($status);
    // Minimal error.
    return $response;
  }

}
