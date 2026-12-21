<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/cms/bootstrap.php';

// Only published page metadata. Never render a request path or load a draft.
function tc_agent_index(): array {
    $documents = tc_cms_public_snapshot()['documents'];
    $rows = [];
    foreach (tc_agent_public_paths() as $path) {
        $page = tc_agent_catalog()[$path];
        $scope = $page['id'];
        $title = $page['title'];
        $summary = '';
        $topics = [];
        foreach (tc_cms_scope_fields($scope) as $key => $field) {
            $tag = $field['tag'] ?? '';
            if (!in_array($tag, ['title', 'meta', 'h1', 'h2'], true)) continue;
            $text = $documents[$scope]['values'][$key] ?? $field['seed'] ?? '';
            $text = trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags($text), ENT_QUOTES | ENT_HTML5, 'UTF-8')));
            if ($tag === 'title' && $text !== '') $title = $text;
            if ($tag === 'meta' && ($field['label'] ?? '') === 'description') $summary = $text;
            if (($tag === 'h1' || $tag === 'h2') && $text !== '') $topics[] = $text;
        }
        $rows[] = ['url' => TC_AGENT_ORIGIN . $path, 'title' => $title, 'description' => $summary, 'topics' => $topics];
    }
    return $rows;
}

function tc_agent_search(string $query, int $limit): string {
    $terms = preg_split('/[^\pL\pN]+/u', strtolower($query), -1, PREG_SPLIT_NO_EMPTY);
    $terms = array_slice(array_unique(array_diff($terms, ['a','an','and','the','for','to','what','does','how','is','of','in','i','can','you'])), 0, 15);
    $ranked = [];
    foreach (tc_agent_index() as $row) {
        $score = 0;
        $title = strtolower($row['title']);
        $path = substr($row['url'], strlen(TC_AGENT_ORIGIN));
        $details = strtolower($row['description'] . ' ' . implode(' ', $row['topics']));
        foreach ($terms as $term) {
            $score += (int)str_contains($title, $term) * 6 + (int)str_contains($path, $term) * 4
                + (int)str_contains($details, $term);
        }
        if ($score) $ranked[] = [$score, $row];
    }
    usort($ranked, static fn($a, $b) => $b[0] <=> $a[0]);
    // Identify GET results to agents without reflecting untrusted query text in Markdown.
    $out = "# Search results\n\n";
    if (!$ranked) return $out . "No matching pages. Try a service name or see [all services](" . TC_AGENT_ORIGIN . "/our-services/).\n";
    foreach (array_slice($ranked, 0, $limit) as [, $row]) {
        $title = addcslashes($row['title'], '[]\\');
        $out .= "## [{$title}]({$row['url']})\n\n{$row['description']}\n\n";
    }
    return $out;
}
