<?php
declare(strict_types=1);

// Resolve social fields from this page only. Some standalone tools reuse the
// directory's CMS scope for navigation but supply their own page metadata.
function tc_card_text(string $key, ?string $explicit, array $ids): array {
    $limit = $key === 'title' ? 70 : 200;
    $sources = [$explicit];
    foreach (["twitter:$key", "og:$key", $key] as $source) {
        if (isset($ids[$source])) $sources[] = tc_cms_value($ids[$source]);
    }
    $fallback = '';
    foreach ($sources as $value) {
        $text = trim(preg_replace('/\s+/u', ' ', (string)$value));
        if ($text === '') continue;
        if (preg_match_all('/./us', $text) <= $limit) {
            return [$text, $ids["twitter:$key"] ?? null];
        }
        $fallback = $text;
    }
    if ($fallback === '') {
        $page = tc_cms_page($GLOBALS['tc_cms_page']);
        $fallback = $page['title'];
        if (preg_match_all('/./us', $fallback) <= $limit) {
            return [$fallback, $ids["twitter:$key"] ?? null];
        }
    }
    // Only shorten if even the page copy is over the card limit.
    preg_match('/^.{0,' . ($limit - 1) . '}/us', $fallback, $match);
    return [rtrim($match[0]) . '…', $ids["twitter:$key"] ?? null];
}

function tc_social_card(
    string $image = '',
    string $alt = '',
    ?string $title = null,
    ?string $description = null
): void {
    $page = $GLOBALS['tc_cms_page'];
    $ids = [];
    if ($title === null || $description === null) {
        foreach (tc_cms_scope_fields($page) as $id => $field) {
            if ($field['scope'] !== $page) continue;
            if ($field['tag'] === 'title') $ids['title'] = $id;
            if ($field['tag'] === 'meta') $ids[$field['label']] = $id;
        }
    }
    [$title, $titleId] = tc_card_text('title', $title, $ids);
    [$description, $descriptionId] = tc_card_text('description', $description, $ids);
    if ($image === '' || !is_file(TC_CMS_ROOT . $image)) {
        $image = '/images/img-webp/services/our-services-hero.webp';
        $alt = 'Terra Connect software development services';
    }
    if (trim($alt) === '') $alt = $title;
    $account = '@sorin03032839';
    $tags = [
        'card' => 'summary_large_image',
        'site' => $account,
        'creator' => $account,
        'title' => $title,
        'description' => $description,
        'image' => 'https://terraconnect.co.uk' . $image,
        'image:alt' => $alt,
    ];
    $bindings = ['title' => $titleId, 'description' => $descriptionId];
    foreach ($tags as $key => $content) {
        $binding = isset($bindings[$key]) ? tc_cms_bindings(['content' => $bindings[$key]]) : '';
        echo '<meta name="twitter:' . $key . '" content="' . tc_cms_escape($content) . '"' . $binding . ' />', "\n";
    }
}
