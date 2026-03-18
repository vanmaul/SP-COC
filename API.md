# API DOCUMENTATION - OCMS

## 🔗 BASE URL
```
Development: http://localhost:8000
Production: https://yourdomain.com
```

## 🔐 AUTHENTICATION

Semua API endpoint memerlukan autentikasi menggunakan Laravel Sanctum.

### Headers Required:
```
Accept: application/json
Content-Type: application/json
Authorization: Bearer {token}
```

## 📋 API ENDPOINTS

### 1. AUTHENTICATION

#### Login
```http
POST /api/login
```

**Request Body:**
```json
{
  "username": "superadmin",
  "password": "password"
}
```

**Response:**
```json
{
  "success": true,
  "data": {
    "token": "1|abc123...",
    "user": {
      "id": 1,
      "username": "superadmin",
      "name": "Super Administrator",
      "email": "superadmin@ocms.com",
      "roles": ["super_admin"]
    }
  }
}
```

#### Logout
```http
POST /api/logout
```

---

### 2. SURAT PERMINTAAN

#### Get All SP
```http
GET /api/surat-permintaan
```

**Query Parameters:**
- `page` (int): Page number
- `per_page` (int): Items per page (default: 15)
- `status` (string): Filter by status
- `cabang_id` (int): Filter by cabang
- `search` (string): Search by nomor_sp or keperluan

**Response:**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "nomor_sp": "SP/OC/2026/0001",
      "tanggal": "2026-02-26",
      "status": "diajukan",
      "status_text": "Diajukan",
      "cabang": {
        "id": 1,
        "nama_cabang": "Cabang Jakarta Pusat"
      },
      "total_items": 5,
      "created_at": "2026-02-26T10:00:00.000000Z"
    }
  ],
  "meta": {
    "current_page": 1,
    "total": 25,
    "per_page": 15
  }
}
```

#### Get SP Detail
```http
GET /api/surat-permintaan/{id}
```

**Response:**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "nomor_sp": "SP/OC/2026/0001",
    "tanggal": "2026-02-26",
    "status": "diajukan",
    "keperluan": "Kebutuhan operasional bulan Maret",
    "catatan": null,
    "cabang": {
      "id": 1,
      "nama_cabang": "Cabang Jakarta Pusat",
      "alamat": "Jl. Sudirman No. 123"
    },
    "user": {
      "id": 5,
      "name": "User Cabang Jakarta Pusat"
    },
    "details": [
      {
        "id": 1,
        "barang": {
          "id": 1,
          "kode_barang": "BRG-001",
          "nama_barang": "Pulpen Hitam",
          "satuan": {
            "nama_satuan": "Pieces"
          }
        },
        "qty_diminta": 100,
        "qty_disetujui": null,
        "keterangan": null
      }
    ],
    "timeline": [
      {
        "status": "draft",
        "user": "User Cabang",
        "timestamp": "2026-02-26T09:00:00.000000Z"
      },
      {
        "status": "diajukan",
        "user": "User Cabang",
        "timestamp": "2026-02-26T10:00:00.000000Z"
      }
    ]
  }
}
```

#### Create SP
```http
POST /api/surat-permintaan
```

**Request Body:**
```json
{
  "tanggal": "2026-02-26",
  "cabang_id": 1,
  "divisi_id": 1,
  "keperluan": "Kebutuhan operasional",
  "tanggal_dibutuhkan": "2026-03-01",
  "catatan": "Urgent",
  "details": [
    {
      "barang_id": 1,
      "qty_diminta": 100,
      "keterangan": "Untuk kantor pusat"
    },
    {
      "barang_id": 2,
      "qty_diminta": 50,
      "keterangan": null
    }
  ]
}
```

**Response:**
```json
{
  "success": true,
  "message": "Surat Permintaan berhasil dibuat",
  "data": {
    "id": 1,
    "nomor_sp": "SP/OC/2026/0001",
    "status": "draft"
  }
}
```

#### Submit SP
```http
POST /api/surat-permintaan/{id}/submit
```

**Response:**
```json
{
  "success": true,
  "message": "Surat Permintaan berhasil diajukan"
}
```

#### Approve by Kepala Divisi
```http
POST /api/surat-permintaan/{id}/approve-kadiv
```

**Request Body:**
```json
{
  "catatan": "Disetujui sesuai kebutuhan"
}
```

#### Approve by Manager
```http
POST /api/surat-permintaan/{id}/approve-manager
```

**Request Body:**
```json
{
  "catatan": "Disetujui",
  "approved_qty": {
    "1": 80,  // detail_id: qty_disetujui
    "2": 50
  }
}
```

#### Revise SP
```http
POST /api/surat-permintaan/{id}/revise
```

**Request Body:**
```json
{
  "catatan_revisi": "Mohon perbaiki quantity pada item pertama"
}
```

#### Reject SP
```http
POST /api/surat-permintaan/{id}/reject
```

**Request Body:**
```json
{
  "alasan_penolakan": "Budget tidak mencukupi untuk periode ini"
}
```

---

### 3. SURAT JALAN

#### Get All Surat Jalan
```http
GET /api/surat-jalan
```

#### Get Detail
```http
GET /api/surat-jalan/{id}
```

#### Create from SP
```http
POST /api/surat-jalan
```

**Request Body:**
```json
{
  "surat_permintaan_id": 1,
  "penerima_nama": "Ahmad Yani",
  "penerima_jabatan": "Supervisor",
  "kendaraan": "Mobil Box",
  "no_polisi": "B 1234 XYZ",
  "supir": "Budi"
}
```

#### Verify QR Code
```http
GET /api/surat-jalan/verify/{qr_code}
```

---

### 4. BARANG (MASTER DATA)

#### Get All Barang
```http
GET /api/barang
```

**Query Parameters:**
- `kategori_id` (int)
- `search` (string)
- `low_stock` (boolean): Filter barang stok rendah

**Response:**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "kode_barang": "BRG-001",
      "nama_barang": "Pulpen Hitam",
      "kategori": {
        "nama_kategori": "Alat Tulis Kantor"
      },
      "satuan": {
        "nama_satuan": "Pieces"
      },
      "stok": 500,
      "minimal_stok": 100,
      "is_low_stock": false,
      "lokasi_gudang": "Rak A1"
    }
  ]
}
```

#### Get Barang Detail
```http
GET /api/barang/{id}
```

#### Get Stock History
```http
GET /api/barang/{id}/stock-history
```

---

### 5. DASHBOARD STATS

#### Get Dashboard Data
```http
GET /api/dashboard
```

**Response:** (Varies by role)
```json
{
  "success": true,
  "data": {
    "total_sp": 150,
    "total_sp_pending": 25,
    "total_cabang": 10,
    "low_stock_count": 5,
    "sp_by_status": {
      "draft": 10,
      "diajukan": 15,
      "disetujui_manager": 8
    }
  }
}
```

---

### 6. NOTIFICATIONS

#### Get User Notifications
```http
GET /api/notifications
```

**Response:**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "type": "info",
      "title": "Surat Permintaan Baru",
      "message": "SP SP/OC/2026/0001 menunggu approval Anda",
      "link": "/surat-permintaan/1",
      "is_read": false,
      "created_at": "2026-02-26T10:00:00.000000Z"
    }
  ],
  "unread_count": 5
}
```

#### Mark as Read
```http
POST /api/notifications/{id}/read
```

#### Mark All as Read
```http
POST /api/notifications/read-all
```

---

### 7. REPORTS

#### SP Report
```http
GET /api/reports/surat-permintaan
```

**Query Parameters:**
- `start_date` (date)
- `end_date` (date)
- `cabang_id` (int)
- `status` (string)
- `export` (string): pdf|excel

#### Stock Report
```http
GET /api/reports/stock
```

**Query Parameters:**
- `kategori_id` (int)
- `low_stock_only` (boolean)
- `export` (string): pdf|excel

---

## 📊 RESPONSE CODES

| Code | Description |
|------|-------------|
| 200 | Success |
| 201 | Created |
| 400 | Bad Request |
| 401 | Unauthorized |
| 403 | Forbidden |
| 404 | Not Found |
| 422 | Validation Error |
| 500 | Internal Server Error |

## ⚠️ ERROR RESPONSE FORMAT

```json
{
  "success": false,
  "message": "Error message",
  "errors": {
    "field_name": [
      "Validation error message"
    ]
  }
}
```

## 🔒 RATE LIMITING

- **Rate Limit:** 60 requests per minute per user
- **Header:** `X-RateLimit-Limit`, `X-RateLimit-Remaining`

## 📝 PAGINATION

All list endpoints support pagination:

**Query Parameters:**
- `page` (int): Current page
- `per_page` (int): Items per page (max: 100)

**Response includes:**
```json
{
  "meta": {
    "current_page": 1,
    "from": 1,
    "to": 15,
    "total": 150,
    "per_page": 15,
    "last_page": 10
  },
  "links": {
    "first": "...",
    "last": "...",
    "prev": null,
    "next": "..."
  }
}
```

## 🧪 TESTING

### cURL Example:
```bash
curl -X GET \
  http://localhost:8000/api/surat-permintaan \
  -H 'Accept: application/json' \
  -H 'Authorization: Bearer YOUR_TOKEN'
```

### Postman Collection:
Import `postman_collection.json` (jika tersedia)

---

**Note:** API masih dalam tahap development. Dokumentasi ini akan diupdate seiring perkembangan.
