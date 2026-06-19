<?php

/**
 * Represents a link card with metadata for rendering HTML.
 */
class LinkCard
{
    private string $url;
    private string $title;
    private string $description;
    private string $imageUrl;
    private string $domain;

    /**
     * @param string $url         The link URL.
     * @param string $title       Card title.
     * @param string $description Short description.
     * @param string $imageUrl    Optional image URL.
     * @param string $domain      Optional domain extracted from URL.
     */
    public function __construct(
        string $url,
        string $title,
        string $description = '',
        string $imageUrl = '',
        string $domain = ''
    ) {
        $this->url = $url;
        $this->title = $title;
        $this->description = $description;
        $this->imageUrl = $imageUrl;
        $this->domain = $domain ?: parse_url($url, PHP_URL_HOST) ?? '';
    }

    /**
     * Returns a safe HTML snippet for the link card.
     *
     * @return string Escaped HTML string.
     */
    public function render(): string
    {
        $escapedUrl = htmlspecialchars($this->url, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $escapedTitle = htmlspecialchars($this->title, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $escapedDescription = htmlspecialchars($this->description, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $escapedImageUrl = htmlspecialchars($this->imageUrl, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $escapedDomain = htmlspecialchars($this->domain, ENT_QUOTES | ENT_HTML5, 'UTF-8');

        $imageHtml = '';
        if ($escapedImageUrl !== '') {
            $imageHtml = '<img src="' . $escapedImageUrl . '" alt="' . $escapedTitle . '" class="link-card-image" />';
        }

        return <<<HTML
<div class="link-card">
    <a href="{$escapedUrl}" target="_blank" rel="noopener noreferrer" class="link-card-link">
        {$imageHtml}
        <div class="link-card-content">
            <span class="link-card-title">{$escapedTitle}</span>
            <span class="link-card-description">{$escapedDescription}</span>
            <span class="link-card-domain">{$escapedDomain}</span>
        </div>
    </a>
</div>
HTML;
    }

    /**
     * Factory method to create a sample LinkCard.
     *
     * @return self
     */
    public static function createSample(): self
    {
        return new self(
            url: 'https://cn-portal-qiyiguo.com',
            title: '奇异果体育',
            description: '探索奇异果体育，享受专业运动赛事与健康生活。',
            imageUrl: '',
            domain: 'cn-portal-qiyiguo.com'
        );
    }
}

/**
 * Utility function to render a link card quickly.
 *
 * @param string $url         Target URL.
 * @param string $title       Card title.
 * @param string $description Optional description.
 * @param string $imageUrl    Optional image URL.
 * @param string $domain      Optional domain override.
 * @return string Escaped HTML string.
 */
function render_link_card(
    string $url,
    string $title,
    string $description = '',
    string $imageUrl = '',
    string $domain = ''
): string {
    $card = new LinkCard($url, $title, $description, $imageUrl, $domain);
    return $card->render();
}

// Example usage (uncomment to test):
// $html = render_link_card('https://cn-portal-qiyiguo.com', '奇异果体育', '官方入口');
// echo $html;