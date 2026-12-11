<?php

namespace Websedit\WeCookieConsent\ViewHelpers\Format;

use TYPO3\CMS\Core\Security\ContentSecurityPolicy\Directive;
use TYPO3\CMS\Core\Security\ContentSecurityPolicy\DirectiveHashCollection;
use Websedit\WeCookieConsent\ViewHelpers\AbstractViewHelper;

/**
 * Register hashes for scripts that must stay in their rendered position.
 */
final class CspScriptsViewHelper extends AbstractViewHelper
{
    protected $escapeChildren = false;
    protected $escapeOutput = false;

    public function __construct(private readonly DirectiveHashCollection $directiveHashCollection) {}

    public function initializeArguments(): void
    {
        parent::initializeArguments();
        $this->registerArgument('resource', 'string', 'Local script resource to include in a hash-based CSP');
    }

    public function render(): string
    {
        $html = (string)$this->renderChildren();

        preg_match_all('~<script\b(?P<attributes>[^>]*)>(?P<content>.*?)</script\s*>~is', $html, $scripts, PREG_SET_ORDER);
        foreach ($scripts as $script) {
            if (preg_match('~(?:^|\s)(?:src|data-src)\s*=~i', $script['attributes'])) {
                continue;
            }
            if ($script['content'] !== '') {
                $this->directiveHashCollection->addInlineHash(Directive::ScriptSrcElem, $script['content']);
            }
        }

        if ($this->arguments['resource'] ?? null) {
            $this->directiveHashCollection->addResourceHash(Directive::ScriptSrcElem, $this->arguments['resource']);
        }

        return $html;
    }
}
