<?php

return [
    'name' => getenv('APP_NAME') ?: 'NexaaMail',
    'env' => getenv('APP_ENV') ?: 'local',
    'debug' => filter_var(getenv('APP_DEBUG') ?: false, FILTER_VALIDATE_BOOLEAN),
    'url' => getenv('APP_URL') ?: 'http://localhost/nexaamail',
];
