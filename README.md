## Getting Started

### Requirements
- PHP 8.2+
- Composer
- MySQL
- Node.js & NPM

### Installation

1. **Clone the repository**
```bash
   git clone https://github.com/mblerona/eCommerceApp.git
   cd eCommerceApp
```

2. **Install PHP dependencies**
```bash
   composer install
```

3. **Install Node dependencies**
```bash
   npm install
```

4. **Environment setup**
```bash
   cp .env.example .env
   php artisan key:generate
```

5. **Configure your database** in `.env`
```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=ecommerceApp
   DB_USERNAME=root
   DB_PASSWORD=
```

6. **Run migrations and seed the database**
```bash
   php artisan migrate:fresh --seed
```

7. **Start the development server**
```bash
   php artisan serve
```

8. **Compile assets (required for full UI experience)**
```bash
   npm run dev
```

### Running Tests
```bash
php artisan test
```

### Test Credentials

| Email | Password | Role |
|---|---|---|

| buyer@test.com | password | Buyer |
| both@test.com | password | Buyer + Vendor |
| alice@test.com | password | Vendor (TechHaven) |
| bob@test.com | password | Vendor (StyleHub) |
| carol@test.com | password | Vendor (GadgetZone) |
| dave@test.com | password | Vendor (HomeNest) |
