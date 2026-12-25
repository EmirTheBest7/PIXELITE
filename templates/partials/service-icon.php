<?php /** Line icon for a service tile/card. $icon = key from config/services.php. Decorative. */
$paths = [
    'web' => '<rect x="3" y="4" width="18" height="16" rx="2"/><path d="M3 9h18"/>',
    'chat' => '<path d="M4 5h16v11H9l-5 4z"/>',
    'grid' => '<rect x="4" y="4" width="7" height="7" rx="1"/><rect x="13" y="4" width="7" height="7" rx="1"/><rect x="4" y="13" width="7" height="7" rx="1"/><rect x="13" y="13" width="7" height="7" rx="1"/>',
    'code' => '<path d="M9 7l-5 5 5 5M15 7l5 5-5 5"/>',
    'chip' => '<rect x="7" y="7" width="10" height="10" rx="1"/><path d="M10 3v4M14 3v4M10 17v4M14 17v4M3 10h4M3 14h4M17 10h4M17 14h4"/>',
    'spark' => '<path d="M12 4l2 6 6 2-6 2-2 6-2-6-6-2 6-2z"/>',
    'cube' => '<path d="M12 3l8 4.5v9L12 21l-8-4.5v-9zM4 7.5l8 4.5 8-4.5M12 12v9"/>',
    'factory' => '<path d="M4 20V9l5 3V9l5 3V5h6v15z"/>',
    'board' => '<rect x="4" y="4" width="16" height="16" rx="2"/><circle cx="9" cy="9" r="1.5"/><circle cx="15" cy="15" r="1.5"/><path d="M10.5 9H15v4.5"/>',
    'doc' => '<path d="M6 3h8l4 4v14H6zM9 14l2 2 4-4"/>',
    'camera' => '<rect x="3" y="7" width="12" height="10" rx="2"/><path d="M15 11l6-3v8l-6-3"/>',
    'network' => '<rect x="9" y="3" width="6" height="5" rx="1"/><rect x="3" y="16" width="6" height="5" rx="1"/><rect x="15" y="16" width="6" height="5" rx="1"/><path d="M12 8v4M6 16v-4h12v4"/>',
    'wrench' => '<path d="M14 6a4 4 0 0 0 5 5l-9 9a2.8 2.8 0 0 1-4-4l9-9a4 4 0 0 0-1-1z"/>',
];
?>
<svg class="svc-ico" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><?= $paths[$icon] ?? $paths['grid'] ?></svg>
