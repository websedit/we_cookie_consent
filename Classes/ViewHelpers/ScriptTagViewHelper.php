<?php

namespace Websedit\WeCookieConsent\ViewHelpers;

class ScriptTagViewHelper extends AbstractViewHelper
{
    protected $escapeOutput = false;

    /**
     * Initialize arguments
     */
    public function initializeArguments()
    {
        $this->registerArgument('snippet', 'string', 'The snippets to make valide', true);
        $this->registerArgument('name', 'string', 'The snippets name to active', true);
		$this->registerArgument('nonce', 'string', 'CSP nonce', false, '');
    }

	public function render() {
        $snippet = $this->arguments['snippet'];
        $name = $this->arguments['name'];
		$nonce = $this->arguments['nonce'];

        $snippet = str_replace('type="text/javascript"', '', $snippet);
        $snippet = str_replace('src="', 'data-src="', $snippet);
		
		$attributes =
            ' type="opt-in"' .
            ' data-type="text/javascript"' .
            ' data-name="' . htmlspecialchars($name, ENT_QUOTES) . '"';
		
		if ($nonce !== '') {
            $attributes .= ' nonce="' . htmlspecialchars($nonce, ENT_QUOTES) . '"';
        }
		
        $snippet = str_replace(
            '<script',
            '<script' . $attributes,
            $snippet
        );

        return $snippet;
    }
}