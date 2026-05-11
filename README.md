## Struktur Project

management-user/
├── backend/   → REST API (Node.js + Express)
└── frontend/  → Web app (CodeIgniter 4)

---

## Requirement

- PHP ≥ 8.1  
- Composer 2.x  
- Node.js ≥ 18  
- npm ≥ 9  
- MySQL 5.7 / 8.x  

---

## Cara Menjalankan

### 1. Masuk ke Project
cd c:/laragon/www/management-user

---

## Backend (Node.js)

cd backend
npm install

cp .env.example .env

Isi konfigurasi:

PORT=3000
DB_HOST=localhost
DB_USER=root
DB_PASSWORD=
DB_NAME=management_user
JWT_SECRET=secret_kamu
JWT_EXPIRES_IN=24h

---

Jalankan migrasi:

npm run migrate

Default user:
username: admin
password: admin123

---

Jalankan backend:

npm run dev

API:
http://localhost:3000

---

## Frontend (CodeIgniter 4)

cd frontend
composer install

cp env .env

Isi konfigurasi:

CI_ENVIRONMENT = development
app.baseURL = 'http://localhost:8080/'
API_URL = 'http://localhost:3000/api'

---

Jalankan frontend:

php spark serve

Akses:
http://localhost:8080

---

## Login Default

Username: admin  
Password: admin123  

---

## Fitur

- Login JWT Authentication  
- CRUD User (role admin/staff)  
- CRUD Employee + upload foto  
- Upload gambar (JPG/JPEG max 300KB)  
- Role-based access control  
- Proteksi halaman login  
- UI Bootstrap 5  

---

## API Endpoint

### Auth
POST /api/auth/login  
GET /api/auth/me  

### Users
GET /api/users  
GET /api/users/:id  
POST /api/users  
PUT /api/users/:id  
DELETE /api/users/:id  

### Employees
GET /api/employees  
GET /api/employees/:id  
POST /api/employees  
PUT /api/employees/:id  
DELETE /api/employees/:id  

---

## Menjalankan Full Stack

Terminal 1:
cd backend
npm run dev

Terminal 2:
cd frontend
php spark serve

---

## Tech Stack

Frontend: CodeIgniter 4 + Bootstrap 5  
Backend: Node.js + Express  
Database: MySQL  
Auth: JWT  
Upload: Multer  
Hashing: bcryptjs