<?php
declare(strict_types=1);

function tc_cms_escape(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function tc_cms_valid_url(string $value): bool {
    if ($value === '' || preg_match('/[\x00-\x20\x7f]/', $value) || str_starts_with($value, '//') || str_contains($value, '\\')) return false;
    if ($value[0] === '/' || $value[0] === '#') return true;
    if (preg_match('~^https?://~i', $value)) {
        return filter_var($value, FILTER_VALIDATE_URL) !== false && parse_url($value, PHP_URL_USER) === null;
    }
    return (bool)preg_match('~^(mailto:|tel:).+~i', $value);
}

const TC_CMS_REQUEST_LIMIT = 1048576;

function tc_cms_change_request(string $contentType, string $body): array {
    if (strlen($body) > TC_CMS_REQUEST_LIMIT) throw new TcCmsError('The change request is too large.', 413);
    if (strtolower(trim(explode(';', $contentType, 2)[0])) !== 'application/json') {
        throw new TcCmsError('Send a JSON change request.', 415);
    }
    try {
        $request = json_decode($body, false, 32, JSON_THROW_ON_ERROR);
    } catch (JsonException) {
        throw new TcCmsError('Invalid JSON content.', 400);
    }
    if (!$request instanceof stdClass || !is_string($request->action ?? null)) {
        throw new TcCmsError('Invalid change request.', 400);
    }
    $input = (array)$request;
    $action = $input['action'];
    if ($action === 'logout') return $input;
    if (!in_array($action, ['draft', 'publish', 'discard', 'restore'], true)) {
        throw new TcCmsError('Unknown editor action.', 404);
    }
    if (!is_int($input['draftVersion'] ?? null) || $input['draftVersion'] < 0) {
        throw new TcCmsError('Invalid draft version.', 422);
    }
    if ($action === 'restore' && (!is_int($input['revisionId'] ?? null) || $input['revisionId'] < 1)) {
        throw new TcCmsError('Invalid revision.', 422);
    }
    if ($action !== 'discard') {
        foreach ($action === 'restore' ? ['bases'] : ['bases', 'changes'] as $key) {
            if (!(($input[$key] ?? null) instanceof stdClass)) throw new TcCmsError('Invalid content request.', 422);
            $input[$key] = (array)$input[$key];
        }
    }
    return $input;
}

function tc_cms_sanitize(string $value, array $field): string {
    if (!preg_match('//u', $value) || str_contains($value, "\0")) throw new TcCmsError('Use valid text characters.', 422);
    $max = $field['max'] ?? 20000;
    if (strlen($value) > $max) throw new TcCmsError('This text is longer than the field allows.', 422);
    if (($field['kind'] ?? 'text') === 'url') {
        $value = trim($value);
        if (!tc_cms_valid_url($value)) throw new TcCmsError('Use a website URL, /page/, #anchor, mailto: or tel: link.', 422);
        return $value;
    }
    if (($field['kind'] ?? 'text') !== 'rich') {
        return str_replace(["\r\n", "\r"], "\n", $value);
    }
    $document = new DOMDocument();
    $before = libxml_use_internal_errors(true);
    try {
        $document->loadHTML('<?xml encoding="UTF-8"><div id="tc-sanitize-root">' . $value . '</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD | LIBXML_NONET);
        $root = $document->getElementById('tc-sanitize-root');
        if (!$root) throw new TcCmsError('Could not read the paragraph formatting.', 422);
        $output = static function (DOMNode $node) use (&$output): string {
            if ($node instanceof DOMText) return tc_cms_escape($node->textContent);
            if (!($node instanceof DOMElement)) return '';
            $tag = strtolower($node->tagName);
            if (in_array($tag, ['script', 'style', 'iframe', 'object', 'embed', 'svg', 'math', 'template'], true)) return '';
            $inside = '';
            foreach ($node->childNodes as $child) $inside .= $output($child);
            if (!in_array($tag, ['strong', 'em', 'b', 'i', 'u', 's', 'br', 'a', 'code'], true)) return $inside;
            if ($tag === 'br') return '<br>';
            $attributes = '';
            if ($tag === 'a') {
                $href = $node->getAttribute('href');
                if (!tc_cms_valid_url($href)) return $inside;
                $attributes = ' href="' . tc_cms_escape($href) . '"';
                if ($node->getAttribute('target') === '_blank') $attributes .= ' target="_blank" rel="noopener noreferrer"';
            }
            return '<' . $tag . $attributes . '>' . $inside . '</' . $tag . '>';
        };
        $clean = '';
        foreach ($root->childNodes as $node) $clean .= $output($node);
        if (strlen($clean) > $max) throw new TcCmsError('This paragraph is too long.', 422);
        return $clean;
    } finally {
        libxml_clear_errors();
        libxml_use_internal_errors($before);
    }
}
