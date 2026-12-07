<?php
// The current homepage models are rendered with the content, before animation loads.
function tcCatalogGlyph(string $name): string {
    $paths = [
        'code' => '<path d="m16 13-11 11 11 11m16-22 11 11-11 11M28 7 20 41"/>',
        'plug' => '<path d="M17 5v10m14-10v10M12 15h24v6a12 12 0 0 1-24 0Zm12 18v10"/>',
        'agent' => '<rect x="7" y="14" width="34" height="27" rx="8"/><path d="M24 7v7m-11 13h2m18 0h2M17 34h14M2 23v10m44-10v10"/><circle cx="24" cy="5" r="2"/>',
        'document' => '<path d="M12 4h16l9 9v31H12Zm16 0v10h9M19 23h11m-11 7h11m-11 7h7"/>',
        'mail' => '<rect x="4" y="9" width="40" height="30" rx="5"/><path d="m5 12 19 15 19-15M5 37l13-13m25 13L30 24"/>',
        'contacts' => '<circle cx="21" cy="15" r="7"/><path d="M7 40v-4a14 14 0 0 1 28 0v4m0-29h9m-7 8h7m-4 8h4"/>',
        'workflow' => '<rect x="17" y="3" width="14" height="12" rx="3"/><rect x="2" y="33" width="16" height="12" rx="3"/><rect x="30" y="33" width="16" height="12" rx="3"/><path d="M24 15v10M10 33v-8h28v8"/>',
        'check' => '<path d="m11 25 9 9 18-21"/>',
        'chart' => '<path d="M6 5v37h37M15 33V23m10 10V15m10 18V8m-23 7L33 4h8v8"/>',
        'megaphone' => '<path d="m5 19 25-8v25L5 28Zm25-8 7-5v35l-7-5M12 30l3 12h9l-5-10m23-16 4-2m-4 11h5m-5 8 4 2"/>',
        'headset' => '<path d="M7 26v-5a17 17 0 0 1 34 0v5M9 23H5a3 3 0 0 0-3 3v8a3 3 0 0 0 3 3h6V23Zm30 0h4a3 3 0 0 1 3 3v8a3 3 0 0 1-3 3h-6V23Zm2 14c0 5-7 7-15 7"/><rect x="20" y="40" width="8" height="5" rx="2"/>',
        'chat' => '<path d="M7 5h34v28H22L10 43V33H7Z"/><path d="M15 18h2m6 0h2m6 0h2"/>',
        'phone' => '<path d="m10 4 10 8-6 8c4 7 7 10 14 14l8-6 8 10-5 6C22 44 4 26 4 10Z"/>',
        'book' => '<path d="M24 10C16 3 7 5 3 7v32c7-3 14-2 21 3 7-5 14-6 21-3V7c-4-2-13-4-21 3Zm0 0v32M9 14l9 2M9 22l9 2m12-8 9-2m-9 10 9-2"/>',
        'search' => '<circle cx="20" cy="20" r="14"/><path d="m30 30 14 14"/>',
        'audit' => '<rect x="7" y="6" width="34" height="39" rx="4"/><rect x="16" y="2" width="16" height="9" rx="3"/><path d="m13 21 3 3 5-6m5 3h9m-22 12 3 3 5-6m5 3h9"/>',
        'calendar' => '<rect x="5" y="9" width="38" height="35" rx="5"/><path d="M13 3v12m22-12v12M5 21h38m-28 9h2m8 0h2m8 0h2m-22 8h2m8 0h2"/>',
        'database' => '<ellipse cx="24" cy="9" rx="18" ry="6"/><path d="M6 9v28c0 8 36 8 36 0V9M6 23c0 8 36 8 36 0"/>',
        'bolt' => '<path d="M27 3 8 28h14l-2 17 20-26H26Z"/>',
        'invoice' => '<path d="M10 3h28v42l-7-4-7 4-7-4-7 4Zm7 11h14m-14 8h14m-14 8h7"/>',
    ];
    return '<svg viewBox="0 0 48 48" aria-hidden="true" focusable="false">' . ($paths[$name] ?? '') . '</svg>';
}

function tcCatalogObject(string $glyph, int $x, int $y, int $w, int $h, int $z, string $tone = 'violet', int $turn = 0, string $label = ''): string {
    return '<div class="ai-art-object ai-art-' . $tone . ($label !== '' ? ' ai-art-labelled' : '') .
        '" style="--art-x:' . $x . 'px;--art-y:' . $y . 'px;--art-w:' . $w . 'px;--art-h:' . $h .
        'px;--art-z:' . $z . 'px;--art-turn:' . $turn . 'deg">' . tcCatalogGlyph($glyph) .
        ($label !== '' ? '<span class="ai-art-label">' . htmlspecialchars($label, ENT_QUOTES, 'UTF-8') . '</span>' : '') . '</div>';
}

function tcHomeCatalogArtwork(string $kind): string {
    static $models = null;
    if ($models === null) {
        $object = 'tcCatalogObject';
        $wire = '<svg class="ai-art-connections" viewBox="0 0 260 280" aria-hidden="true" focusable="false"><path d="M52 77H130V227H207M130 77H207M52 227H130"/><path class="ai-art-flow" d="m122 125 8 8 8-8m40 94 8 8-8 8"/></svg>';
        $models = [
            'integration' => $object('code', 8, 40, 144, 130, 10, 'violet', -5, 'CODEX') .
                $object('code', 111, 139, 142, 126, 45, 'light', 5, 'CLAUDE') . $object('plug', 152, 43, 78, 78, 85, 'gold', 8),
            'agents' => $wire . $object('agent', 78, 94, 105, 105, 65, 'gold', 4) .
                $object('document', 7, 32, 70, 76, 10, 'light', -7) . $object('contacts', 184, 35, 70, 76, 20) .
                $object('mail', 182, 206, 70, 64, 35, 'violet', 7),
            'operations' => $wire . $object('calendar', 17, 24, 88, 83, 15, 'light', -4) .
                $object('workflow', 111, 105, 119, 110, 60, 'gold', 4) . $object('check', 25, 198, 84, 73, 35),
            'outbound' => $object('chart', 23, 71, 206, 163, 15, 'light', -3) .
                $object('megaphone', 156, 16, 88, 86, 85, 'gold', 12) . $object('contacts', 4, 185, 83, 73, 65, 'violet', -8),
            'support' => $object('headset', 33, 40, 181, 180, 20, 'gold', -3) .
                $object('chat', 151, 190, 102, 78, 85, 'light', 7) . $object('phone', 2, 175, 69, 72, 65, 'violet', -10),
            'knowledge' => $object('contacts', 58, 34, 187, 169, 15, 'light', 2, 'CRM') .
                $object('book', 3, 167, 111, 94, 60, 'violet', -7) . $object('search', 176, 193, 78, 77, 90, 'gold', 8),
            'audit' => $object('audit', 58, 20, 157, 224, 15, 'light', -3) .
                $object('chart', 5, 165, 86, 76, 55, 'violet', -8) . $object('search', 167, 164, 87, 87, 90, 'gold', 7),
            'crossapp' => $wire . $object('mail', 8, 32, 80, 70, 15, 'light', -6) .
                $object('database', 178, 31, 77, 78, 30) . $object('invoice', 8, 184, 79, 77, 30) .
                $object('calendar', 175, 184, 80, 77, 40, 'light', 6) . $object('bolt', 91, 113, 85, 85, 85, 'gold', 5),
        ];
    }
    if (!isset($models[$kind])) return '';
    return '<div class="home3d-card-art art-ai-' . $kind . '" aria-hidden="true"><div class="art-ground"></div><div class="art-model">' . $models[$kind] . '</div></div>';
}

function tcHomeArtwork(string $kind, bool $service = false): string {
    $models = [
        'native' => '<div class="art-orbit"></div><div class="art-phone phone-back"><i></i><b></b><em></em></div><div class="art-phone phone-front"><i></i><b></b><em></em><small></small></div><div class="art-spark"></div>',
        'mobile' => '<div class="art-phone phone-back"><i></i><b></b><em></em></div><div class="art-phone phone-front"><i></i><b></b><em></em><small></small></div><div class="art-widget"><i></i><b></b><em></em></div>',
        'workflow' => '<div class="art-wire wire-one"></div><div class="art-wire wire-two"></div><div class="art-wire wire-three"></div><div class="art-core"><i></i><b></b></div><div class="art-node node-one"><i></i></div><div class="art-node node-two"><i></i></div><div class="art-node node-three"><i></i></div>',
        'marketing' => '<div class="art-window"><i class="art-toolbar"></i><div class="art-bars"><i></i><i></i><i></i><i></i></div></div><div class="art-envelope"><i></i></div><div class="art-node node-three"><i></i></div>',
        'backend' => '<div class="art-server server-one"><i></i><b></b><em></em></div><div class="art-server server-two"><i></i><b></b><em></em></div><div class="art-server server-three"><i></i><b></b><em></em></div><div class="art-orbit"></div>',
        'frontend' => '<div class="art-window window-back"><i class="art-toolbar"></i><b></b></div><div class="art-window window-front"><i class="art-toolbar"></i><div class="art-browser-layout"><b></b><em></em><small></small></div></div><div class="art-widget"><i></i><b></b><em></em></div>',
        'custom' => '<div class="art-module module-one"><i></i></div><div class="art-module module-two"><i></i></div><div class="art-module module-three"><i></i></div><div class="art-module module-four"><i></i></div><div class="art-orbit"></div>',
        'webapp' => '<div class="art-window window-back"><i class="art-toolbar"></i></div><div class="art-window window-front"><i class="art-toolbar"></i><div class="art-dashboard"><b></b><em></em><small></small><div class="art-bars"><i></i><i></i><i></i><i></i></div></div></div><div class="art-spark"></div>',
    ];
    if (!isset($models[$kind])) return '';
    return '<div class="home3d-card-art art-' . $kind . ($service ? ' home3d-service-art' : '') . '" aria-hidden="true"><div class="art-ground"></div><div class="art-model">' . $models[$kind] . '</div></div>';
}
function tcHomeCardEdge(): string {
    $html = '<span class="home3d-card-edge" aria-hidden="true">';
    for ($layer = 0; $layer < 6; $layer++) $html .= '<span class="home3d-card-slice" style="--home3d-edge-z:' . (-5 + $layer * 2) . 'px"></span>';
    return $html . '</span>';
}
function tcHomeRatingStar(int $index): string {
    $points = [[50,0],[62,34],[98,36],[70,59],[79,96],[50,75],[21,96],[30,59],[2,36],[38,34]];
    $polygon = implode(' ', array_map(fn($point) => implode(',', $point), $points));
    $face = '<svg viewBox="0 0 100 100" focusable="false" aria-hidden="true"><polygon points="' . $polygon . '"/></svg>';
    $edges = '';
    foreach ($points as $i => $point) {
        $next = $points[($i + 1) % count($points)];
        $dx = ($next[0] - $point[0]) * .74; $dy = ($next[1] - $point[1]) * .74;
        $edges .= '<span class="home3d-star-edge" style="width:' . number_format(hypot($dx, $dy), 3, '.', '') . 'px;background:var(--tc-' . ($i % 2 ? 'orange' : 'tangerine') . ');transform:translate3d(' . number_format($point[0] * .74, 3, '.', '') . 'px,' . number_format($point[1] * .74, 3, '.', '') . 'px,-5px) rotateZ(' . number_format(rad2deg(atan2($dy, $dx)), 3, '.', '') . 'deg) rotateX(90deg)"></span>';
    }
    return '<div class="home3d-rating-scene" aria-hidden="true" inert style="--rating-delay:' . (-$index * 1.8) . 's"><span class="home3d-rating-shadow"></span><span class="home3d-rating-star"><span class="home3d-star-face home3d-star-back">' . $face . '</span>' . $edges . '<span class="home3d-star-face home3d-star-front">' . $face . '</span></span></div>';
}
