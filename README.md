# ContactVault — PHP Contact List API

A full-stack contact manager with a **PHP REST API** backend and a stylish vanilla JS frontend.

## Features

- ✅ Full **CRUD** — Create, Read, Update, Delete contacts
- ✅ **Search** contacts by name, email, or phone
- ✅ **Input validation** & duplicate email detection
- ✅ **CORS-enabled** for frontend–backend separation
- ✅ Responsive frontend with live search, modals, and toast notifications

---

## Project Structure

```
contact-list-api/
├── api/
│   ├── config.php        ← DB connection settings
│   ├── contacts.php      ← All API endpoints
│   └── .htaccess         ← Apache rewrite rules
├── frontend/
│   └── index.html        ← Single-file frontend app
├── database.sql          ← Database schema + sample data
└── README.md
```

---

## Setup Instructions

### 1. Requirements

- PHP 7.4+ (8.x recommended)
- MySQL 5.7+ or MariaDB 10+
- Apache with `mod_rewrite` enabled (XAMPP / WAMP / Laragon all work)

### 2. Database Setup

Open **phpMyAdmin** (or your MySQL client) and run `database.sql`:

```sql
-- This creates the database, table, and inserts 3 sample contacts
SOURCE /path/to/database.sql;
```

Or paste the contents of `database.sql` into the phpMyAdmin SQL tab and click **Go**.

### 3. Configure the API

Edit `api/config.php` and update your credentials:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');      // your MySQL username
define('DB_PASS', '');          // your MySQL password
define('DB_NAME', 'contact_list_db');
```

### 4. Place the Project in Your Web Server

Copy the entire `contact-list-api/` folder into:
- **XAMPP**: `C:/xampp/htdocs/`
- **WAMP**: `C:/wamp64/www/`
- **Laragon**: `C:/laragon/www/`

Your API will be available at:
```
http://localhost/contact-list-api/api/contacts.php
```

### 5. Update the Frontend API URL

Open `frontend/index.html` and find this line (around line 200):

```javascript
const API_URL = 'http://localhost/contact-list-api/api/contacts.php';
```

Update the path if your setup is different.

### 6. Open the Frontend

Navigate to:
```
http://localhost/contact-list-api/frontend/index.html
```

---

## API Reference

### Base URL
```
http://localhost/contact-list-api/api/contacts.php
```

### Endpoints

| Method | URL | Description |
|--------|-----|-------------|
| `GET` | `/contacts.php` | List all contacts |
| `GET` | `/contacts.php?id=1` | Get one contact |
| `GET` | `/contacts.php?search=maria` | Search contacts |
| `POST` | `/contacts.php` | Create a contact |
| `PUT` | `/contacts.php?id=1` | Update a contact |
| `DELETE` | `/contacts.php?id=1` | Delete a contact |

### Request Body (POST / PUT)

```json
{
  "first_name": "Maria",
  "last_name":  "Santos",
  "email":      "maria@email.com",
  "phone":      "+63 912 345 6789",
  "address":    "Iligan City, Lanao del Norte"
}
```

### Response Format

All responses follow this structure:

```json
{
  "success": true,
  "message": "OK",
  "data": { ... }
}
```

### Example: Create a contact with curl

```bash
curl -X POST http://localhost/contact-list-api/api/contacts.php \
  -H "Content-Type: application/json" \
  -d '{"first_name":"Ana","last_name":"Reyes","email":"ana@email.com"}'
```

---

## License

MIT — free to use for any purpose.
