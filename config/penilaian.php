<?php

return [
    // Toggle windows globally; when false, windows are inactive
    'pts' => [
        // Use Y-m-d format; adjust per semester
        'start' => env('PTS_START', '2025-10-01'),
        'end'   => env('PTS_END', '2025-10-31'),
    ],
    'pas' => [
        'start' => env('PAS_START', '2025-12-01'),
        'end'   => env('PAS_END', '2025-12-20'),
    ],
];
