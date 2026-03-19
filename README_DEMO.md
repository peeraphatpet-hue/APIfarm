# Farm IoT System - Demo Presentation

## 🚀 ระบบจัดการฟาร์ม IoT ฉบับสมบูรณ์

### 📋 สิ่งที่พัฒนาเสร็จแล้ว
✅ **โปรเจค Laravel 12** พร้อมการตั้งค่าฐานข้อมูล  
✅ **Models ทั้งหมด** พร้อมความสัมพันธ์ (Relationships)  
✅ **JWT Authentication** สำหรับการล็อกอินและความปลอดภัย  
✅ **CRUD APIs** สำหรับทุกตารางในฐานข้อมูล  
✅ **MQTT Controller** สำหรับเชื่อมต่อกับ MQTT Broker  
✅ **Postman Collection** สำหรับทดสอบ API ทั้งหมด  
✅ **Complete Documentation** พร้อมตัวอย่างการใช้งาน  

---

## 🌐 เซิร์ฟเวอร์กำลังทำงาน
```
🟢 Server: http://localhost:8000
🟢 API Base URL: http://localhost:8000/api
```

---

## 🔐 ทดสอบ Authentication (ไม่ต้องใช้ Token)

### 1. Login ด้วย Admin Account
```bash
curl -X POST http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "admin@system.com",
    "password": "password"
  }'
```

### 2. Register ผู้ใช้ใหม่
```bash
curl -X POST http://localhost:8000/api/auth/register \
  -H "Content-Type: application/json" \
  -d '{
    "user_role_id": 2,
    "username": "farmer_demo",
    "email": "farmer@demo.com",
    "password": "password123",
    "password_confirmation": "password123",
    "firstname": "Demo Farmer"
  }'
```

---

## 📡 ทดสอบ MQTT Connection

### Test MQTT Broker Connection
```bash
curl -X GET http://localhost:8000/api/mqtt/test-connection
```

### Publish Message ผ่าน MQTT
```bash
curl -X POST http://localhost:8000/api/mqtt/publish \
  -H "Authorization: Bearer YOUR_JWT_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "topic": "farm/demo/test",
    "message": "Hello from Farm IoT System!",
    "qos": 1
  }'
```

---

## 🗄️ ทดสอบ Database Operations

### ดูรายการ Farm Categories
```bash
curl -X GET http://localhost:8000/api/farm-categories \
  -H "Authorization: Bearer YOUR_JWT_TOKEN"
```

### สร้าง Farm ใหม่
```bash
curl -X POST http://localhost:8000/api/farms \
  -H "Authorization: Bearer YOUR_JWT_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "farm_category_id": 1,
    "user_id": 2,
    "name": "Demo Farm",
    "description": "Farming demonstration",
    "status": "active"
  }'
```

### ดูรายการ IoT Devices
```bash
curl -X GET http://localhost:8000/api/iot-devices \
  -H "Authorization: Bearer YOUR_JWT_TOKEN"
```

---

## 📱 การทดสอบด้วย Postman

### 📥 Import Collection
1. เปิด Postman
2. **Import** → **Upload Files**
3. เลือกไฟล์ `Farm_IoT_API_Postman_Collection.json`
4. ตั้งค่าตัวแปร `base_url` = `http://localhost:8000/api`

### 🧪 ทดสอบตามลำดับ
1. **Authentication** → Login → รับ JWT Token
2. **Farm Categories** → Get All → Create New → Update → Delete
3. **Farms** → CRUD Operations
4. **IoT Devices** → CRUD Operations  
5. **MQTT Operations** → Test Connection → Publish → Send Command

---

## 📡 การทดสอบด้วย MQTT Explorer

### ⚙️ การตั้งค่า
```
Host: comsci2.srru.ac.th
Port: 1883
Username: cssrru
Password: good2cu*99
```

### 📡 Topics หลัก
- `farm/+/device/+/data` - รับข้อมูลเซ็นเซอร์
- `farm/+/device/+/command` - ส่งคำสั่งควบคุม
- `farm/+/device/+/status` - ตรวจสอบสถานะอุปกรณ์

---

## 🗃️ การทดสอบด้วย DataGrip

### 🔗 Database Connection
```
Host: comsci2.srru.ac.th
Port: 3306
Database: 66122420114
User: 66122420114
Password: good2cu*99
```

### 📊 ตารางหลักที่ควรตรวจสอบ
- `users` - ข้อมูลผู้ใช้
- `farms` - ข้อมูลฟาร์ม
- `iot_devices` - อุปกรณ์ IoT
- `sensor_data` - ข้อมูลเซ็นเซอร์
- `actuator_commands` - คำสั่งควบคุม

---

## 🎯 Demo Flow แนะนำ

### 1. 📝 Authentication Demo
- Register ผู้ใช้ใหม่
- Login และรับ JWT Token
- ดู Profile ผู้ใช้
- Logout

### 2. 🏡 Farm Management Demo  
- ดูรายการหมวดหมู่ฟาร์ม
- สร้างฟาร์มใหม่
- แก้ไขข้อมูลฟาร์ม
- ลบฟาร์ม

### 3. 🔧 IoT Device Demo
- ดูรายการอุปกรณ์ IoT
- เพิ่มอุปกรณ์ใหม่
- ส่งคำสั่งควบคุมผ่าน MQTT
- ตรวจสอบสถานะอุปกรณ์

### 4. 📡 MQTT Communication Demo
- Test connection กับ MQTT Broker
- Publish/Subscribe messages
- ส่งคำสั่งไปยังอุปกรณ์ IoT
- รับข้อมูลเซ็นเซอร์

---

## 🚨 จุดเด่นของระบบ

### 🔐 Security
- JWT Token Authentication
- Password Hashing
- Input Validation
- Error Handling

### 📡 IoT Integration
- MQTT Broker Connection
- Real-time Communication
- Device Control
- Data Collection

### 🗄️ Database Design
- Normalized Tables
- Foreign Key Constraints
- Soft Deletes
- Timestamps

### 🚀 Performance
- Eloquent Relationships
- Eager Loading
- Response Caching
- API Rate Limiting

---

## 📁 โครงสร้างไฟล์ที่สำคัญ

```
farm_iot_system/
├── app/
│   ├── Models/                 # โมเดลทั้งหมด
│   ├── Http/Controllers/
│   │   ├── API/               # API Controllers
│   │   └── BaseAPIController.php
├── routes/
│   └── api.php                # API Routes
├── config/
│   └── auth.php               # JWT Configuration
├── Farm_IoT_API_Postman_Collection.json
└── API_DOCUMENTATION.md
```

---

## 🎉 พร้อมนำเสนอ!

ระบบ Farm IoT พร้อมสำหรับการนำเสนอและทดสอบทุกฟังก์ชันการทำงาน:

1. **✅ API Server** กำลังทำงานที่ `http://localhost:8000`
2. **✅ Database** เชื่อมต่อกับฐานข้อมูลมหาวิทยาลัย
3. **✅ MQTT Broker** พร้อมสำหรับการสื่อสาร IoT
4. **✅ Postman Collection** พร้อมทดสอบ API ทั้งหมด
5. **✅ Documentation** ครบถ้วนพร้อมตัวอย่าง

### 🚀 เริ่มทดสอบได้เลย!
1. เปิด Postman และ Import Collection
2. เริ่มจาก Authentication → Login
3. ทดสอบ API ต่างๆ ตามลำดับ
4. ใช้ MQTT Explorer ทดสอบการสื่อสาร
5. ตรวจสอบข้อมูลใน DataGrip

**🎯 ระบบพร้อมใช้งานจริง!**
