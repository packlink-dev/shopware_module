<?php

namespace Packlink\Tests\Services\BusinessLogic;

use Packlink\Services\BusinessLogic\RegistrationLinkService;
use PHPUnit\Framework\TestCase;

/**
 * Class RegistrationLinkServiceTest
 *
 * @package Packlink\Tests\Services\BusinessLogic
 */
class RegistrationLinkServiceTest extends TestCase
{
    /**
     * @param string $countryCode
     * @param string|null $language
     * @param string $expectedUrl
     *
     * @dataProvider registrationUrlProvider
     */
    public function testGetRegistrationUrl($countryCode, $language, $expectedUrl)
    {
        $service = new RegistrationLinkService();

        $this->assertEquals($expectedUrl, $service->getRegistrationUrl($countryCode, $language));
    }

    public function testGetRegistrationUrlWithoutLanguageArgument()
    {
        $service = new RegistrationLinkService();

        $this->assertEquals(
            'https://pro.packlink.it/authentication/it-IT/pro/register',
            $service->getRegistrationUrl('IT')
        );
    }

    /**
     * @return array
     */
    public static function registrationUrlProvider()
    {
        return array(
            'Spain, English admin' => array(
                'ES',
                'en',
                'https://pro.packlink.es/authentication/en-GB/pro/register',
            ),
            'Spain, German admin' => array(
                'ES',
                'de',
                'https://pro.packlink.es/authentication/de-DE/pro/register',
            ),
            'Netherlands, German admin' => array(
                'NL',
                'de',
                'https://pro.packlink.com/authentication/de-DE/pro/register',
            ),
            'Italy, Spanish admin' => array(
                'IT',
                'es',
                'https://pro.packlink.it/authentication/es-ES/pro/register',
            ),
            'France, Italian admin' => array(
                'FR',
                'it',
                'https://pro.packlink.fr/authentication/it-IT/pro/register',
            ),
            'Germany, French admin' => array(
                'DE',
                'fr',
                'https://pro.packlink.de/authentication/fr-FR/pro/register',
            ),
            'Spain, no language' => array(
                'ES',
                null,
                'https://pro.packlink.es/authentication/es-ES/pro/register',
            ),
            'Italy, empty language' => array(
                'IT',
                '',
                'https://pro.packlink.it/authentication/it-IT/pro/register',
            ),
            'France, unsupported language' => array(
                'FR',
                'nl',
                'https://pro.packlink.fr/authentication/fr-FR/pro/register',
            ),
            'Germany, region-qualified language' => array(
                'DE',
                'de_DE',
                'https://pro.packlink.de/authentication/de-DE/pro/register',
            ),
            'Netherlands, no language' => array(
                'NL',
                null,
                'https://pro.packlink.com/authentication/en-GB/pro/register',
            ),
            'Worldwide tenant code, Portuguese admin' => array(
                'WW',
                'pt',
                'https://pro.packlink.com/authentication/en-GB/pro/register',
            ),
            'Lowercase country code' => array(
                'es',
                null,
                'https://pro.packlink.com/authentication/en-GB/pro/register',
            ),
        );
    }
}
