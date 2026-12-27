<?php
/* Helpers for the service pages (/our-services/ and /services/*).

   tc_sv_image(): shows images/img-webp/services/<name>.webp with its -800 or
   -720 variant when the file exists, otherwise a clearly marked placeholder
   naming the file and size to supply. Dropping the WebP files in place is
   enough to replace a placeholder.

   The optional CMS bindings keep editable image attributes attached when a
   mapped page uses tc_sv_image() instead of writing its own <img> tag.

   tc_sv_faq_start() / tc_sv_faq_end(): wrap the FAQ markup. The questions and
   answers are read back from the rendered HTML (so CMS edits are included)
   and published as FAQPage structured data. */

if (!function_exists('tc_sv_image')) {
    function tc_sv_image(string $name, string $alt, int $width, int $height, string $sizes, bool $eager = false, array $cmsBindings = []): void
    {
        $dir = $_SERVER['DOCUMENT_ROOT'] . '/images/img-webp/services/';
        $url = '/images/img-webp/services/';
        $alt = htmlspecialchars($alt, ENT_QUOTES, 'UTF-8');
        if (is_file($dir . $name . '.webp')) {
            $srcset = '';
            foreach ([800, 720] as $small) {
                if (is_file($dir . $name . '-' . $small . '.webp')) {
                    $srcset = $url . $name . '-' . $small . '.webp ' . $small . 'w, ' . $url . $name . '.webp ' . $width . 'w';
                    break;
                }
            }
            echo '<img src="' . $url . $name . '.webp"'
                . ($srcset ? ' srcset="' . $srcset . '" sizes="' . htmlspecialchars($sizes, ENT_QUOTES, 'UTF-8') . '"' : '')
                . ' width="' . $width . '" height="' . $height . '" alt="' . $alt . '"'
                . ($eager ? ' fetchpriority="high"' : ' loading="lazy"') . ' decoding="async"'
                . ($cmsBindings && function_exists('tc_cms_bindings') ? tc_cms_bindings($cmsBindings) : '') . ' />';
            return;
        }
        echo '<div class="sv-ph" role="img" aria-label="' . $alt . '" style="aspect-ratio:' . $width . ' / ' . $height . '">'
            . '<strong>Image placeholder</strong><code>' . htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . '.webp</code>'
            . '<span>' . $width . ' &times; ' . $height . ' px</span></div>';
    }

    function tc_sv_faq_start(): void
    {
        ob_start();
    }

    function tc_sv_faq_end(): void
    {
        $html = (string)ob_get_clean();
        echo $html;
        if (!class_exists('DOMDocument')) return;
        $doc = new DOMDocument();
        $previous = libxml_use_internal_errors(true);
        $doc->loadHTML('<?xml encoding="UTF-8"><div>' . $html . '</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD | LIBXML_NONET);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);
        $clean = static fn(string $text): string => trim(preg_replace('/\s+/u', ' ', $text));
        $items = [];
        foreach ($doc->getElementsByTagName('details') as $details) {
            $question = $answer = '';
            foreach ($details->childNodes as $child) {
                if (!($child instanceof DOMElement)) continue;
                if (strtolower($child->tagName) === 'summary') $question = $clean($child->textContent);
                else $answer .= ' ' . $clean($child->textContent);
            }
            $answer = trim($answer);
            if ($question !== '' && $answer !== '') {
                $items[] = ['@type' => 'Question', 'name' => $question,
                    'acceptedAnswer' => ['@type' => 'Answer', 'text' => $answer]];
            }
        }
        // The mobile applications page uses buttons and panels instead of details.
        $xpath = new DOMXPath($doc);
        foreach ($xpath->query('//div[@class="faq-item"]') as $panel) {
            $question = $clean($xpath->evaluate('string(./button/span[1])', $panel));
            $answer = $clean($xpath->evaluate('string(./div[@class="faq-answer"])', $panel));
            if ($question !== '' && $answer !== '') {
                $items[] = ['@type' => 'Question', 'name' => $question,
                    'acceptedAnswer' => ['@type' => 'Answer', 'text' => $answer]];
            }
        }
        if (!$items) return;
        echo "\n<script type=\"application/ld+json\">"
            . json_encode(['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => $items],
                JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP)
            . "</script>\n";
    }
}

/*
 * These two tool templates are managed on the host. Upgrade only their
 * existing hero img, leaving the source PNG and social metadata untouched.
 * The WebP files are full-size, quality 88. If a screenshot changes, fall
 * back to the new PNG until the matching WebP and source hash are updated.
 */
if (!defined('TC_AGENT_MARKDOWN') && !isset($_GET['edit'])) {
    (static function (): void {
        $screens = [
            '/terra-desk/' => ['/images/img-png/terra-desk-inbox-v2.png', '/images/img-webp/terra-desk-inbox-v2.webp',
                '19356b7fceaad22cf5a97a8541b3c0e16c213232757c5a5f8c61916a414634d9', 1280, 654],
            '/terra-forms/' => ['/terra-forms/builder.png', '/images/img-webp/terra-forms-builder-v1.webp',
                '117c30a928d05270f8fc2663b399e507f9aa5655a5927cde278828a882d5706b', 1366, 860],
        ];
        $path = explode('?', $_SERVER['REQUEST_URI'] ?? '', 2)[0];
        if (!isset($screens[$path])) return;
        [$png, $webp, $hash, $width, $height] = $screens[$path];
        $root = $_SERVER['DOCUMENT_ROOT'];
        if (!is_file($root . $webp) || !is_readable($root . $png)
            || hash_file('sha256', $root . $png) !== $hash) return;

        echo '<link rel="preload" as="image" type="image/webp" fetchpriority="high" href="' . $webp . '">' . "\n";
        ob_start(static function (string $html) use ($png, $webp, $width, $height): string {
            $pattern = '~(<figure class="pp-art">\s*)(<img src="' . preg_quote($png, '~') . '"[^>]*>)~';
            // The tool stylesheet sets aspect-ratio:auto, dropping the
            // intrinsic reservation before decode. Keep the PNG fallback sized.
            $picture = '<picture style="display:block"><source type="image/webp" srcset="' . $webp . '">';
            $style = ' style="aspect-ratio:' . $width . '/' . $height . '"';
            return preg_replace_callback($pattern, static function ($m) use ($picture, $style) {
                return $m[1] . $picture . '<img' . $style . substr($m[2], 4) . '</picture>';
            }, $html, 1) ?? $html;
        });
    })();
}
