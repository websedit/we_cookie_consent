<?php

/***************************************************************
 * Extension Manager/Repository config file for ext "we_cookie_consent".
 *
 * Auto generated 03-04-2024 18:19
 *
 * Manual updates:
 * Only the data in the array - everything else is removed by next
 * writing. "version" and "dependencies" must not be touched!
 ***************************************************************/

$EM_CONF[$_EXTKEY] = array (
    'title' => 'Cookie Consent for TYPO3 – GDPR Optin',
    'description' => 'Cookie Consent Panel (Optin) with DSGVO/GDPR-compliant use of cookies. Preconfigured modules for Google Analytics, Facebook and other frequently used services. Any extensibility with tracking scripts that generate cookies on your website Support for Google Tag Manager incl. Google Consent Mode and Google Consent Mode v2. Easy export for Google Tag Manager. Third-party cookies and scripts are only loaded if active consent has been given. Website visitors can edit their privacy settings at any time. Automatic update of cookie information when new cookies/scripts with secure consent procedure are inserted. Cookies can be automatically added to the privacy policy via a plugin Multilingual and full support for desktop, tablet and mobile. Four default modes for displaying the content solution, including the display of an always-on icon to access the privacy settings. Supports CSP. Based on Klaro!',
    'category' => 'fe',
    'author' => 'Team websedit',
    'author_email' => 'extensions@websedit.de',
    'author_company' => 'websedit AG',
    'state' => 'stable',
    'uploadfolder' => false,
    'clearcacheonload' => false,
    'clearCacheOnLoad' => 0,
    'version' => '6.1.0',
    'constraints' =>
        array (
            'depends' =>
                array (
                    'typo3' => '12.4.0-13.4.99',
                ),
            'conflicts' =>
                array (
                ),
            'suggests' =>
                array (
                ),
        ),
    'createDirs' => NULL,
);
