<?php

return [
    // OmniRoute (AI). Isi lewat .env; JANGAN taruh key di kode atau di JavaScript.
    'omni' => [
        'url' => env('OMNI_URL', 'https://omni.ib-center.com/v1/chat/completions'),
        'key' => env('OMNI_KEY'),
        'model' => env('OMNI_MODEL'),
    ],
];
