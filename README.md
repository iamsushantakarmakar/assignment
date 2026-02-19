# 🚀 Laravel Utility Project

This Laravel 11 project demonstrates multiple backend and frontend functionalities combined into one powerful application.

## 📋 Features

### 1️⃣ User Management (CRUD + CSV Export)
A complete system to **create, edit, display, delete**, and **export users** to a CSV file.

**Fields & Validations:**
| Field | Validation | Description |
|--------|-------------|--------------|
| **Name** | Alphabets only (`a-z A-Z`) | Full name of the user |
| **Email** | Valid email format | Unique user email |
| **Mobile No.** | Numeric only, 10 digits (`min=10`, `max=10`) | Contact number |
| **Profile Picture** | PNG, JPG, JPEG | Profile image |
| **Password** | Required (hashed using bcrypt) | Secure password |

✅ Includes **CSV Export** to download all users' data.

---

### 2️⃣ Audio Duration Finder (getID3)
Upload any audio file (MP3, WAV, OGG, etc.) and get its **total playtime** in seconds and `mm:ss` format.

- Uses `james-heinrich/getid3` PHP library.
- Supports MP3, WAV, OGG, FLAC, and more.
- Works without ffmpeg or ffprobe.

---

### 3️⃣ Distance Calculator (Haversine Formula)
Calculate the distance between two geographical points using latitude and longitude.

- Accepts: `lat1`, `lng1`, `lat2`, `lng2`, and optional unit (`km` or `mi`).
- Uses the **Haversine formula** for accuracy.
- Frontend shows real-time results via Fetch API.

---

## ⚙️ Installation Guide

### 1️⃣ Clone the Repository
```bash
git clone https://github.com/yourusername/laravel-utility-project.git
cd laravel-utility-project
```

### 2️⃣ Install Dependencies
```bash
composer install
npm install
```

### 3️⃣ Environment Setup
Copy `.env.example` to `.env` and generate an application key:
```bash
cp .env.example .env
php artisan key:generate
```

Then update database details in `.env`:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel_utility
DB_USERNAME=root
DB_PASSWORD=
```

### 4️⃣ Run Migrations
```bash
php artisan migrate
```

### 5️⃣ Run the Server
```bash
php artisan serve
```

Visit: 👉 **http://localhost:8000**

---

## 📁 Project Structure
```
app/
 ├── Http/
 │   ├── Controllers/
 │   │   ├── UserController.php        # CRUD + CSV export
 │   │   ├── AudioController.php       # getID3 audio duration
 │   │   └── DistanceController.php    # Haversine distance logic

resources/
 ├── views/
 │   ├── users/
 │   |   ├── create.blade.php          # Create User management UI
 │   |   ├── edit.blade.php            # Edit User management UI
 │   |   ├── index.blade.php           # View User management UI
 │   ├── audio-duration.blade.php      # Audio upload page
 │   └── distance.blade.php            # Distance calculator UI

routes/
 └── web.php                           # Routes for all features
```

---

## 🧩 Feature Details

### 👤 User Management
- Create, edit, list, delete users.
- Validate all fields.
- Upload profile pictures.
- Export user data to CSV.

**Routes:**
| Method | Endpoint | Description |
|--------|-----------|-------------|
| `GET` | `/users` | Display users list |
| `GET` | `/users/create` | Show create form |
| `POST` | `/users` | Save new user |
| `GET` | `/users/{id}/edit` | Edit user |
| `PUT` | `/users/{id}` | Update user |
| `DELETE` | `/users/{id}` | Delete user |
| `GET` | `/users/export` | Export CSV |

---

### 🎵 Audio Duration Finder
**Route:**
| Method | Endpoint | Description |
|--------|-----------|-------------|
| `POST` | `/get-audio-duration` | Upload and get audio length |

**Sample Output:**
```json
{
  "duration": 155.32,
  "formatted": "02:35"
}
```

---

### 📍 Distance Calculator
**Route:**
| Method | Endpoint | Description |
|--------|-----------|-------------|
| `POST` | `/calculate-distance` | Calculate distance between two coordinates |

**Example Input:**
```json
{
  "lat1": 19.0760,
  "lng1": 72.8777,
  "lat2": 28.6139,
  "lng2": 77.2090,
  "unit": "km"
}
```

**Example Output:**
```json
{
  "distance": 1153.02,
  "unit": "km",
  "message": "Distance between points: 1153.02 km"
}
```

---

## 📦 CSV Export Example
| Name | Email | Mobile | Profile Pic | Created At |
|------|--------|---------|--------------|-------------|
| John Doe | john@example.com | 9876543210 | john.jpg | 2025-10-27 |

---

## 🛡️ Validation Rules
| Field | Validation Rule |
|--------|-----------------|
| Name | `regex:/^[a-zA-Z\s]+$/` |
| Email | `email|required` |
| Mobile | `digits:10|required` |
| Profile Pic | `mimes:jpg,jpeg,png|max:2048` |
| Password | `required|min:6` |

---

## 🧮 Example Calculations

### Distance Example
| City | Lat | Lng |
|------|-----|-----|
| Mumbai | 19.0760 | 72.8777 |
| Delhi | 28.6139 | 77.2090 |

**Result:**
```
Distance between points: 1153.02 km
```

### Audio Example
Upload `song.mp3` → Output:
```
Duration: 02:35 (155 seconds)
```

---

## 🧰 Technologies Used
| Category | Tools |
|-----------|--------|
| **Framework** | Laravel 11 |
| **Frontend** | HTML, CSS, JavaScript |
| **Audio Analysis** | getID3 PHP Library |
| **Database** | MySQL |
| **Export** | PHP CSV Writer |
| **Server** | PHP Artisan / Apache / Nginx |

---

## 🧾 License
This project is open-source under the [MIT License](https://opensource.org/licenses/MIT).
