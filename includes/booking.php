<?php
// Cal.com booking link for the free 20-minute consultation.
// Change TC_BOOKING_URL here if the Cal.com event link changes.
if (!defined('TC_BOOKING_URL')) {
    define('TC_BOOKING_URL', 'https://cal.com/sorin-rotaru-terraconnect/free-20-minute-consultation');

    function tc_booking_icon(): string
    {
        return '<svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true" focusable="false"><use href="/images/img-svg/site-icons.svg#calendar"></use></svg>';
    }

    function tc_booking_button(string $class = 'btn secondary', string $label = 'Book a free 20-minute call'): string
    {
        return '<a class="' . htmlspecialchars($class, ENT_QUOTES, 'UTF-8') . ' tc-book focus-ring" href="' . TC_BOOKING_URL . '" target="_blank" rel="noopener" data-book-call>'
            . tc_booking_icon() . '<span>' . htmlspecialchars($label, ENT_QUOTES, 'UTF-8') . '</span></a>';
    }
}
