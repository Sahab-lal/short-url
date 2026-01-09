# Short URL Management System

This project is a Laravel-based Short URL Management System developed as part of a backend developer assignment.  
It supports role-based access control and allows authorized users to generate and manage short URLs.

---

## 🛠 Requirements

Make sure the following are installed on your system:

- PHP 8.1 or higher
- Composer
- Node.js & npm
- MySQL
- Git

---

## ⚙️ Local Setup Instructions

Follow the steps below to set up and run the project locally for testing.

---

### 1️⃣ Clone the Repository

```bash
git clone https://github.com/Sahab-lal/short-url.git
cd short-url
composer install
npm install
npm run build
cp .env.example .env

# change the DB_PORT port number
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=8889
DB_DATABASE=url_shortener
DB_USERNAME=root
DB_PASSWORD=root


php artisan key:generate

php artisan migrate
php artisan db:seed
php artisan serve

http://127.0.0.1:8000

SuperAdmin Account
Email: superadmin@gmail.com
Password: admin123
