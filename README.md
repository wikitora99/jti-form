# JTI Form API

A Laravel 10+ API microservice for collecting document request submissions from a public landing page form.

## Overview

This API provides a single POST endpoint to accept document request submissions with the following fields:
- `person_name` (required)
- `company_name` (required)
- `email` (required)

## Requirements

- PHP 8.1+
- Composer
- MySQL 5.7+ / MariaDB 10.3+ / PostgreSQL 10+ / SQLite 3.8.8+

## Installation

1. Install dependencies:
```bash
composer install
```

2. Configure your environment:
```bash
cp .env.example .env
```

3. Update `.env` with your database credentials:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=jti_form_api
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

4. Generate application key:
```bash
php artisan key:generate
```

## Running Migrations

Create the `document_requests` table:

```bash
php artisan migrate
```

## Running the Server

Start the development server:

```bash
php artisan serve
```

The API will be available at `http://localhost:8000`

## API Endpoint

### POST /api/document-requests

Submit a document request.

**Request Body:**
```json
{
  "person_name": "John Doe",
  "company_name": "Acme Corporation",
  "email": "john.doe@example.com"
}
```

**Validation Rules:**
- `person_name`: required, string, max 255 characters
- `company_name`: required, string, max 255 characters
- `email`: required, valid email format, max 255 characters

**Success Response (201):**
```json
{
  "status": "success",
  "message": "Document request submitted successfully.",
  "data": {
    "id": 1,
    "person_name": "John Doe",
    "company_name": "Acme Corporation",
    "email": "john.doe@example.com",
    "created_at": "2026-01-19T04:40:00.000000Z"
  }
}
```

**Validation Error Response (422):**
```json
{
  "status": "error",
  "message": "The given data was invalid.",
  "data": {
    "person_name": ["The person name field is required."],
    "email": ["The email must be a valid email address."]
  }
}
```

## Example Requests

### Using cURL

```bash
curl -X POST http://localhost:8000/api/document-requests \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "person_name": "John Doe",
    "company_name": "Acme Corporation",
    "email": "john.doe@example.com"
  }'
```

### Using JavaScript (fetch)

```javascript
fetch('http://localhost:8000/api/document-requests', {
  method: 'POST',
  headers: {
    'Content-Type': 'application/json',
    'Accept': 'application/json',
  },
  body: JSON.stringify({
    person_name: 'John Doe',
    company_name: 'Acme Corporation',
    email: 'john.doe@example.com',
  }),
})
  .then(response => response.json())
  .then(data => console.log(data));
```

### Using PHP (cURL)

```php
$ch = curl_init('http://localhost:8000/api/document-requests');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
  'Content-Type: application/json',
  'Accept: application/json',
]);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode([
  'person_name' => 'John Doe',
  'company_name' => 'Acme Corporation',
  'email' => 'john.doe@example.com',
]));

$response = curl_exec($ch);
curl_close($ch);

$data = json_decode($response, true);
print_r($data);
```

## Project Structure

```
jti-form-api/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   └── DocumentRequestController.php
│   │   └── Requests/
│   │       └── StoreDocumentRequest.php
│   └── Models/
│       └── DocumentRequest.php
├── database/
│   └── migrations/
│       └── 2026_01_19_044221_create_document_requests_table.php
├── routes/
│   └── api.php
└── README.md
```

## Database Schema

### document_requests table

| Column | Type | Nullable | Default |
|--------|------|----------|---------|
| id | bigint | NO | AUTO_INCREMENT |
| person_name | varchar(255) | NO | - |
| company_name | varchar(255) | NO | - |
| email | varchar(255) | NO | - |
| created_at | timestamp | NO | CURRENT_TIMESTAMP |

## Features

- ✅ Laravel 10+ API-only application
- ✅ Single POST endpoint for document requests
- ✅ Form Request validation
- ✅ Clean JSON response format
- ✅ No authentication required (public endpoint)
- ✅ Minimal and idiomatic Laravel code

## License

This project is open-sourced software licensed under the MIT license.
