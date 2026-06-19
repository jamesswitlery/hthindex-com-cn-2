<?php

/**
 * Render a link card as safe HTML.
 */
class LinkCardRenderer
{
    private string $siteUrl;
    private string $keyword;

    public function __construct(string $siteUrl, string $keyword)
    {
        $this->siteUrl = $siteUrl;
        $this->keyword = $keyword;
    }

    /**
     * Build an HTML link card with proper escaping.
     */
    public function render(): string
    {
        $escapedUrl = htmlspecialchars($this->siteUrl, ENT_QUOTES, 'UTF-8');
        $escapedKeyword = htmlspecialchars($this->keyword, ENT_QUOTES, 'UTF-8');

        $html = '<div class="link-card">' . "\n";
        $html .= '    <a href="' . $escapedUrl . '" target="_blank" rel="noopener noreferrer">' . "\n";
        $html .= '        <span class="card-title">' . $escapedKeyword . '</span>' . "\n";
        $html .= '        <span class="card-url">' . $escapedUrl . '</span>' . "\n";
        $html .= '    </a>' . "\n";
        $html .= '</div>' . "\n";

        return $html;
    }

    /**
     * Render a compact version (no extra whitespace).
     */
    public function renderCompact(): string
    {
        $escapedUrl = htmlspecialchars($this->siteUrl, ENT_QUOTES, 'UTF-8');
        $escapedKeyword = htmlspecialchars($this->keyword, ENT_QUOTES, 'UTF-8');

        return '<div class="link-card"><a href="' . $escapedUrl . '" target="_blank" rel="noopener noreferrer"><span class="card-title">' . $escapedKeyword . '</span><span class="card-url">' . $escapedUrl . '</span></a></div>';
    }
}

// Example usage (only runs when executed directly)
if (PHP_SAPI === 'cli') {
    $card = new LinkCardRenderer('https://hthindex.com.cn', '华体会');
    echo $card->render();
    echo "\n---\n";
    echo $card->renderCompact();
}