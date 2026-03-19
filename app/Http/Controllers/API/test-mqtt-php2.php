<?php
require __DIR__ . '/vendor/autoload.php';
use PhpMqtt\Client\MqttClient;
use PhpMqtt\Client\ConnectionSettings;

try {
  $host = 'comsci2.srru.ac.th';
  $port = 1883;
  $clientId = 'php-cli-' . bin2hex(random_bytes(4));
  $client = new MqttClient($host, $port, $clientId);
  $settings = ConnectionSettings::create()
    ->setUsername('cssrru')
    ->setPassword('good2cu*99')
    ->setKeepAlive(10)
    ->setConnectTimeout(10)
    ->setCleanSession(true);
  $client->connect($settings, true);
  $client->publish('test/farm_iot_system', 'hello from php-cli', 0);
  $client->disconnect();
  echo "PHP CLI publish OK\n";
} catch (Throwable $e) {
  echo "ERR: " . $e->getMessage() . "\n" . $e->getTraceAsString() . "\n";
}