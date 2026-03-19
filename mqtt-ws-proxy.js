const mqtt = require('mqtt');
const http = require('http');
const { WebSocketServer } = require('ws');

// MQTT Configuration
const MQTT_HOST = 'comsci2.srru.ac.th';
const MQTT_PORT = 1883;
const MQTT_USERNAME = 'cssrru';
const MQTT_PASSWORD = 'good2cu*99';

// Create HTTP server for WebSocket
const server = http.createServer();
const wss = new WebSocketServer({ server });

// MQTT Client
let mqttClient = null;

// Connect to MQTT Broker
function connectToMQTT() {
    console.log(`Connecting to MQTT Broker at ${MQTT_HOST}:${MQTT_PORT}...`);
    
    const options = {
        host: MQTT_HOST,
        port: MQTT_PORT,
        username: MQTT_USERNAME,
        password: MQTT_PASSWORD,
        clientId: 'mqtt_proxy_' + Math.random().toString(16).substr(2, 8),
        clean: true,
        keepalive: 60,
        reconnectPeriod: 1000,
        connectTimeout: 30 * 1000
    };

    mqttClient = mqtt.connect(options);

    mqttClient.on('connect', () => {
        console.log('✅ Connected to MQTT Broker successfully!');
        console.log(`📡 MQTT Client ID: ${options.clientId}`);
        console.log(`🔐 Authenticated as: ${MQTT_USERNAME}`);
    });

    mqttClient.on('message', (topic, message) => {
        console.log(`📨 Received message - Topic: ${topic}, Message: ${message.toString()}`);
        
        // Broadcast to all WebSocket clients
        wss.clients.forEach(client => {
            if (client.readyState === 1) { // WebSocket.OPEN = 1
                client.send(JSON.stringify({
                    type: 'message',
                    topic: topic,
                    message: message.toString(),
                    timestamp: new Date().toISOString()
                }));
            }
        });
    });

    mqttClient.on('error', (error) => {
        console.error('❌ MQTT Connection Error:', error.message);
    });

    mqttClient.on('close', () => {
        console.log('🔌 MQTT Connection closed');
    });

    mqttClient.on('offline', () => {
        console.log('📴 MQTT Client offline');
    });

    mqttClient.on('reconnect', () => {
        console.log('🔄 Reconnecting to MQTT Broker...');
    });
}

// WebSocket connection handler
wss.on('connection', (ws, req) => {
    console.log('🌐 New WebSocket connection established');
    
    // Send connection status
    ws.send(JSON.stringify({
        type: 'status',
        connected: mqttClient ? mqttClient.connected : false,
        message: 'WebSocket connection established',
        timestamp: new Date().toISOString()
    }));

    // Handle WebSocket messages
    ws.on('message', (message) => {
        try {
            const data = JSON.parse(message);
            
            switch(data.type) {
                case 'publish':
                    if (mqttClient && mqttClient.connected) {
                        const topic = data.topic;
                        const payload = data.message;
                        const qos = data.qos || 0;
                        
                        mqttClient.publish(topic, payload, { qos }, (err) => {
                            if (err) {
                                console.error('❌ Publish error:', err);
                                ws.send(JSON.stringify({
                                    type: 'error',
                                    message: 'Failed to publish message',
                                    error: err.message,
                                    timestamp: new Date().toISOString()
                                }));
                            } else {
                                console.log(`📤 Published to ${topic}: ${payload}`);
                                ws.send(JSON.stringify({
                                    type: 'published',
                                    topic: topic,
                                    message: payload,
                                    qos: qos,
                                    timestamp: new Date().toISOString()
                                }));
                            }
                        });
                    } else {
                        ws.send(JSON.stringify({
                            type: 'error',
                            message: 'MQTT client not connected',
                            timestamp: new Date().toISOString()
                        }));
                    }
                    break;
                    
                case 'subscribe':
                    if (mqttClient && mqttClient.connected) {
                        const topic = data.topic;
                        mqttClient.subscribe(topic, (err) => {
                            if (err) {
                                console.error('❌ Subscribe error:', err);
                                ws.send(JSON.stringify({
                                    type: 'error',
                                    message: 'Failed to subscribe to topic',
                                    error: err.message,
                                    timestamp: new Date().toISOString()
                                }));
                            } else {
                                console.log(`👂 Subscribed to: ${topic}`);
                                ws.send(JSON.stringify({
                                    type: 'subscribed',
                                    topic: topic,
                                    timestamp: new Date().toISOString()
                                }));
                            }
                        });
                    }
                    break;
                    
                case 'status':
                    ws.send(JSON.stringify({
                        type: 'status',
                        connected: mqttClient ? mqttClient.connected : false,
                        mqtt_host: MQTT_HOST,
                        mqtt_port: MQTT_PORT,
                        username: MQTT_USERNAME,
                        timestamp: new Date().toISOString()
                    }));
                    break;
                    
                default:
                    ws.send(JSON.stringify({
                        type: 'error',
                        message: 'Unknown message type',
                        timestamp: new Date().toISOString()
                    }));
            }
        } catch (error) {
            console.error('❌ WebSocket message error:', error);
            ws.send(JSON.stringify({
                type: 'error',
                message: 'Invalid message format',
                error: error.message,
                timestamp: new Date().toISOString()
            }));
        }
    });

    ws.on('close', () => {
        console.log('🔌 WebSocket connection closed');
    });

    ws.on('error', (error) => {
        console.error('❌ WebSocket error:', error);
    });
});

// Start server
const PORT = 8082;
server.listen(PORT, '127.0.0.1', () => {
    console.log(`🚀 MQTT WebSocket Proxy started on port ${PORT}`);
    console.log(`📡 WebSocket URL: ws://127.0.0.1:${PORT}`);
    console.log(`🔗 Connect to MQTT Broker: ${MQTT_HOST}:${MQTT_PORT}`);
    
    // Connect to MQTT broker
    connectToMQTT();
});

// Handle server shutdown
process.on('SIGINT', () => {
    console.log('\n🛑 Shutting down MQTT WebSocket Proxy...');
    
    if (mqttClient) {
        mqttClient.end(true, () => {
            console.log('🔌 MQTT client disconnected');
            server.close(() => {
                console.log('🔌 HTTP server closed');
                process.exit(0);
            });
        });
    } else {
        server.close(() => {
            console.log('🔌 HTTP server closed');
            process.exit(0);
        });
    }
});
