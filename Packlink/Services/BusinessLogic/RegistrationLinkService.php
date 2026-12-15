<?php

namespace Packlink\Services\BusinessLogic;

use Packlink\BusinessLogic\OAuth\Services\TenantDomainProvider;

/**
 * Class RegistrationLinkService
 *
 * Builds the Packlink PRO registration URL. Packlink requires MFA, so accounts can only be created on Packlink PRO.
 *
 * Port of the integration core 3.10.0 RegistrationLinkService, because Shopware stays on core 3.7.6.
 * Replace it with the core service once the plugin moves to core 3.10.0 or later.
 *
 * @package Packlink\Services\BusinessLogic
 */
class RegistrationLinkService
{
    /**
     * Packlink PRO onboarding product. Shopware is not on Packlink's list of onboarding products.
     */
    const ONBOARDING_PRODUCT = 'pro';
    /**
     * Packlink PRO registration locale per tenant.
     *
     * @var array
     */
    private static $TENANT_LOCALES = array(
        'ES' => 'es-ES',
        'IT' => 'it-IT',
        'FR' => 'fr-FR',
        'DE' => 'de-DE',
        'WW' => 'en-GB',
    );
    /**
     * Packlink PRO registration locale per admin language.
     *
     * @var array
     */
    private static $LANGUAGE_LOCALES = array(
        'es' => 'es-ES',
        'it' => 'it-IT',
        'fr' => 'fr-FR',
        'de' => 'de-DE',
        'en' => 'en-GB',
    );

    /**
     * Builds the Packlink PRO registration URL.
     *
     * @param string $countryCode ISO-2 code of the country selected in the modal (any code; unknown → WW).
     * @param string|null $language Admin language, e.g. 'de' or 'de_DE'. It sets the page locale when Packlink PRO
     *  supports it; otherwise the locale of the country's tenant is used.
     *
     * @return string
     */
    public function getRegistrationUrl($countryCode, $language = null)
    {
        $tenant = isset(self::$TENANT_LOCALES[$countryCode]) ? $countryCode : 'WW';

        return 'https://' . TenantDomainProvider::getDomain($tenant)
            . '/authentication/' . rawurlencode($this->getLocale($tenant, $language))
            . '/' . rawurlencode(self::ONBOARDING_PRODUCT) . '/register';
    }

    /**
     * Returns the locale of the admin language, or the tenant's locale when Packlink PRO has no page in that language.
     *
     * @param string $tenant
     * @param string|null $language
     *
     * @return string
     */
    private function getLocale($tenant, $language)
    {
        $language = strtolower(substr((string)$language, 0, 2));

        if (isset(self::$LANGUAGE_LOCALES[$language])) {
            return self::$LANGUAGE_LOCALES[$language];
        }

        return self::$TENANT_LOCALES[$tenant];
    }
}
