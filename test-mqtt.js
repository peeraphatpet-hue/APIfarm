// test-mqtt.js
const mqtt = require('mqtt');

const host = process.env.MQTT_TCP_HOST || 'comsci2.srru.ac.th';
const port = process.env.MQTT_TCP_PORT || 1883;
const username = process.env.MQTT_TCP_USERNAME || 'cssrru';
const password = process.env.MQTT_TCP_PASSWORD || 'good2cu*99';

const url = `mqtt://${host}:${port}`;
const clientId = 'test-node-' + Math.random().toString(16).substr(2,8);

const opts = {
  clientId,
  username,
  password,
  clean: true,
  connectTimeout: 10000,
};

console.log('Connecting to', url, 'username', username, 'clientId', clientId);

const client = mqtt.connect(url, opts);

client.on('connect', function () {
  console.log('Connected');
  client.publish('test/farm_iot_system', 'hello from test', { qos: 0 }, (err) => {
    if (err) console.error('Publish error:', err);
    else console.log('Publish OK');
    client.end(false, () => process.exit(0));
  });
});

client.on('error', function (err) {
  console.error('Connection error:', err.message || err);
  process.exit(2);
});

client.on('close', function () {
  console.log('Connection closed');
});