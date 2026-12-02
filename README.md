# 🌍 Global Cargo Shipping Management System

A **Laravel 12 + TailwindCSS** web application for managing ships, ports, crew, cargo, clients, and shipments.

---

## 🚢 Features

- Manage Clients (create, edit, view, deactivate)
- Manage Ships and Crew
- Manage Ports and Cargo
- Manage Shipments (linking cargo, ships, and ports)
- TailwindCSS modern UI
- Resourceful controllers and Blade CRUD views
- Fake data generation using Laravel factories and seeders
- Built-in validation and error handling

---

## ⚙️ Requirements

- PHP >= 8.2  
- Composer  
- MySQL or MariaDB  
- Laravel Installer or Composer  
- Node.js (optional, if you later want to build Tailwind locally)

---

## 🧭 Installation

```bash
# 1. Clone repository
git clone https://github.com/fredrickmwendwa/global-cargo-shipping.git
cd global-cargo-shipping

# 2. Install dependencies
composer install

# 3. Copy and edit environment settings
cp .env.example .env
# then open .env and set your DB credentials

# 4. Generate key
php artisan key:generate

# 5. Run migrations and seeders
php artisan migrate --seed

# 6. Start local server
php artisan serve