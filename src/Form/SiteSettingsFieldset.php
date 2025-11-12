<?php

declare(strict_types=1);

namespace IiifCanonicalRedirect\Form;

use Laminas\Form\Fieldset;
use Laminas\Form\Element\Checkbox;

/**
 * Site settings fieldset for IiifCanonicalRedirect.
 */
class SiteSettingsFieldset extends Fieldset {

  /**
   * Build site settings elements (checkboxes for v2/v3 redirects).
   */
  public function init(): void {
    $this->setAttribute('id', 'iiifcanonicalredirect-site-settings');

    $this->add([
      'name' => 'iiifcanonicalredirect_redirect_v2',
      'type' => Checkbox::class,
      'options' => [
        'label' => 'Enable numeric→identifier redirect (IIIF Presentation v2).',
        'use_hidden_element' => TRUE,
        'checked_value' => '1',
        'unchecked_value' => '0',
      ],
      'attributes' => [
        'id' => 'iiifcanonicalredirect_redirect_v2',
      ],
    ]);

    $this->add([
      'name' => 'iiifcanonicalredirect_redirect_v3',
      'type' => Checkbox::class,
      'options' => [
        'label' => 'Enable numeric→identifier redirect (IIIF Presentation v3).',
        'use_hidden_element' => TRUE,
        'checked_value' => '1',
        'unchecked_value' => '0',
      ],
      'attributes' => [
        'id' => 'iiifcanonicalredirect_redirect_v3',
      ],
    ]);
  }

}
