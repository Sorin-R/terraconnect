<?php
// The current homepage models are rendered with the content, before animation loads.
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
