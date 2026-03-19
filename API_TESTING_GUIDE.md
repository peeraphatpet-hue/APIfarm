# Farm IoT API - HTTP Methods Testing Guide

## 🚀 การใช้งานใน Postman

### 🔐 **Authentication**
1. **Login** (POST) - รับ JWT Token
   ```
   POST http://localhost:8000/api/auth/login
   Content-Type: application/json
   
   {
     "email": "joe@farm.com",
     "password": "password"
   }
   ```

2. **Copy Token** จาก response แล้วนำไปใส่ใน Authorization Header
   ```
   Authorization: Bearer YOUR_JWT_TOKEN
   ```

---

## 📋 **API Resources & HTTP Methods**

### 1. **Farm Categories** `/api/farm-categories`

#### GET - ดูข้อมูลทั้งหมด
```
GET http://localhost:8000/api/farm-categories
Authorization: Bearer YOUR_JWT_TOKEN
```

#### POST - สร้างใหม่
```
POST http://localhost:8000/api/farm-categories
Authorization: Bearer YOUR_JWT_TOKEN
Content-Type: application/json

{
  "name": "พืชผักใหม่"
}
```

#### PUT - อัปเดต (แก้ไข ID)
```
PUT http://localhost:8000/api/farm-categories/1
Authorization: Bearer YOUR_JWT_TOKEN
Content-Type: application/json

{
  "name": "พืชผักอัปเดต"
}
```

#### DELETE - ลบข้อมูล
```
DELETE http://localhost:8000/api/farm-categories/1
Authorization: Bearer YOUR_JWT_TOKEN
```

---

### 2. **Farms** `/api/farms`

#### GET - ดูข้อมูลทั้งหมด
```
GET http://localhost:8000/api/farms
Authorization: Bearer YOUR_JWT_TOKEN
```

#### POST - สร้างฟาร์มใหม่
```
POST http://localhost:8000/api/farms
Authorization: Bearer YOUR_JWT_TOKEN
Content-Type: application/json

{
  "farm_category_id": 1,
  "user_id": 2,
  "name": "ฟาร์มทดสอบ",
  "description": "ฟาร์มสำหรับทดสอบ",
  "status": "active"
}
```

#### PUT - อัปเดตฟาร์ม
```
PUT http://localhost:8000/api/farms/1
Authorization: Bearer YOUR_JWT_TOKEN
Content-Type: application/json

{
  "farm_category_id": 2,
  "name": "ฟาร์มอัปเดต",
  "description": "อัปเดตคำอธิบาย",
  "status": "active"
}
```

#### DELETE - ลบฟาร์ม
```
DELETE http://localhost:8000/api/farms/1
Authorization: Bearer YOUR_JWT_TOKEN
```

---

### 3. **IoT Devices** `/api/iot-devices`

#### GET - ดูข้อมูลทั้งหมด
```
GET http://localhost:8000/api/iot-devices
Authorization: Bearer YOUR_JWT_TOKEN
```

#### POST - สร้างอุปกรณ์ใหม่
```
POST http://localhost:8000/api/iot-devices
Authorization: Bearer YOUR_JWT_TOKEN
Content-Type: application/json

{
  "farm_id": 1,
  "uuid": "device-001",
  "description": "เซ็นเซอร์อุณหภูมิ",
  "status": "active",
  "measurement_unit": "Node-01",
  "type": "Sensor"
}
```

#### PUT - อัปเดตอุปกรณ์
```
PUT http://localhost:8000/api/iot-devices/1
Authorization: Bearer YOUR_JWT_TOKEN
Content-Type: application/json

{
  "farm_id": 2,
  "description": "อัปเดตคำอธิบาย",
  "status": "active",
  "measurement_unit": "Updated-Unit"
}
```

#### DELETE - ลบอุปกรณ์
```
DELETE http://localhost:8000/api/iot-devices/1
Authorization: Bearer YOUR_JWT_TOKEN
```

---

### 4. **Users** `/api/users`

#### GET - ดูข้อมูลผู้ใช้ทั้งหมด
```
GET http://localhost:8000/api/users
Authorization: Bearer YOUR_JWT_TOKEN
```

#### POST - สร้างผู้ใช้ใหม่
```
POST http://localhost:8000/api/users
Authorization: Bearer YOUR_JWT_TOKEN
Content-Type: application/json

{
  "user_role_id": 2,
  "username": "newuser",
  "email": "newuser@test.com",
  "password": "password",
  "password_confirmation": "password",
  "firstname": "Test User",
  "tel": "0123456789",
  "address": "Test Address"
}
```

#### PUT - อัปเดตผู้ใช้
```
PUT http://localhost:8000/api/users/1
Authorization: Bearer YOUR_JWT_TOKEN
Content-Type: application/json

{
  "username": "updated_user",
  "firstname": "Updated Name",
  "tel": "0987654321"
}
```

#### DELETE - ลบผู้ใช้
```
DELETE http://localhost:8000/api/users/1
Authorization: Bearer YOUR_JWT_TOKEN
```

---

### 5. **User Roles** `/api/user-roles`

#### GET - ดูข้อมูลทั้งหมด
```
GET http://localhost:8000/api/user-roles
Authorization: Bearer YOUR_JWT_TOKEN
```

#### POST - สร้างตำแหน่งใหม่
```
POST http://localhost:8000/api/user-roles
Authorization: Bearer YOUR_JWT_TOKEN
Content-Type: application/json

{
  "role_name": "Manager"
}
```

#### PUT - อัปเดตตำแหน่ง
```
PUT http://localhost:8000/api/user-roles/1
Authorization: Bearer YOUR_JWT_TOKEN
Content-Type: application/json

{
  "role_name": "Administrator"
}
```

#### DELETE - ลบตำแหน่ง
```
DELETE http://localhost:8000/api/user-roles/1
Authorization: Bearer YOUR_JWT_TOKEN
```

---

### 6. **Sensor Types** `/api/sensor-types`

#### GET - ดูข้อมูลทั้งหมด
```
GET http://localhost:8000/api/sensor-types
Authorization: Bearer YOUR_JWT_TOKEN
```

#### POST - สร้างประเภทเซ็นเซอร์ใหม่
```
POST http://localhost:8000/api/sensor-types
Authorization: Bearer YOUR_JWT_TOKEN
Content-Type: application/json

{
  "type_name": "Light Intensity",
  "unit": "lux",
  "description": "เซ็นเซอร์วัดความเข้มแสง"
}
```

#### PUT - อัปเดตประเภทเซ็นเซอร์
```
PUT http://localhost:8000/api/sensor-types/1
Authorization: Bearer YOUR_JWT_TOKEN
Content-Type: application/json

{
  "type_name": "Temperature Sensor",
  "unit": "°C",
  "description": "อัปเดตคำอธิบาย"
}
```

#### DELETE - ลบประเภทเซ็นเซอร์
```
DELETE http://localhost:8000/api/sensor-types/1
Authorization: Bearer YOUR_JWT_TOKEN
```

---

### 7. **Sensor Data** `/api/sensor-data`

#### GET - ดูข้อมูลทั้งหมด
```
GET http://localhost:8000/api/sensor-data
Authorization: Bearer YOUR_JWT_TOKEN
```

#### POST - บันทึกข้อมูลเซ็นเซอร์
```
POST http://localhost:8000/api/sensor-data
Authorization: Bearer YOUR_JWT_TOKEN
Content-Type: application/json

{
  "iot_device_id": 1,
  "sensor_prefix": "DHT22-Temp",
  "val": 28.5,
  "sensor_type_id": 1
}
```

#### PUT - อัปเดตข้อมูลเซ็นเซอร์
```
PUT http://localhost:8000/api/sensor-data/1
Authorization: Bearer YOUR_JWT_TOKEN
Content-Type: application/json

{
  "iot_device_id": 2,
  "sensor_prefix": "Updated-Sensor",
  "val": 30.0,
  "sensor_type_id": 2
}
```

#### DELETE - ลบข้อมูลเซ็นเซอร์
```
DELETE http://localhost:8000/api/sensor-data/1
Authorization: Bearer YOUR_JWT_TOKEN
```

---

### 8. **Auto Rules** `/api/auto-rules`

#### GET - ดูข้อมูลทั้งหมด
```
GET http://localhost:8000/api/auto-rules
Authorization: Bearer YOUR_JWT_TOKEN
```

#### POST - สร้างกฎอัตโนำใหม่
```
POST http://localhost:8000/api/auto-rules
Authorization: Bearer YOUR_JWT_TOKEN
Content-Type: application/json

{
  "iot_device_id": 1,
  "description": "เปิดพัดลมถ้าอุณหภูมิ > 35°C",
  "activate_interval": 300
}
```

#### PUT - อัปเดตกฎอัตโนำ
```
PUT http://localhost:8000/api/auto-rules/1
Authorization: Bearer YOUR_JWT_TOKEN
Content-Type: application/json

{
  "description": "อัปเดตกฎอัตโนำ",
  "activate_interval": 600
}
```

#### DELETE - ลบกฎอัตโนำ
```
DELETE http://localhost:8000/api/auto-rules/1
Authorization: Bearer YOUR_JWT_TOKEN
```

---

### 9. **Actuator Commands** `/api/actuator-commands`

#### GET - ดูข้อมูลทั้งหมด
```
GET http://localhost:8000/api/actuator-commands
Authorization: Bearer YOUR_JWT_TOKEN
```

#### POST - สร้างคำสั่ง Actuator ใหม่
```
POST http://localhost:8000/api/actuator-commands
Authorization: Bearer YOUR_JWT_TOKEN
Content-Type: application/json

{
  "iot_device_id": 1,
  "auto_rule_id": 1,
  "actuator_prefix": "Fan-Manual",
  "pin": "D1",
  "val": 1
}
```

#### PUT - อัปเดตคำสั่ง
```
PUT http://localhost:8000/api/actuator-commands/1
Authorization: Bearer YOUR_JWT_TOKEN
Content-Type: application/json

{
  "actuator_prefix": "Valve-Auto",
  "pin": "Relay1",
  "val": 0
}
```

#### DELETE - ลบคำสั่ง
```
DELETE http://localhost:8000/api/actuator-commands/1
Authorization: Bearer YOUR_JWT_TOKEN
```

---

### 10. **User Farms** `/api/user-farms`

#### GET - ดูข้อมูลทั้งหมด
```
GET http://localhost:8000/api/user-farms
Authorization: Bearer YOUR_JWT_TOKEN
```

#### POST - สร้างความสัมพันธ์ผู้ใช้-ฟาร์ม
```
POST http://localhost:8000/api/user-farms
Authorization: Bearer YOUR_JWT_TOKEN
Content-Type: application/json

{
  "user_id": 2,
  "farm_id": 1
}
```

#### PUT - อัปเดตความสัมพันธ์
```
PUT http://localhost:8000/api/user-farms/1
Authorization: Bearer YOUR_JWT_TOKEN
Content-Type: application/json

{
  "user_id": 3,
  "farm_id": 2
}
```

#### DELETE - ลบความสัมพันธ์
```
DELETE http://localhost:8000/api/user-farms/1
Authorization: Bearer YOUR_JWT_TOKEN
```

---

## 🔧 **MQTT Endpoints**

### POST - Publish Message
```
POST http://localhost:8000/api/mqtt/publish
Authorization: Bearer YOUR_JWT_TOKEN
Content-Type: application/json

{
  "topic": "farm/device/1",
  "message": "ON"
}
```

