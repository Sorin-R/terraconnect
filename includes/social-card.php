<?php
declare(strict_types=1);

// Resolve social fields from this page only. Some standalone tools reuse the
// directory's CMS scope for navigation but supply their own page metadata.
function tc_card_text(string $key, ?string $explicit, array $ids): array {
    $limit = $key === 'title' ? 70 : 200;
    $twitterId = $ids["twitter:$key"] ?? null;
    $ogId = $ids["og:$key"] ?? null;
    $twitter = $twitterId ? tc_cms_value($twitterId) : null;
    $primary = isset($ids[$key]) ? tc_cms_value($ids[$key]) : null;
    $og = $ogId ? tc_cms_value($ogId) : null;

    // The original import copied OG into Twitter fields. Let those defaults
    // follow subsequent page edits, but keep any distinct or edited card copy.
    if ($twitterId && $ogId && $twitter === tc_cms_field($twitterId)['seed']
        && $twitter === tc_cms_field($ogId)['seed']) {
        $twitter = null;
    }
    $fallback = '';
    foreach ([$explicit, $twitter, $primary, $og] as $value) {
        $text = trim(preg_replace('/\s+/u', ' ', (string)$value));
        if ($text === '') continue;
        if (preg_match_all('/./us', $text) <= $limit) return [$text, $twitterId];
        if ($fallback === '') $fallback = $text;
    }
    if ($fallback === '') $fallback = tc_cms_page($GLOBALS['tc_cms_page'])['title'];
    if (preg_match_all('/./us', $fallback) > $limit) {
        preg_match('/^.{0,' . ($limit - 1) . '}/us', $fallback, $match);
        $fallback = rtrim($match[0]) . '…';
    }
    return [$fallback, $twitterId];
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
