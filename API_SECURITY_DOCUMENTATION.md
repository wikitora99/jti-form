# API Security Documentation

## Overview

The `/api/document-requests` GET endpoint is now protected with API key authentication and rate limiting.

## Security Features

1. **API Key Authentication**: Clients must provide a valid API key via the `X-API-KEY` HTTP header
2. **Rate Limiting**: 10 requests per minute per IP address

## Setup

### 1. Add API Key to Environment

Add the following line to your `.env` file:

```env
API_KEY=your-secret-api-key-here
```

**Important**: Generate a strong, random API key. You can use PHP to generate one:

```bash
php -r "echo bin2hex(random_bytes(32));"
```

Example:
```env
API_KEY=a1b2c3d4e5f6g7h8i9j0k1l2m3n4o5p6q7r8s9t0u1v2w3x4y5z6
```

### 2. Restart Development Server

After updating the `.env` file, restart your Laravel development server:

```bash
php artisan serve
```

## Usage Examples

### Successful Request

```bash
curl -X GET "http://localhost:8000/api/document-requests" \
  -H "X-API-KEY: a1b2c3d4e5f6g7h8i9j0k1l2m3n4o5p6q7r8s9t0u1v2w3x4y5z6"
```

**Response (200 OK):**
```json
{
  "status": "success",
  "message": "Document requests retrieved successfully",
  "data": {
    "current_page": 1,
    "per_page": 10,
    "total": 50,
    "items": [
      {
        "id": 1,
        "person_name": "John Doe",
        "company_name": "Acme Corp",
        "email": "john@example.com",
        "created_at": "2026-01-19T06:00:00.000000Z",
        "updated_at": "2026-01-19T06:00:00.000000Z"
      }
    ]
  }
}
```

### Error Responses

#### 1. Missing API Key (401 Unauthorized)

**Request:**
```bash
curl -X GET "http://localhost:8000/api/document-requests"
```

**Response (401 Unauthorized):**
```json
{
  "status": "error",
  "message": "API key is required"
}
```

#### 2. Invalid API Key (403 Forbidden)

**Request:**
```bash
curl -X GET "http://localhost:8000/api/document-requests" \
  -H "X-API-KEY: invalid-api-key"
```

**Response (403 Forbidden):**
```json
{
  "status": "error",
  "message": "Invalid API key"
}
```

#### 3. Rate Limit Exceeded (429 Too Many Requests)

**Request (after 10 requests within 1 minute):**
```bash
curl -X GET "http://localhost:8000/api/document-requests" \
  -H "X-API-KEY: a1b2c3d4e5f6g7h8i9j0k1l2m3n4o5p6q7r8s9t0u1v2w3x4y5z6"
```

**Response (429 Too Many Requests):**
```json
{
  "message": "Too many attempts."
}
```

#### 4. API Key Not Configured (500 Internal Server Error)

If `API_KEY` is not set in `.env`:

**Response (500 Internal Server Error):**
```json
{
  "status": "error",
  "message": "API key not configured on server"
}
```

## Additional Examples

### Request with Query Parameters

```bash
curl -X GET "http://localhost:8000/api/document-requests?per_page=5" \
  -H "X-API-KEY: a1b2c3d4e5f6g7h8i9j0k1l2m3n4o5p6q7r8s9t0u1v2w3x4y5z6"
```

### Request from Different Pages

```bash
curl -X GET "http://localhost:8000/api/document-requests?page=2" \
  -H "X-API-KEY: a1b2c3d4e5f6g7h8i9j0k1l2m3n4o5p6q7r8s9t0u1v2w3x4y5z6"
```

## Testing Rate Limiting

To test the rate limiting, you can quickly send multiple requests:

```bash
for i in {1..11}; do
  echo "Request $i:"
  curl -X GET "http://localhost:8000/api/document-requests" \
    -H "X-API-KEY: a1b2c3d4e5f6g7h8i9j0k1l2m3n4o5p6q7r8s9t0u1v2w3x4y5z6" \
    -w "\nHTTP Status: %{http_code}\n" \
    -s
  echo ""
done
```

Expected output:
- First 10 requests: 200 OK
- 11th request: 429 Too Many Requests

## Implementation Details

### Middleware: [`ApiKeyMiddleware`](app/Http/Middleware/ApiKeyMiddleware.php)

The middleware performs the following checks:

1. Verifies that `API_KEY` is configured in `.env`
2. Checks for the presence of `X-API-KEY` header
3. Validates that the provided API key matches the configured value
4. Returns appropriate HTTP status codes for each failure scenario

### Route Configuration

The protected route is defined in [`routes/api.php`](routes/api.php):

```php
Route::middleware(['api.key', 'throttle:10,1'])
    ->get('/document-requests', [DocumentRequestController::class, 'index']);
```

- `api.key`: Custom middleware for API key validation
- `throttle:10,1`: Laravel's built-in rate limiting (10 requests per minute)

### Kernel Registration

The middleware is registered in [`app/Http/Kernel.php`](app/Http/Kernel.php):

```php
protected $middlewareAliases = [
    // ... other middleware
    'api.key' => \App\Http\Middleware\ApiKeyMiddleware::class,
];
```

## Security Best Practices

1. **Never commit `.env` files**: Ensure `.env` is in your `.gitignore`
2. **Use strong API keys**: Generate cryptographically secure random keys
3. **Rotate API keys regularly**: Change API keys periodically
4. **Monitor usage**: Track API key usage to detect abuse
5. **Use HTTPS in production**: Always use HTTPS to prevent API key interception
6. **Limit API key scope**: Consider implementing different API keys for different clients with different permissions

## Troubleshooting

### Issue: "API key not configured on server"

**Solution**: Add `API_KEY=your-key-here` to your `.env` file and restart the server.

### Issue: "Invalid API key"

**Solution**: Ensure the `X-API-KEY` header value exactly matches the `API_KEY` value in your `.env` file (no extra spaces or characters).

### Issue: Rate limit errors during testing

**Solution**: Wait for the rate limit window to expire (1 minute) or adjust the rate limit in the route definition.

### Issue: Changes not taking effect

**Solution**: Clear the Laravel cache:
```bash
php artisan config:clear
php artisan cache:clear
php artisan route:clear
```
