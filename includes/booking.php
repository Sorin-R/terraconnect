<?php
// Cal.com booking link for the free 20-minute consultation.
// Change TC_BOOKING_URL here if the Cal.com event link changes.
if (!defined('TC_BOOKING_URL')) {
    define('TC_BOOKING_URL', 'https://cal.com/sorin-rotaru-terraconnect/free-20-minute-consultation');

    function tc_booking_icon(): string
    {
        return '<svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true" focusable="false"><path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M7 3v3m10-3v3M4 9h16M5 5h14a1 1 0 0 1 1 1v13a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1Zm4 9 2 2 4-4"/></svg>';
    }

    function tc_booking_button(string $class = 'btn secondary', string $label = 'Book a free 20-minute call'): string
    {
        return '<a class="' . htmlspecialchars($class, ENT_QUOTES, 'UTF-8') . ' tc-book focus-ring" href="' . TC_BOOKING_URL . '" target="_blank" rel="noopener" data-book-call>'
            . tc_booking_icon() . '<span>' . htmlspecialchars($label, ENT_QUOTES, 'UTF-8') . '</span></a>';
    }
}
