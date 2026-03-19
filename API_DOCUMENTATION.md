# Farm IoT System API Documentation

## ระบบจัดการฟาร์ม IoT ฉบับสมบูรณ์

### ภาพรวมระบบ
ระบบนี้พัฒนาด้วย Laravel 12 และสนับสนุนการจัดการฟาร์มผ่าน IoT โดยมีฟีเจอร์หลักๆ ดังนี้:
- การจัดการผู้ใช้และสิทธิ์การใช้งาน
- การจัดการข้อมูลฟาร์มและหมวดหมู่
- การจัดการอุปกรณ์ IoT
- การรับส่งข้อมูลผ่าน MQTT
- การบันทึกข้อมูลเซ็นเซอร์
- การควบคุมอุปกรณ์แอคชูเอเตอร์

## การติดตั้งและเรียกใช้งาน

### 1. ติดตั้ง Dependencies
```bash
composer install
```

### 2. ตั้งค่า Environment
แก้ไขไฟล์ `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=comsci2.srru.ac.th
DB_PORT=3306
DB_DATABASE=66122420114
DB_USERNAME=66122420114
DB_PASSWORD=good2cu*99

MQTT_HOST=comsci2.srru.ac.th
MQTT_PORT=1883
MQTT_AUTH_USERNAME=cssrru
MQTT_AUTH_PASSWORD=good2cu*99
```

### 3. สร้าง Application Key
```bash
php artisan key:generate
```

### 4. เริ่มเซิร์ฟเวอร์
```bash
php artisan serve --host=0.0.0.0 --port=8000
```

## API Endpoints

### Authentication (ไม่ต้องใช้ Token)

#### Register
```http
POST /api/auth/register
Content-Type: application/json

{
  "user_role_id": 2,
  "username": "farmer_test",
  "email": "farmer@test.com",
  "password": "password123",
  "password_confirmation": "password123",
  "firstname": "Test Farmer",
  "tel": "0812345678",
  "address": "123 Farm Road"
}
```

#### Login
```http
POST /api/auth/login
Content-Type: application/json

{
  "email": "admin@system.com",
  "password": "password"
}
```

**Response:**
```json
{
  "success": true,
  "message": "Login successful",
  "data": {
    "user": {...},
    "token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9...",
    "token_type": "bearer",
    "expires_in": 3600
  }
}
```

### CRUD Operations (ต้องใช้ JWT Token)

#### Farm Categories
- `GET /api/farm-categories` - ดูรายการทั้งหมด
- `POST /api/farm-categories` - สร้างใหม่
- `GET /api/farm-categories/{id}` - ดูรายละเอียด
- `PUT /api/farm-categories/{id}` - แก้ไข
- `DELETE /api/farm-categories/{id}` - ลบ

#### Farms
- `GET /api/farms` - ดูรายการทั้งหมด
- `POST /api/farms` - สร้างใหม่
- `GET /api/farms/{id}` - ดูรายละเอียด
- `PUT /api/farms/{id}` - แก้ไข
- `DELETE /api/farms/{id}` - ลบ

#### IoT Devices
- `GET /api/iot-devices` - ดูรายการทั้งหมด
- `POST /api/iot-devices` - สร้างใหม่
- `GET /api/iot-devices/{id}` - ดูรายละเอียด
- `PUT /api/iot-devices/{id}` - แก้ไข
- `DELETE /api/iot-devices/{id}` - ลบ

### MQTT Operations

#### Test Connection
```http
GET /api/mqtt/test-connection
```

#### Publish Message
```http
POST /api/mqtt/publish
Authorization: Bearer {token}
Content-Type: application/json

{
  "topic": "farm/test/message",
  "message": "Hello MQTT!",
  "qos": 1,
  "retain": false
}
```

#### Send Device Command
```http
POST /api/mqtt/device-command
Authorization: Bearer {token}
Content-Type: application/json

{
  "device_uuid": "accebadb-69c4-459a-b229-91cf6436d028",
  "command": "Fan-Manual",
  "value": "1",
  "pin": "D1"
}
```

#### Get Device Status
```http
GET /api/mqtt/device-status?device_uuid=accebadb-69c4-459a-b229-91cf6436d028
Authorization: Bearer {token}
```

## การทดสอบด้วย Postman

### 1. Import Collection
1. เปิด Postman
2. คลิก Import > Upload Files
3. เลือกไฟล์ `Farm_IoT_API_Postman_Collection.json`
4. ตั้งค่าตัวแปร `base_url` เป็น `http://localhost:8000/api`

### 2. ทดสอบ Authentication
1. ไปที่ Authentication > Login
2. ส่งคำขอด้วยข้อมูล:
   ```json
   {
     "email": "admin@system.com",
     "password": "password"
   }
   ```
3. Token จะถูกเก็บไว้ในตัวแปร `{{token}}` โดยอัตโนมัติ

### 3. ทดสอบ CRUD Operations
1. ไปที่ Farm Categories > Get All Categories
2. สร้าง Category ใหม่ด้วย Create Category
3. ทดสอบ Get, Update, Delete

### 4. ทดสอบ MQTT
1. ไปที่ MQTT Operations > Test MQTT Connection
2. ทดสอบ Publish Message
3. ทดสอบ Send Device Command

## การทดสอบด้วย MQTT Explorer

### การตั้งค่า MQTT Explorer
1. เปิด MQTT Explorer
2. สร้าง Connection ใหม่:
   - **Name**: Farm IoT Test
   - **Host**: comsci2.srru.ac.th
   - **Port**: 1883
   - **Username**: cssrru
   - **Password**: good2cu*99
3. คลิก Connect

### การทดสอบรับข้อมูล
1. Subscribe ที่ topic: `farm/+/device/+/data`
2. ส่งคำสั่งผ่าน API แล้วดูข้อมูลที่ได้รับ

### การทดสอบส่งข้อมูล
1. Publish ที่ topic: `farm/1/device/accebadb-69c4-459a-b229-91cf6436d028/data`
2. ส่งข้อความ:
   ```json
   {
     "device_uuid": "accebadb-69c4-459a-b229-91cf6436d028",
     "sensor_data": [
       {
         "prefix": "DHT22-Temp",
         "value": 32.5,
         "sensor_type_id": 1
       }
     ]
   }
   ```

## การทดสอบด้วย DataGrip

### การตั้งค่าฐานข้อมูล
1. เปิด DataGrip
2. สร้าง Data Source ใหม่:
   - **Host**: comsci2.srru.ac.th
   - **Port**: 3306
   - **Database**: 66122420114
   - **User**: 66122420114
   - **Password**: good2cu*99
3. ทดสอบ Connection

### การดูข้อมูล
1. ดูตารางทั้งหมดในฐานข้อมูล
2. ตรวจสอบข้อมูลที่ถูกสร้างจาก API
3. ดูข้อมูล sensor_data และ actuator_commands ที่เพิ่มขึ้นจาก MQTT

## โครงสร้างฐานข้อมูล

### ตารางหลัก
- `users` - ข้อมูลผู้ใช้
- `user_roles` - บทบาทผู้ใช้ (Admin, Farm Owner, Worker)
- `farm_categories` - หมวดหมู่ฟาร์ม
- `farms` - ข้อมูลฟาร์ม
- `iot_devices` - อุปกรณ์ IoT
- `sensor_types` - ประเภทเซ็นเซอร์
- `sensor_data` - ข้อมูลเซ็นเซอร์
- `auto_rules` -กฎอัตโนมัติ
- `actuator_commands` - คำสั่งควบคุม
- `user_farms` - ความสัมพันธ์ผู้ใช้-ฟาร์ม

## ข้อมูลเริ่มต้น

### User Roles
1. Admin - ผู้ดูแลระบบ
2. Farm Owner - เจ้าของฟาร์ม  
3. Worker - ผู้ทำงาน

### Farm Categories
1. พืชผักสวนครัว
2. ไม้ผล
3. โรงเรือน

### Sensor Types
1. Temperature (°C) - เซ็นเซอร์วัดอุณหภูมิ
2. Humidity (%RH) - เซ็นเซอร์วัดความชื้น
3. Soil Moisture (%) - เซ็นเซอร์วัดความชื้นในดิน

## การใช้งานจริง

### 1. สมัครสมาชิก
ใช้ API Register เพื่อสร้างผู้ใช้ใหม่

### 2. เข้าสู่ระบบ
ใช้ API Login เพื่อรับ JWT Token

### 3. สร้างฟาร์ม
ใช้ API POST /api/farms เพื่อสร้างฟาร์มใหม่

### 4. เพิ่มอุปกรณ์ IoT
ใช้ API POST /api/iot-devices เพื่อเพิ่มอุปกรณ์

### 5. ส่งคำสั่ง MQTT
ใช้ API POST /api/mqtt/device-command เพื่อควบคุมอุปกรณ์

### 6. รับข้อมูลเซ็นเซอร์
อุปกรณ์ IoT สามารถส่งข้อมูลมาที่ MQTT Broker และระบบจะบันทึกลงฐานข้อมูลอัตโนมัติ

## ข้อควรระวัง

1. **Security**: ทุก API ยกเว้น Authentication ต้องใช้ JWT Token
2. **Validation**: ทุกข้อมูลที่ส่งมาจะถูกตรวจสอบความถูกต้อง
3. **Error Handling**: ระบบจะส่งข้อความแสดงข้อผิดพลาดที่ชัดเจน
4. **MQTT**: ต้องแน่ใจว่า MQTT Broker ทำงานปกติก่อนใช้งาน

## ตัวอย่าง Flow การทำงาน

```
1. Register/Login → รับ JWT Token
2. Create Farm → สร้างฟาร์มใหม่
3. Add IoT Device → เพิ่มอุปกรณ์
4. Send Command → ส่งคำสั่งผ่าน MQTT
5. Receive Data → รับข้อมูลเซ็นเซอร์
6. View Data → ดูข้อมูลในฐานข้อมูล
```

## การติดต่อ

หากมีปัญหาในการใช้งาน สามารถติดต่อได้ที่:
- Database: comsci2.srru.ac.th:3306
- MQTT Broker: comsci2.srru.ac.th:1883
- API Documentation: ดูใน Postman Collection

---

**พัฒนาด้วย Laravel 12 + JWT + MQTT**
**สนับสนุนการทำงานกับฐานข้อมูล MySQL และ MQTT Broker ของมหาวิทยาลัย**
