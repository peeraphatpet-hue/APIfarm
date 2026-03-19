<?php
namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use PhpMqtt\Client\MqttClient;
use PhpMqtt\Client\ConnectionSettings;
use Exception;

class MQTTController extends Controller
{
    public function __construct()
    {
        $this->middleware('jwt.auth');
    }

    public function publish(Request $request)
    {
        $data = $request->validate([
            'topic' => 'required|string',
            'message' => 'nullable',
            'state' => 'nullable',
            'qos' => 'nullable|integer|min:0|max:2',
        ]);

        if (empty($data['message']) && empty($data['state'])) {
            return response()->json(['success' => false, 'error' => 'Either message or state is required'], 422);
        }

        $topic = $data['topic'];
        $qos = $data['qos'] ?? 0;

        if (!empty($data['state'])) {
            $s = strtolower(trim((string)$data['state']));
            if (in_array($s, ['1','true','on','yes'], true)) {
                $payload = 'ON';
            } elseif (in_array($s, ['0','false','off','no'], true)) {
                $payload = 'OFF';
            } else {
                $payload = strtoupper((string)$data['state']);
            }
        } else {
            $payload = (string)$data['message'];
        }

        $host = env('MQTT_TCP_HOST', env('MQTT_HOST', 'localhost'));
        $port = (int) env('MQTT_TCP_PORT', env('MQTT_PORT', 1883));
        $username = env('MQTT_TCP_USERNAME', env('MQTT_AUTH_USERNAME', null));
        $password = env('MQTT_TCP_PASSWORD', env('MQTT_AUTH_PASSWORD', null));
        $useTls = filter_var(env('MQTT_TCP_USE_TLS', false), FILTER_VALIDATE_BOOLEAN);

        $clientId = 'laravel-' . substr(sha1(gethostname() . microtime(true)), 0, 8);

        try {
            $client = new MqttClient($host, $port, $clientId);

            $connectionSettings = (new ConnectionSettings())
                ->setUsername($username)
                ->setPassword($password)
                ->setKeepAliveInterval(10)
                ->setConnectTimeout(10);

            if ($useTls && method_exists($connectionSettings, 'setUseTls')) {
                $connectionSettings = $connectionSettings->setUseTls(true);
            }

            $client->connect($connectionSettings, true);
            $client->publish($topic, $payload, (int)$qos);
            $client->disconnect();

            Log::info('MQTT published', [
                'topic' => $topic,
                'clientId' => $clientId,
                'qos' => $qos,
                'payload_preview' => mb_substr($payload, 0, 200),
            ]);

            return response()->json(['success' => true, 'published_to' => $topic, 'clientId' => $clientId], 200);
        } catch (Exception $e) {
            Log::error('MQTT publish failed: ' . $e->getMessage(), ['topic' => $topic, 'clientId' => $clientId]);
            Log::error($e->getTraceAsString());
            return response()->json(['success' => false, 'error' => 'Publish failed', 'detail' => $e->getMessage()], 500);
        }
    }
}