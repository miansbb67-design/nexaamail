<?php

return [
    'app_key' => getenv('APP_KEY') ?: '',
    'csrf_token_name' => '_csrf_token',
    'session_lifetime' => 7200,
];
