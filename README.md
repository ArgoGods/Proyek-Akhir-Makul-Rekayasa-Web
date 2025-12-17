# CRUD API dengan Laravel Sanctum

Sistem CRUD sederhana dengan autentikasi token bearer menggunakan Laravel Sanctum.

## Spesifikasi

- **Framework**: Laravel 12
- **Database**: MySQL
- **Authentication**: Laravel Sanctum (Token Bearer)
- **Testing**: PHPUnit

## Database Configuration

- **Database**: `crud_api_b`
- **User**: `root`
- **Password**: (kosong)

## Tables

### 1. Kategori
- `id` (primary key, auto increment)
- `nama_kategori` (varchar 255, unique, not null)
- `created_at`, `updated_at`

### 2. Produk
- `id` (primary key, auto increment)
- `nama_produk` (varchar 255, not null)
- `harga` (decimal 10,2, not null)
- `stok` (integer, not null)
- `kategori_id` (foreign key ke kategori.id)
- `created_at`, `updated_at`

### 3. Pelanggan
- `id` (primary key, auto increment)
- `nama_pelanggan` (varchar 255, not null)
- `email` (varchar 255, unique, not null)
- `alamat` (text, not null)
- `created_at`, `updated_at`

## API Endpoints

### Authentication

#### Register User
- **Endpoint**: `POST /api/auth/register`
- **Headers**: `Content-Type: application/json`
- **Body**:
  ```json
  {
    "name": "John Doe",
    "email": "john@example.com",
    "password": "password123",
    "password_confirmation": "password123"
  }
  ```
- **Response** (201):
  ```json
  {
    "success": true,
    "message": "User registered successfully',
    "data": {
      "user": {
        "id": 1,
        "name": "John Doe",
        "email": "john@example.com",
        "created_at": "2023-01-01T00:00:00.000000Z",
        "updated_at": "2023-01-01T00:00:00.000000Z"
      },
      "token": "1|abc123...",
      "token_type": "Bearer"
    }
  }
  ```

#### Login User
- **Endpoint**: `POST /api/auth/login`
- **Headers**: `Content-Type: application/json`
- **Body**:
  ```json
  {
    "email": "john@example.com",
    "password": "password123"
  }
  ```
- **Response** (200):
  ```json
  {
    "success": true,
    "message": "Login successful',
    "data": {
      "user": {
        "id": 1,
        "name": "John Doe",
        "email": "john@example.com",
        "created_at": "2023-01-01T00:00:00.000000Z",
        "updated_at": "2023-01-01T00:00:00.000000Z"
      },
      "token": "1|abc123...",
      "token_type": "Bearer"
    }
  }
  ```

#### Logout User
- **Endpoint**: `POST /api/auth/logout`
- **Headers**: 
  - `Content-Type: application/json`
  - `Authorization: Bearer {token}`
- **Response** (200):
  ```json
  {
    "success": true,
    "message": "Logout successful"
  }
  ```

#### Get User Profile
- **Endpoint**: `GET /api/auth/user`
- **Headers**: 
  - `Content-Type: application/json`
  - `Authorization: Bearer {token}`
- **Response** (200):
  ```json
  {
    "success": true,
    "data": {
      "user": {
        "id": 1,
        "name": "John Doe",
        "email": "john@example.com",
        "created_at": "2023-01-01T00:00:00.000000Z",
        "updated_at": "2023-01-01T00:00:00.000000Z"
      }
    }
  }
  ```

### Produk CRUD

#### Create Produk
- **Endpoint**: `POST /api/produk/create`
- **Headers**: 
  - `Content-Type: application/json`
  - `Authorization: Bearer {token}`
- **Body**:
  ```json
  {
    "nama_produk": "Laptop",
    "harga": "15000000.00",
    "stok": 10,
    "kategori_id": 1
  }
  ```
- **Response** (201):
  ```json
  {
    "success": true,
    "message": "Produk created successfully",
    "data": {
      "id": 1,
      "nama_produk": "Laptop",
      "harga": "15000000.00",
      "stok": 10,
      "kategori_id": 1,
      "created_at": "2023-01-01T00:00:00.000000Z",
      "updated_at": "2023-01-01T00:00:00.000000Z"
    }
  }
  ```

#### Read All Produk
- **Endpoint**: `GET /api/produk/read`
- **Headers**: 
  - `Content-Type: application/json`
  - `Authorization: Bearer {token}`
- **Response** (200):
  ```json
  {
    "success": true,
    "data": [
      {
        "id": 1,
        "nama_produk": "Laptop",
        "harga": "15000000.00",
        "stok": 10,
        "kategori_id": 1,
        "created_at": "2023-01-01T00:00:00.000000Z",
        "updated_at": "2023-01-01T00:00:00.000000Z",
        "kategori": {
          "id": 1,
          "nama_kategori": "Elektronik"
        }
      }
    ]
  }
  ```

#### Update Produk
- **Endpoint**: `PUT /api/produk/update/{id}`
- **Headers**: 
  - `Content-Type: application/json`
  - `Authorization: Bearer {token}`
- **Body**:
  ```json
  {
    "nama_produk": "Laptop Gaming",
    "harga": "20000000.00",
    "stok": 5
  }
  ```
- **Response** (200):
  ```json
  {
    "success": true,
    "message": "Produk updated successfully",
    "data": {
      "id": 1,
      "nama_produk": "Laptop Gaming",
      "harga": "20000000.00",
      "stok": 5,
      "kategori_id": 1,
      "created_at": "2023-01-01T00:00:00.000000Z",
      "updated_at": "2023-01-01T01:00:00.000000Z"
    }
  }
  ```

#### Delete Produk
- **Endpoint**: `DELETE /api/produk/delete/{id}`
- **Headers**: 
  - `Content-Type: application/json`
  - `Authorization: Bearer {token}`
- **Response** (200):
  ```json
  {
    "success": true,
    "message": "Produk deleted successfully"
  }
  ```

### Kategori CRUD

#### Create Kategori
- **Endpoint**: `POST /api/kategori/create`
- **Headers**: 
  - `Content-Type: application/json`
  - `Authorization: Bearer {token}`
- **Body**:
  ```json
  {
    "nama_kategori": "Elektronik"
  }
  ```
- **Response** (201):
  ```json
  {
    "success": true,
    "message": "Kategori created successfully",
    "data": {
      "id": 1,
      "nama_kategori": "Elektronik",
      "created_at": "2023-01-01T00:00:00.000000Z",
      "updated_at": "2023-01-01T00:00:00.000000Z"
    }
  }
  ```

#### Read All Kategori
- **Endpoint**: `GET /api/kategori/read`
- **Headers**: 
  - `Content-Type: application/json`
  - `Authorization: Bearer {token}`
- **Response** (200):
  ```json
  {
    "success": true,
    "data": [
      {
        "id": 1,
        "nama_kategori": "Elektronik",
        "created_at": "2023-01-01T00:00:00.000000Z",
        "updated_at": "2023-01-01T00:00:00.000000Z",
        "produks_count": 3
      }
    ]
  }
  ```

#### Update Kategori
- **Endpoint**: `PUT /api/kategori/update/{id}`
- **Headers**: 
  - `Content-Type: application/json`
  - `Authorization: Bearer {token}`
- **Body**:
  ```json
  {
    "nama_kategori": "Elektronik & Gadget"
  }
  ```
- **Response** (200):
  ```json
  {
    "success": true,
    "message": "Kategori updated successfully",
    "data": {
      "id": 1,
      "nama_kategori": "Elektronik & Gadget",
      "created_at": "2023-01-01T00:00:00.000000Z",
      "updated_at": "2023-01-01T01:00:00.000000Z"
    }
  }
  ```

#### Delete Kategori
- **Endpoint**: `DELETE /api/kategori/delete/{id}`
- **Headers**: 
  - `Content-Type: application/json`
  - `Authorization: Bearer {token}`
- **Response** (200):
  ```json
  {
    "success": true,
    "message": "Kategori deleted successfully"
  }
  ```

### Pelanggan CRUD

#### Create Pelanggan
- **Endpoint**: `POST /api/pelanggan/create`
- **Headers**: 
  - `Content-Type: application/json`
  - `Authorization: Bearer {token}`
- **Body**:
  ```json
  {
    "nama_pelanggan": "Jane Doe",
    "email": "jane@example.com",
    "alamat": "Jl. Sudirman No. 123"
  }
  ```
- **Response** (201):
  ```json
  {
    "success": true,
    "message": "Pelanggan created successfully",
    "data": {
      "id": 1,
      "nama_pelanggan": "Jane Doe",
      "email": "jane@example.com",
      "alamat": "Jl. Sudirman No. 123",
      "created_at": "2023-01-01T00:00:00.000000Z",
      "updated_at": "2023-01-01T00:00:00.000000Z"
    }
  }
  ```

#### Read All Pelanggan
- **Endpoint**: `GET /api/pelanggan/read`
- **Headers**: 
  - `Content-Type: application/json`
  - `Authorization: Bearer {token}`
- **Response** (200):
  ```json
  {
    "success": true,
    "data": [
      {
        "id": 1,
        "nama_pelanggan": "Jane Doe",
        "email": "jane@example.com",
        "alamat": "Jl. Sudirman No. 123",
        "created_at": "2023-01-01T00:00:00.000000Z",
        "updated_at": "2023-01-01T00:00:00.000000Z"
      }
    ]
  }
  ```

#### Update Pelanggan
- **Endpoint**: `PUT /api/pelanggan/update/{id}`
- **Headers**: 
  - `Content-Type: application/json`
  - `Authorization: Bearer {token}`
- **Body**:
  ```json
  {
    "nama_pelanggan": "Jane Smith",
    "alamat": "Jl. Thamrin No. 456"
  }
  ```
- **Response** (200):
  ```json
  {
    "success": true,
    "message": "Pelanggan updated successfully",
    "data": {
      "id": 1,
      "nama_pelanggan": "Jane Smith",
      "email": "jane@example.com",
      "alamat": "Jl. Thamrin No. 456",
      "created_at": "2023-01-01T00:00:00.000000Z",
      "updated_at": "2023-01-01T01:00:00.000000Z"
    }
  }
  ```

#### Delete Pelanggan
- **Endpoint**: `DELETE /api/pelanggan/delete/{id}`
- **Headers**: 
  - `Content-Type: application/json`
  - `Authorization: Bearer {token}`
- **Response** (200):
  ```json
  {
    "success": true,
    "message": "Pelanggan deleted successfully"
  }
  ```

## Error Responses

### Validation Error (422)
```json
{
  "success": false,
  "message": "Validation failed",
  "errors": {
    "nama_produk": ["The nama produk field is required."],
    "email": ["The email must be a valid email address."]
  }
}
```

### Not Found (404)
```json
{
  "success": false,
  "message": "Produk not found"
}
```

### Unauthorized (401)
```json
{
  "message": "Unauthenticated."
}
```

## Installation & Setup

1. Clone the repository
2. Install dependencies: `composer install`
3. Copy environment file: `cp .env.example .env`
4. Generate application key: `php artisan key:generate`
5. Create database: `CREATE DATABASE crud_api_b;`
6. Configure database in `.env` file
7. Run migrations: `php artisan migrate`
8. Start development server: `php artisan serve`

## Testing

Run the test suite:
```bash
php artisan test
```

Run specific test file:
```bash
php artisan test tests/Feature/AuthTest
php artisan test tests/Feature/CrudTest
```

## Features

- ✅ Token-based authentication dengan Laravel Sanctum
- ✅ CRUD operations untuk Produk, Kategori, dan Pelanggan
- ✅ Input validation
- ✅ Error handling dengan HTTP status codes yang tepat
- ✅ JSON response format yang konsisten
- ✅ Model relationships (Kategori hasMany Produk, Produk belongsTo Kategori)
- ✅ Unit tests untuk semua fitur
- ✅ Protected routes dengan middleware

## Relationship

- Setiap produk memiliki satu kategori (`produk.kategori_id` → `kategori.id`)
- Setiap kategori bisa memiliki banyak produk
- Pelanggan tidak memiliki relasi dengan tabel lain