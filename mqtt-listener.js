const mqtt = require('mqtt');

// MQTT Configuration
const MQTT_HOST = 'comsci2.srru.ac.th';
const MQTT_PORT = 1883;
const MQTT_USERNAME = 'cssrru';
const MQTT_PASSWORD = 'good2cu*99';

// Connect to MQTT Broker
console.log(`Connecting to MQTT Broker at ${MQTT_HOST}:${MQTT_PORT}...`);

const options = {
    host: MQTT_HOST,
    port: MQTT_PORT,
    username: MQTT_USERNAME,
    password: MQTT_PASSWORD,
    clientId: 'test_subscriber_' + Math.random().toString(16).substr(2, 8),
    clean: true,
    keepalive: 60,
    reconnectPeriod: 1000,
    connectTimeout: 30 * 1000
};

const client = mqtt.connect(options);

client.on('connect', () => {
    console.log('✅ Connected to MQTT Broker successfully!');
    console.log(`📡 MQTT Client ID: ${options.clientId}`);
    console.log(`🔐 Authenticated as: ${MQTT_USERNAME}`);
    
    // Subscribe to all farm topics
    client.subscribe('farm/#', (err) => {
        if (err) {
            console.error('❌ Subscribe error:', err);
        } else {
            console.log('👂 Subscribed to farm/# topic');
        }
    });
    
    client.subscribe('user1/farms/#', (err) => {
        if (err) {
            console.error('❌ Subscribe error:', err);
        } else {
            console.log('👂 Subscribed to user1/farms/# topic');
        }
    });
});

client.on('message', (topic, message) => {
    console.log(`📨 Received message - Topic: ${topic}`);
    console.log(`📄 Message: ${message.toString()}`);
    console.log(`⏰ Time: ${new Date().toISOString()}`);
    console.log('----------------------------------------');
});

client.on('error', (error) => {
    console.error('❌ MQTT Connection Error:', error.message);
});

client.on('close', () => {
    console.log('🔌 MQTT Connection closed');
});

client.on('offline', () => {
    console.log('📴 MQTT Client offline');
});

client.on('reconnect', () => {
    console.log('🔄 Reconnecting to MQTT Broker...');
});

console.log('🔍 Listening for MQTT messages...');
console.log('📢 Send messages to topics like: farm/test, farm/sensor, user1/farms/device1');
