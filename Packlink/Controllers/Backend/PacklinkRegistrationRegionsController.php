<?php

use Packlink\BusinessLogic\Configuration;
use Packlink\BusinessLogic\Controllers\RegistrationRegionsController;
use Packlink\Services\BusinessLogic\RegistrationLinkService;

/**
 * Class Shopware_Controllers_Backend_PacklinkRegistrationRegionsController
 */
class Shopware_Controllers_Backend_PacklinkRegistrationRegionsController extends Enlight_Controller_Action
{
    /**
     * Returns regions available for Packlink account registration, each with its Packlink PRO registration URL.
     */
    public function getRegistrationLinksAction()
    {
        $language = $this->getLocale();
        Configuration::setUICountryCode($language);

        $controller = new RegistrationRegionsController();
        $linkService = new RegistrationLinkService();
        $links = [];

        foreach ($controller->getRegions() as $country) {
            $link = $country->toArray();
            $link['registrationUrl'] = $linkService->getRegistrationUrl($country->code, $language);
            $links[] = $link;
        }

        $this->View()->assign('response', $links);
    }

    /**
     * @return string
     */
    protected function getLocale()
    {
        $locale = 'en';

        if ($auth = Shopware()->Container()->get('auth')) {
            $locale = substr($auth->getIdentity()->locale->getLocale(), 0, 2);
        }

        return in_array($locale, ['en', 'de', 'es', 'fr', 'it']) ? $locale : 'en';
    }
}
