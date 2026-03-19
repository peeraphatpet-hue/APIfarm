<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // Insert user_roles
        DB::table('user_roles')->insert([
            ['id' => 1, 'role_name' => 'Admin', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 2, 'role_name' => 'Farm Owner', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 3, 'role_name' => 'Worker', 'created_at' => now(), 'updated_at' => now()],
        ]);

        // Insert users
        DB::table('users')->insert([
            [
                'id' => 1,
                'user_role_id' => 1,
                'username' => 'admin_system',
                'password' => Hash::make('password'),
                'email' => 'admin@system.com',
                'firstname' => 'สมชาย (แอดมิน)',
                'tel' => '0800000000',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 2,
                'user_role_id' => 2,
                'username' => 'farmer_joe',
                'password' => Hash::make('password'),
                'email' => 'joe@farm.com',
                'firstname' => 'ลุงโจ (เจ้าของฟาร์ม)',
                'tel' => '0811111111',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // Insert farm_categories
        DB::table('farm_categories')->insert([
            ['id' => 1, 'name' => 'พืชผักสวนครัว', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 2, 'name' => 'ไม้ผล', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 3, 'name' => 'โรงเรือน', 'created_at' => now(), 'updated_at' => now()],
        ]);

        // Insert farms
        DB::table('farms')->insert([
            [
                'id' => 1,
                'farm_category_id' => 3,
                'user_id' => 2,
                'name' => 'ฟาร์มสุขใจ ผักออร์แกนิค',
                'description' => 'ปลูกผักสลัดไฮโดรโปนิกส์',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 2,
                'farm_category_id' => 2,
                'user_id' => 2,
                'name' => 'ฟาร์มเมล่อน ลุงโจ',
                'description' => 'โรงเรือนปลูกเมล่อนญี่ปุ่น',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // Insert user_farms
        DB::table('user_farms')->insert([
            ['id' => 1, 'user_id' => 2, 'farm_id' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 2, 'user_id' => 2, 'farm_id' => 2, 'created_at' => now(), 'updated_at' => now()],
        ]);

        // Insert sensor_types
        DB::table('sensor_types')->insert([
            [
                'id' => 1,
                'type_name' => 'Temperature',
                'unit' => '°C',
                'description' => 'เซ็นเซอร์วัดอุณหภูมิอากาศ',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 2,
                'type_name' => 'Humidity',
                'unit' => '%RH',
                'description' => 'เซ็นเซอร์วัดความชื้นสัมพัทธ์ในอากาศ',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 3,
                'type_name' => 'Soil Moisture',
                'unit' => '%',
                'description' => 'เซ็นเซอร์วัดความชื้นในดิน',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // Insert iot_devices
        DB::table('iot_devices')->insert([
            [
                'id' => 1,
                'uuid' => 'accebadb-69c4-459a-b229-91cf6436d028',
                'farm_id' => 1,
                'description' => 'กล่องควบคุมโรงเรือนผักสลัด 1',
                'status' => 'active',
                'measurement_unit' => 'Node-01',
                'type' => 'Sensor',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 2,
                'uuid' => 'd132a4a7-859a-4e2b-980b-22b0a3383501',
                'farm_id' => 1,
                'description' => 'พัดลมระบายอากาศ',
                'status' => 'active',
                'measurement_unit' => null,
                'type' => 'Actuator',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 3,
                'uuid' => 'b9415c1e-8a1d-45a9-955d-3d231a484587',
                'farm_id' => 2,
                'description' => 'กล่องควบคุมโรงเรือนเมล่อน',
                'status' => 'active',
                'measurement_unit' => 'Node-02',
                'type' => 'Sensor',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 4,
                'uuid' => 'c3d1f1e1-9b2c-4f5a-8d7e-6f5b4a3c2b1a',
                'farm_id' => 2,
                'description' => 'วาล์วน้ำ',
                'status' => 'active',
                'measurement_unit' => null,
                'type' => 'Actuator',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // Insert sensor_data
        DB::table('sensor_data')->insert([
            ['iot_device_id' => 1, 'sensor_prefix' => 'DHT22-Temp', 'val' => 32.50, 'sensor_type_id' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['iot_device_id' => 1, 'sensor_prefix' => 'DHT22-Humid', 'val' => 65.00, 'sensor_type_id' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['iot_device_id' => 3, 'sensor_prefix' => 'Soil-01', 'val' => 45.50, 'sensor_type_id' => 3, 'created_at' => now(), 'updated_at' => now()],
            ['iot_device_id' => 3, 'sensor_prefix' => 'Soil-01', 'val' => 42.00, 'sensor_type_id' => 3, 'created_at' => now(), 'updated_at' => now()],
        ]);

        // Insert auto_rules
        DB::table('auto_rules')->insert([
            [
                'id' => 1,
                'iot_device_id' => 2,
                'description' => 'เปิดพัดลมถ้าอุณหภูมิ > 35 องศา',
                'activate_interval' => 300,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 2,
                'iot_device_id' => 4,
                'description' => 'รดน้ำอัตโนมัติเมื่อความชื้นดิน < 40%',
                'activate_interval' => 600,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // Insert actuator_commands
        DB::table('actuator_commands')->insert([
            ['iot_device_id' => 2, 'auto_rule_id' => null, 'actuator_prefix' => 'Fan-Manual', 'pin' => 'D1', 'val' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['iot_device_id' => 2, 'auto_rule_id' => null, 'actuator_prefix' => 'Fan-Manual', 'pin' => 'D1', 'val' => 0, 'created_at' => now(), 'updated_at' => now()],
            ['iot_device_id' => 4, 'auto_rule_id' => 2, 'actuator_prefix' => 'Valve-Auto', 'pin' => 'Relay1', 'val' => 1, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
