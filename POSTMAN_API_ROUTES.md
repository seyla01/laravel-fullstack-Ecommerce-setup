# API Routes for Postman Testing

## Base URL
```
http://localhost/api
```

## Authentication
**Note:** Protected routes require Bearer Token authentication. Get token from login/register endpoints.

---

## 1. Authentication Routes (Public)

### Login
- **URL:** `POST /api/login`
- **Headers:** `Content-Type: application/json`
- **Body (JSON):**
```json
{
    "email": "user@example.com",
    "password": "password"
}
```
- **Response:** Returns user data and access token

### Register
- **URL:** `POST /api/register`
- **Headers:** `Content-Type: application/json`
- **Body (JSON):**
```json
{
    "name": "John Doe",
    "email": "user@example.com",
    "password": "password",
    "password_confirmation": "password"
}
```
- **Response:** Returns user data and access token

---

## 2. Product Routes

### Get All Products (Public)
- **URL:** `GET /api/products`
- **Headers:** None required
- **Response:** List of all products

### Get Single Product (Public)
- **URL:** `GET /api/products/{id}`
- **Example:** `GET /api/products/1`
- **Headers:** None required
- **Response:** Single product details

### Get Product Detail (Public)
- **URL:** `GET /api/product/{id}`
- **Example:** `GET /api/product/1`
- **Headers:** None required
- **Response:** Detailed product information

### Create Product (Protected - Auth Required)
- **URL:** `POST /api/products`
- **Headers:** 
  - `Content-Type: application/json`
  - `Authorization: Bearer {token}`
- **Body (JSON):**
```json
{
    "name": "Product Name",
    "description": "Product description",
    "price": 99.99,
    "category_id": 1,
    "stock": 100,
    "image": "image_url"
}
```

### Update Product (Protected - Auth Required)
- **URL:** `PUT /api/products/{id}`
- **Example:** `PUT /api/products/1`
- **Headers:** 
  - `Content-Type: application/json`
  - `Authorization: Bearer {token}`
- **Body (JSON):**
```json
{
    "name": "Updated Product Name",
    "price": 149.99
}
```

### Delete Product (Protected - Auth Required)
- **URL:** `DELETE /api/products/{id}`
- **Example:** `DELETE /api/products/1`
- **Headers:** `Authorization: Bearer {token}`

---

## 3. Category Routes

### Get All Categories (Public)
- **URL:** `GET /api/categories`
- **Headers:** None required
- **Response:** List of all categories

### Get Single Category (Public)
- **URL:** `GET /api/categories/{id}`
- **Example:** `GET /api/categories/1`
- **Headers:** None required

### Create Category (Protected - Auth Required)
- **URL:** `POST /api/categories`
- **Headers:** 
  - `Content-Type: application/json`
  - `Authorization: Bearer {token}`
- **Body (JSON):**
```json
{
    "name": "Category Name",
    "description": "Category description"
}
```

### Update Category (Protected - Auth Required)
- **URL:** `PUT /api/categories/{id}`
- **Example:** `PUT /api/categories/1`
- **Headers:** 
  - `Content-Type: application/json`
  - `Authorization: Bearer {token}`
- **Body (JSON):**
```json
{
    "name": "Updated Category Name"
}
```

### Delete Category (Protected - Auth Required)
- **URL:** `DELETE /api/categories/{id}`
- **Example:** `DELETE /api/categories/1`
- **Headers:** `Authorization: Bearer {token}`

---

## 4. Olfactory Family Routes

### Get All Olfactory Families (Public)
- **URL:** `GET /api/olfactory-families`
- **Headers:** None required

### Get Single Olfactory Family (Public)
- **URL:** `GET /api/olfactory-families/{id}`
- **Example:** `GET /api/olfactory-families/1`

### Create Olfactory Family (Protected - Auth Required)
- **URL:** `POST /api/olfactory-families`
- **Headers:** 
  - `Content-Type: application/json`
  - `Authorization: Bearer {token}`
- **Body (JSON):**
```json
{
    "name": "Floral",
    "description": "Floral scent family"
}
```

### Update Olfactory Family (Protected - Auth Required)
- **URL:** `PUT /api/olfactory-families/{id}`
- **Headers:** 
  - `Content-Type: application/json`
  - `Authorization: Bearer {token}`

### Delete Olfactory Family (Protected - Auth Required)
- **URL:** `DELETE /api/olfactory-families/{id}`
- **Headers:** `Authorization: Bearer {token}`

---

## 5. Shop Routes (Public)

### Get Shop Data
- **URL:** `GET /api/shop`
- **Headers:** None required
- **Response:** Shop information and products

---

## 6. Home Routes (Public)

### Get Home Data
- **URL:** `GET /api/home`
- **Headers:** None required
- **Response:** Homepage data (featured products, categories, etc.)

---

## 7. Cart Routes (Protected - Auth Required)

### Get User Carts
- **URL:** `GET /api/carts`
- **Headers:** `Authorization: Bearer {token}`
- **Response:** List of user's carts

### Get Single Cart
- **URL:** `GET /api/carts/{id}`
- **Example:** `GET /api/carts/1`
- **Headers:** `Authorization: Bearer {token}`

---

## 8. Order Routes (Protected - Auth Required)

### Get All Orders
- **URL:** `GET /api/orders`
- **Headers:** `Authorization: Bearer {token}`
- **Response:** List of user's orders

### Get Single Order
- **URL:** `GET /api/orders/{id}`
- **Example:** `GET /api/orders/1`
- **Headers:** `Authorization: Bearer {token}`

### Create Order
- **URL:** `POST /api/orders`
- **Headers:** 
  - `Content-Type: application/json`
  - `Authorization: Bearer {token}`
- **Body (JSON):**
```json
{
    "cart_id": 1,
    "shipping_address": "123 Street, City, Country",
    "payment_method": "credit_card"
}
```

### Update Order
- **URL:** `PUT /api/orders/{id}`
- **Example:** `PUT /api/orders/1`
- **Headers:** 
  - `Content-Type: application/json`
  - `Authorization: Bearer {token}`

### Update Order Status
- **URL:** `PUT /api/orders/{id}/status`
- **Example:** `PUT /api/orders/1/status`
- **Headers:** 
  - `Content-Type: application/json`
  - `Authorization: Bearer {token}`
- **Body (JSON):**
```json
{
    "status": "shipped"
}
```

### Delete Order
- **URL:** `DELETE /api/orders/{id}`
- **Example:** `DELETE /api/orders/1`
- **Headers:** `Authorization: Bearer {token}`

---

## 9. Profile Routes (Protected - Auth Required)

### Get User Profile
- **URL:** `GET /api/profiles`
- **Headers:** `Authorization: Bearer {token}`
- **Response:** User profile data

### Get Single Profile
- **URL:** `GET /api/profiles/{id}`
- **Example:** `GET /api/profiles/1`
- **Headers:** `Authorization: Bearer {token}`

---

## 10. Review Routes (Protected - Auth Required)

### Get All Reviews
- **URL:** `GET /api/reviews`
- **Headers:** `Authorization: Bearer {token}`
- **Response:** List of reviews

### Get Single Review
- **URL:** `GET /api/reviews/{id}`
- **Example:** `GET /api/reviews/1`
- **Headers:** `Authorization: Bearer {token}`

### Create Review
- **URL:** `POST /api/reviews`
- **Headers:** 
  - `Content-Type: application/json`
  - `Authorization: Bearer {token}`
- **Body (JSON):**
```json
{
    "product_id": 1,
    "rating": 5,
    "comment": "Great product!"
}
```

### Update Review
- **URL:** `PUT /api/reviews/{id}`
- **Example:** `PUT /api/reviews/1`
- **Headers:** 
  - `Content-Type: application/json`
  - `Authorization: Bearer {token}`

### Approve Review (Admin Only)
- **URL:** `PUT /api/reviews/{id}/approve`
- **Example:** `PUT /api/reviews/1/approve`
- **Headers:** 
  - `Authorization: Bearer {admin_token}`
  - Requires admin role

### Reject Review (Admin Only)
- **URL:** `PUT /api/reviews/{id}/reject`
- **Example:** `PUT /api/reviews/1/reject`
- **Headers:** 
  - `Authorization: Bearer {admin_token}`
  - Requires admin role

### Delete Review
- **URL:** `DELETE /api/reviews/{id}`
- **Example:** `DELETE /api/reviews/1`
- **Headers:** `Authorization: Bearer {token}`

---

## 11. Wishlist Routes (Protected - Auth Required)

### Get User Wishlist
- **URL:** `GET /api/wishlists`
- **Headers:** `Authorization: Bearer {token}`
- **Response:** List of wishlist items

### Get Single Wishlist Item
- **URL:** `GET /api/wishlists/{id}`
- **Example:** `GET /api/wishlists/1`
- **Headers:** `Authorization: Bearer {token}`

---

## 12. Checkout Routes (Protected - Auth Required)

### Get Checkouts
- **URL:** `GET /api/checkouts`
- **Headers:** `Authorization: Bearer {token}`

### Create Checkout
- **URL:** `POST /api/checkouts`
- **Headers:** 
  - `Content-Type: application/json`
  - `Authorization: Bearer {token}`
- **Body (JSON):**
```json
{
    "cart_id": 1,
    "shipping_address": "123 Street, City, Country",
    "payment_method": "credit_card"
}
```

---

## 13. Payment Routes (Protected - Auth Required)

### Get Payments
- **URL:** `GET /api/payments`
- **Headers:** `Authorization: Bearer {token}`

### Create Payment
- **URL:** `POST /api/payments`
- **Headers:** 
  - `Content-Type: application/json`
  - `Authorization: Bearer {token}`
- **Body (JSON):**
```json
{
    "order_id": 1,
    "amount": 99.99,
    "payment_method": "credit_card",
    "transaction_id": "txn_123456"
}
```

---

## 14. User Feature Routes (Protected - Auth Required)

### Get User Dashboard
- **URL:** `GET /api/user/dashboard`
- **Headers:** `Authorization: Bearer {token}`
- **Response:** Dashboard data for user

### Get User Profile
- **URL:** `GET /api/user/profile`
- **Headers:** `Authorization: Bearer {token}`

### Update User Profile
- **URL:** `PUT /api/user/profile`
- **Headers:** 
  - `Content-Type: application/json`
  - `Authorization: Bearer {token}`
- **Body (JSON):**
```json
{
    "name": "John Doe",
    "email": "john@example.com",
    "phone": "1234567890"
}
```

---

## 15. Admin Routes (Protected - Auth Required, Admin Role)

### Get Admin Dashboard
- **URL:** `GET /api/admin/dashboard`
- **Headers:** `Authorization: Bearer {admin_token}`
- **Response:** Admin dashboard statistics

### Get All Users (Admin Only)
- **URL:** `GET /api/admin/users`
- **Headers:** `Authorization: Bearer {admin_token}`

### Get All Orders (Admin Only)
- **URL:** `GET /api/admin/orders`
- **Headers:** `Authorization: Bearer {admin_token}`

### Delete User (Admin Only)
- **URL:** `DELETE /api/admin/users/{id}`
- **Example:** `DELETE /api/admin/users/1`
- **Headers:** `Authorization: Bearer {admin_token}`

### Update Order Status (Admin Only)
- **URL:** `PUT /api/admin/orders/{id}/status`
- **Example:** `PUT /api/admin/orders/1/status`
- **Headers:** 
  - `Content-Type: application/json`
  - `Authorization: Bearer {admin_token}`
- **Body (JSON):**
```json
{
    "status": "delivered"
}
```

---

## 16. User Management Routes (Protected - Admin Only)

### Get All Users
- **URL:** `GET /api/users`
- **Headers:** `Authorization: Bearer {admin_token}`

### Get Single User
- **URL:** `GET /api/users/{id}`
- **Example:** `GET /api/users/1`
- **Headers:** `Authorization: Bearer {admin_token}`

### Create User
- **URL:** `POST /api/users`
- **Headers:** 
  - `Content-Type: application/json`
  - `Authorization: Bearer {admin_token}`
- **Body (JSON):**
```json
{
    "name": "New User",
    "email": "newuser@example.com",
    "password": "password",
    "role": "user"
}
```

### Update User
- **URL:** `PUT /api/users/{id}`
- **Example:** `PUT /api/users/1`
- **Headers:** 
  - `Content-Type: application/json`
  - `Authorization: Bearer {admin_token}`

### Update User Role
- **URL:** `PUT /api/users/{id}/role`
- **Example:** `PUT /api/users/1/role`
- **Headers:** 
  - `Content-Type: application/json`
  - `Authorization: Bearer {admin_token}`
- **Body (JSON):**
```json
{
    "role": "admin"
}
```

### Delete User
- **URL:** `DELETE /api/users/{id}`
- **Example:** `DELETE /api/users/1`
- **Headers:** `Authorization: Bearer {admin_token}`

---

## 17. Settings Routes (Protected - Admin Only)

### Get All Settings
- **URL:** `GET /api/settings`
- **Headers:** `Authorization: Bearer {admin_token}`

### Get Settings by Group
- **URL:** `GET /api/settings/group/{group}`
- **Example:** `GET /api/settings/group/general`
- **Headers:** `Authorization: Bearer {admin_token}`

### Get Single Setting
- **URL:** `GET /api/settings/{id}`
- **Example:** `GET /api/settings/1`
- **Headers:** `Authorization: Bearer {admin_token}`

### Create Setting
- **URL:** `POST /api/settings`
- **Headers:** 
  - `Content-Type: application/json`
  - `Authorization: Bearer {admin_token}`
- **Body (JSON):**
```json
{
    "key": "site_name",
    "value": "My Ecommerce Site",
    "group": "general"
}
```

### Update Setting
- **URL:** `PUT /api/settings/{id}`
- **Example:** `PUT /api/settings/1`
- **Headers:** 
  - `Content-Type: application/json`
  - `Authorization: Bearer {admin_token}`

### Delete Setting
- **URL:** `DELETE /api/settings/{id}`
- **Example:** `DELETE /api/settings/1`
- **Headers:** `Authorization: Bearer {admin_token}`

---

## Postman Setup Instructions

### Step 1: Create a New Collection
1. Open Postman
2. Click "New" → "Collection"
3. Name it "Ecommerce API"
4. Click "Create"

### Step 2: Set Up Environment Variables
1. Click "Environments" in the left sidebar
2. Click "Create Environment"
3. Name it "Ecommerce Local"
4. Add the following variables:
   - `base_url`: `http://localhost/api`
   - `token`: (leave empty for now)
   - `admin_token`: (leave empty for now)
5. Click "Save"

### Step 3: Create Auth Helper Request
1. Create a new request in your collection
2. Name it "Login - Get Token"
3. Set method to `POST`
4. Set URL to `{{base_url}}/login`
5. Go to "Body" → "raw" → "JSON"
6. Add login credentials:
```json
{
    "email": "admin@example.com",
    "password": "password"
}
```
7. Go to "Tests" tab and add this script to auto-save token:
```javascript
var jsonData = pm.response.json();
if (jsonData.token) {
    pm.environment.set("token", jsonData.token);
}
```
8. Save the request

### Step 4: Test Authentication Flow
1. Select "Ecommerce Local" environment from the dropdown (top right)
2. Run the "Login - Get Token" request
3. The token will be automatically saved to the environment variable

### Step 5: Use Token in Protected Routes
For all protected routes, add this header:
```
Authorization: Bearer {{token}}
```

### Step 6: Test Public Routes First
Start with public routes to verify the API is working:
- `GET {{base_url}}/products`
- `GET {{base_url}}/categories`
- `GET {{base_url}}/home`

### Step 7: Test Protected Routes
After getting a token, test protected routes:
- `GET {{base_url}}/carts`
- `GET {{base_url}}/orders`
- `POST {{base_url}}/reviews`

---

## Quick Test Checklist

### Public Routes (No Auth Required)
- [ ] `GET /api/products` - Get all products
- [ ] `GET /api/products/1` - Get single product
- [ ] `GET /api/categories` - Get all categories
- [ ] `GET /api/home` - Get home data
- [ ] `GET /api/shop` - Get shop data

### Authentication
- [ ] `POST /api/register` - Register new user
- [ ] `POST /api/login` - Login and get token

### Protected Routes (Require Token)
- [ ] `GET /api/carts` - Get user carts
- [ ] `GET /api/orders` - Get user orders
- [ ] `POST /api/orders` - Create new order
- [ ] `GET /api/wishlists` - Get wishlist
- [ ] `GET /api/user/profile` - Get user profile

### Admin Routes (Require Admin Token)
- [ ] `GET /api/admin/dashboard` - Get admin dashboard
- [ ] `GET /api/admin/users` - Get all users
- [ ] `GET /api/admin/orders` - Get all orders

---

## Notes

1. **Authentication:** All protected routes require a Bearer token in the Authorization header
2. **Admin Routes:** Routes marked as "Admin Only" require the user to have admin role
3. **Base URL:** The API is accessible at `http://localhost/api` (as per .env configuration)
4. **Content-Type:** Use `application/json` for all POST/PUT requests
5. **CORS:** CORS is configured in the backend, so you can test from Postman without issues

---

## Troubleshooting

### 401 Unauthorized
- Check if you're sending the Authorization header
- Verify the token is correct and not expired
- Make sure you're using `Bearer {token}` format

### 404 Not Found
- Verify the URL is correct
- Check if the route exists in the API routes file
- Ensure you're using the correct HTTP method (GET, POST, PUT, DELETE)

### 500 Internal Server Error
- Check APP_DEBUG=true in .env for detailed error messages
- Verify database connection
- Check Laravel logs in `storage/logs/laravel.log`

---

## Starting the Backend Server

If the backend is not running, start it with:

```bash
cd ecommerce-system/backend
php artisan serve
```

The API will be available at `http://localhost:8000/api`

---

## Import to Postman

You can import this collection into Postman:
1. Copy all the routes above
2. In Postman, click "Import"
3. Paste the routes or create them manually using this guide

Happy Testing! 🚀