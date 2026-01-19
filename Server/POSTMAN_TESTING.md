# POSTMAN API TESTING GUIDE

## Base URL
```
http://127.0.0.1:8000/api
```

---

## 1️⃣ REGISTER USER (POST)

**URL**: `POST http://127.0.0.1:8000/api/register`

**Headers**:
```
Content-Type: application/json
```

**Body (JSON)**:
```json
{
  "name": "John Doe",
  "email": "john@example.com",
  "password": "password123",
  "role": "user"
}
```

**Response** (201 Created):
```json
{
  "message": "Register berhasil"
}
```

---

## 2️⃣ LOGIN (POST)

**URL**: `POST http://127.0.0.1:8000/api/login`

**Headers**:
```
Content-Type: application/json
```

**Body (JSON)**:
```json
{
  "email": "john@example.com",
  "password": "password123"
}
```

**Response** (200 OK):
```json
{
  "token": "1|abcdefghijklmnopqrstuvwxyz1234567890",
  "user": {
    "id": 1,
    "name": "John Doe",
    "email": "john@example.com",
    "role": "user",
    "created_at": "2026-01-20T19:30:00.000000Z",
    "updated_at": "2026-01-20T19:30:00.000000Z"
  },
  "role": "user"
}
```

**⚠️ PENTING**: Copy token untuk digunakan di request berikutnya!

---

## 3️⃣ GET ALL PRODUCTS (GET)

**URL**: `GET http://127.0.0.1:8000/api/products`

**Headers**:
```
Authorization: Bearer YOUR_TOKEN_HERE
Content-Type: application/json
```

**Response** (200 OK):
```json
[
  {
    "id": 1,
    "name": "Product Name",
    "price": 50000,
    "stock": 10,
    "description": "Product description",
    "created_at": "2026-01-20T19:30:00.000000Z",
    "updated_at": "2026-01-20T19:30:00.000000Z"
  }
]
```

---

## 4️⃣ GET SINGLE PRODUCT (GET)

**URL**: `GET http://127.0.0.1:8000/api/products/1`

**Headers**:
```
Authorization: Bearer YOUR_TOKEN_HERE
Content-Type: application/json
```

**Response** (200 OK):
```json
{
  "id": 1,
  "name": "Product Name",
  "price": 50000,
  "stock": 10,
  "description": "Product description",
  "created_at": "2026-01-20T19:30:00.000000Z",
  "updated_at": "2026-01-20T19:30:00.000000Z"
}
```

---

## 5️⃣ CREATE PRODUCT (POST) - ADMIN ONLY

**URL**: `POST http://127.0.0.1:8000/api/products`

**Headers**:
```
Authorization: Bearer ADMIN_TOKEN_HERE
Content-Type: application/json
```

**Body (JSON)**:
```json
{
  "name": "Laptop Gaming",
  "price": 15000000,
  "stock": 5,
  "description": "High performance gaming laptop with RTX 4090"
}
```

**Response** (201 Created):
```json
{
  "message": "Product created successfully",
  "data": {
    "id": 1,
    "name": "Laptop Gaming",
    "price": 15000000,
    "stock": 5,
    "description": "High performance gaming laptop with RTX 4090",
    "updated_at": "2026-01-20T19:30:00.000000Z",
    "created_at": "2026-01-20T19:30:00.000000Z"
  }
}
```

---

## 6️⃣ UPDATE PRODUCT (PUT) - ADMIN ONLY

**URL**: `PUT http://127.0.0.1:8000/api/products/1`

**Headers**:
```
Authorization: Bearer ADMIN_TOKEN_HERE
Content-Type: application/json
```

**Body (JSON)**:
```json
{
  "name": "Laptop Gaming Pro",
  "price": 18000000,
  "stock": 3,
  "description": "Updated description for gaming laptop"
}
```

**Response** (200 OK):
```json
{
  "message": "Product updated successfully",
  "data": {
    "id": 1,
    "name": "Laptop Gaming Pro",
    "price": 18000000,
    "stock": 3,
    "description": "Updated description for gaming laptop",
    "created_at": "2026-01-20T19:30:00.000000Z",
    "updated_at": "2026-01-20T19:30:05.000000Z"
  }
}
```

---

## 7️⃣ DELETE PRODUCT (DELETE) - ADMIN ONLY

**URL**: `DELETE http://127.0.0.1:8000/api/products/1`

**Headers**:
```
Authorization: Bearer ADMIN_TOKEN_HERE
Content-Type: application/json
```

**Response** (200 OK):
```json
{
  "message": "Product deleted successfully"
}
```

---

## 8️⃣ LOGOUT (POST)

**URL**: `POST http://127.0.0.1:8000/api/logout`

**Headers**:
```
Authorization: Bearer YOUR_TOKEN_HERE
Content-Type: application/json
```

**Response** (200 OK):
```json
{
  "message": "Logout berhasil"
}
```

---

## 🔄 QUICK TESTING FLOW

### Step 1: Register Admin
```
POST /api/register
{
  "name": "Admin",
  "email": "admin@test.com",
  "password": "password123",
  "role": "admin"
}
```

### Step 2: Register User
```
POST /api/register
{
  "name": "Regular User",
  "email": "user@test.com",
  "password": "password123",
  "role": "user"
}
```

### Step 3: Login as Admin
```
POST /api/login
{
  "email": "admin@test.com",
  "password": "password123"
}
```
💾 **Copy token yang di-return**

### Step 4: Create Product (gunakan admin token)
```
POST /api/products
Headers: Authorization: Bearer {admin_token}
{
  "name": "Test Product",
  "price": 100000,
  "stock": 10,
  "description": "Test description"
}
```

### Step 5: Login as User
```
POST /api/login
{
  "email": "user@test.com",
  "password": "password123"
}
```
💾 **Copy token user**

### Step 6: View Products (gunakan user token)
```
GET /api/products
Headers: Authorization: Bearer {user_token}
```

### Step 7: Try Create Product as User (akan error - admin only)
```
POST /api/products
Headers: Authorization: Bearer {user_token}
```
❌ **Will get 403 Unauthorized**

---

## ❌ ERROR RESPONSES

### 401 Unauthenticated
```json
{
  "message": "Unauthenticated."
}
```

### 403 Unauthorized (Not Admin)
```json
{
  "message": "Unauthorized"
}
```

### 422 Validation Error
```json
{
  "message": "The given data was invalid.",
  "errors": {
    "name": ["The name field is required."],
    "price": ["The price must be a number."]
  }
}
```

### 404 Not Found
```json
{
  "message": "Resource not found"
}
```

---

## 💡 TIPS

1. **Selalu set Header**: `Content-Type: application/json`
2. **Bearer Token Format**: `Authorization: Bearer {token_value}`
3. **Test tanpa token dulu**: Harusnya error 401
4. **Admin hanya bisa POST/PUT/DELETE products**: User hanya bisa GET
5. **Jangan lupa copy token** setelah login untuk request berikutnya

---

## 🧪 POSTMAN COLLECTION SETUP

1. Buat folder baru di Postman: `CRUD UAS API`
2. Set base URL variable: `{{base_url}}` = `http://127.0.0.1:8000/api`
3. Set token variable: `{{token}}` = (paste dari login response)
4. Gunakan di Headers: `Authorization: Bearer {{token}}`

---

**Happy Testing!** 🚀
