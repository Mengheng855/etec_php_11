# E-Commerce API Documentation

Base URL: `/api`

All routes (except `/auth/*`) require authentication with a Bearer Token.

---

## 1. Authentication

### Register
- **Endpoint**: `/auth/register`
- **Method**: `POST`
- **Description**: Register a new user.

**Request Body:**
```json
{
  "name": "string (required, max:255)",
  "email": "string (required, email, max:255)",
  "password": "string (required, min:8)"
}
```

**Response (201 Created):**
```json
{
  "message": "User created successfully",
  "user": {
    "id": 1,
    "name": "...",
    "email": "...",
    "created_at": "...",
    "updated_at": "..."
  }
}
```

### Login
- **Endpoint**: `/auth/login`
- **Method**: `POST`
- **Description**: Authenticate a user and return a token.

**Request Body:**
```json
{
  "email": "string (required, email)",
  "password": "string (required, min:8)"
}
```

**Response (200 OK):**
```json
{
  "access_token": "...",
  "refresh_token": "...",
  "token_type": "bearer"
}
```

**Error Response (401 Unauthorized):**
```json
{
  "message": "Invalid email or password"
}
```

---

## 2. Users

### Get All Users
- **Endpoint**: `/users`
- **Method**: `GET`
- **Headers**: `Authorization: Bearer {token}`

**Response (200 OK):**
```json
{
  "msg": "get data success",
  "data": [
    {
      "id": 1,
      "name": "...",
      "email": "..."
    }
  ]
}
```

---

## 3. Categories

### Get Categories
- **Endpoint**: `/categories`
- **Method**: `GET`
- **Headers**: `Authorization: Bearer {token}`

**Response (200 OK):**
```json
{
  "msg": "get data success",
  "data": [
    {
      "id": 1,
      "cate_name": "...",
      "user_id": 1
    }
  ]
}
```

### Add Category
- **Endpoint**: `/add-category`
- **Method**: `POST`
- **Headers**: `Authorization: Bearer {token}`

**Request Body:**
```json
{
  "name": "string (required, unique)"
}
```

**Response (201 Created):**
```json
{
  "message": "Category created successfully",
  "category": {
    "id": 1,
    "cate_name": "...",
    "user_id": 1
  }
}
```

### Update Category
- **Endpoint**: `/update-category/{id}`
- **Method**: `POST`
- **Headers**: `Authorization: Bearer {token}`

**Request Body:**
```json
{
  "name": "string (required, unique)"
}
```

**Response (200 OK):**
```json
{
  "message": "Category updated successfully",
  "category": { ... }
}
```

### Delete Category
- **Endpoint**: `/delete-category/{id}`
- **Method**: `DELETE`
- **Headers**: `Authorization: Bearer {token}`

**Response (200 OK):**
```json
{
  "message": "Category deleted successfully"
}
```

---

## 4. Brands

### Get Brands
- **Endpoint**: `/brands`
- **Method**: `GET`
- **Headers**: `Authorization: Bearer {token}`

**Response (200 OK):**
```json
{
  "message": "get data successfully",
  "brand": [
    {
      "id": 1,
      "brand_name": "...",
      "cate_id": 1,
      "user_id": 1
    }
  ]
}
```

### Add Brand
- **Endpoint**: `/add-brand`
- **Method**: `POST`
- **Headers**: `Authorization: Bearer {token}`

**Request Body:**
```json
{
  "brand_name": "string (required, max:50)",
  "cate_id": "integer (required)"
}
```

**Response (201 Created):**
```json
{
  "message": "Brand created successfully",
  "brand": { ... }
}
```

### Update Brand
- **Endpoint**: `/update-brand/{id}`
- **Method**: `POST`
- **Headers**: `Authorization: Bearer {token}`

**Request Body:**
```json
{
  "brand_name": "string (required, max:50)",
  "cate_id": "integer (required)"
}
```

**Response (200 OK):**
```json
{
  "message": "Brand updated successfully",
  "brand": { ... }
}
```

### Delete Brand
- **Endpoint**: `/delete-brand/{id}`
- **Method**: `DELETE`
- **Headers**: `Authorization: Bearer {token}`

**Response (200 OK):**
```json
{
  "message": "Brand deleted successfully"
}
```

---

## 5. Products

### Get Products
- **Endpoint**: `/products`
- **Method**: `GET`
- **Headers**: `Authorization: Bearer {token}`

**Response (200 OK):**
```json
{
  "message": "get data successfully",
  "product": [
    {
      "id": 1,
      "pro_name": "...",
      "qty": 10,
      "price": 100.0,
      "description": "...",
      "image": "url",
      "cate_id": 1,
      "brand_id": 1,
      "user_id": 1
    }
  ]
}
```

### Add Product
- **Endpoint**: `/add-product`
- **Method**: `POST`
- **Headers**: `Authorization: Bearer {token}`, `Content-Type: multipart/form-data`

**Request Body (form-data):**
- `pro_name`: string (required, max:50)
- `qty`: integer (required)
- `price`: numeric (required)
- `description`: string (required)
- `image`: file (required, image jpeg/png/jpg/gif max:2048)
- `cate_id`: integer (required, exists in categories)
- `brand_id`: integer (required, exists in brands)

**Response (201 Created):**
```json
{
  "message": "Product created successfully",
  "product": { ... }
}
```

### Update Product
- **Endpoint**: `/update-product/{id}`
- **Method**: `POST`
- **Headers**: `Authorization: Bearer {token}`, `Content-Type: multipart/form-data`

**Request Body (form-data):**
- `pro_name`: string (required, max:50)
- `qty`: integer (required)
- `price`: numeric (required)
- `description`: string (required)
- `image`: file (required, image jpeg/png/jpg/gif max:2048)
- `cate_id`: integer (required, exists in categories)
- `brand_id`: integer (required, exists in brands)

**Response (200 OK):**
```json
{
  "message": "Product updated successfully",
  "product": { ... }
}
```

### Delete Product
- **Endpoint**: `/delete-product/{id}`
- **Method**: `DELETE`
- **Headers**: `Authorization: Bearer {token}`

**Response (200 OK):**
```json
{
  "message": "Product deleted successfully"
}
```
