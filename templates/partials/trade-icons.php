<?php
// One line icon per salon type (own drawings).
$svg = static fn(string $d): string => '<svg width="22" height="22" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">' . $d . '</svg>';
return [
    'lashes' => $svg('<path d="M3 11c3 5 15 5 18 0M5 14l-2 3M9.500 15.500 9 19M14.500 15.500 15 19M19 14l2 3"/>'),
    'hair' => $svg('<circle cx="6" cy="6" r="3"/><circle cx="6" cy="18" r="3"/><path d="M8.500 7.500 20 18M8.500 16.500 20 6"/>'),
    'barbers' => $svg('<path d="M9 5h6v14H9zM7 5h10M7 19h10M9 9l6 3M9 13l6 3"/>'),
    'nails' => $svg('<path d="M9 3h6v5H9zM7 11a3 3 0 0 1 3-3h4a3 3 0 0 1 3 3v8a2 2 0 0 1-2 2H9a2 2 0 0 1-2-2z"/>'),
    'cosmetics' => $svg('<path d="M12 3c4 5 6 8 6 11a6 6 0 0 1-12 0c0-3 2-6 6-11ZM9.500 14a2.500 2.500 0 0 0 2.500 2.500"/>'),
    'massage' => $svg('<path d="M12 20c-4 0-8-2-9-6 3 0 6 1 9 4 3-3 6-4 9-4-1 4-5 6-9 6ZM12 18c-2-3-3-5-3-8 0-2 1.500-4 3-6 1.500 2 3 4 3 6 0 3-1 5-3 8Z"/>'),
];
