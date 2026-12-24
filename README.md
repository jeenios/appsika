## 1. Persyaratan Instalasi

Pastikan komputer sudah memiliki:

1. PHP sesuai versi Laravel yang digunakan.
2. Composer.
3. MySQL atau XAMPP.
4. Node.js dan NPM.
5. Git.

## 2. Clone Project

Masuk ke direktori project:

```bash
cd nama-project
```

## 3. Install Dependency Laravel

Jalankan:

```bash
composer install
```

## 4. Konfigurasi Environment

Salin file environment:

```bash
cp .env.example .env
```

Untuk Windows CMD:

```cmd
copy .env.example .env
```

Buka file `.env`, kemudian sesuaikan konfigurasi database:

```env
APP_NAME=SIMPRO-E
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=appsika
DB_USERNAME=root
DB_PASSWORD=
```

Sesuaikan nama database, username, dan password dengan konfigurasi MySQL di komputer masing-masing.

## 5. Generate Application Key

Jalankan:

```bash
php artisan key:generate
```

## 6. Membuat Database

Buka phpMyAdmin atau MySQL.

Buat database dengan nama:

```text
appsika
```

Pastikan nama database sesuai dengan konfigurasi pada file `.env`.

## 7. Menjalankan Migration dan Seeder

Jalankan migration:

```bash
php artisan migrate --seed
```

## 8. Menjalankan Aplikasi

Jalankan server Laravel:

```bash
php artisan serve
```

Buka browser:

```text
http://127.0.0.1:8000
```

