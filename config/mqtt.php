<?php

return [
    /*
    |--------------------------------------------------------------------------
    | MQTT Broker Configuration
    |--------------------------------------------------------------------------
    | Values are read from the environment. The controller falls back to
    | TCP settings if present (MQTT_TCP_*) otherwise uses MQTT_* keys.
    */

    'host' => env('MQTT_TCP_HOST', env('MQTT_HOST', 'localhost')),
    'port' => (int) env('MQTT_TCP_PORT', env('MQTT_PORT', 1883)),
    'username' => env('MQTT_TCP_USERNAME', env('MQTT_AUTH_USERNAME', null)),
    'password' => env('MQTT_TCP_PASSWORD', env('MQTT_AUTH_PASSWORD', null)),
    'use_tls' => filter_var(env('MQTT_TCP_USE_TLS', false), FILTER_VALIDATE_BOOLEAN),
    'keep_alive' => (int) env('MQTT_KEEP_ALIVE', 10),
    'connect_timeout' => (int) env('MQTT_CONNECT_TIMEOUT', 10),
    'clean_session' => filter_var(env('MQTT_CLEAN_SESSION', true), FILTER_VALIDATE_BOOLEAN),
];
