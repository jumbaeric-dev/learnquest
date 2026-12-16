<?php

return [
    'proxies' => env('TRUSTED_PROXIES')
        ? array_values(array_filter(array_map('trim', explode(',', env('TRUSTED_PROXIES')))))
        : null,
];
