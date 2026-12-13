# SiPustaka NestJS

REST API SiPustaka (NestJS + TypeORM + MySQL) pengganti API Laravel Modul 11.

## Menjalankan

1. Jalankan MySQL di XAMPP, lalu buat database `sipustaka_nest` di phpMyAdmin.
2. Salin `.env.example` menjadi `.env` (sesuaikan `DB_PASSWORD` jika perlu).
3. `npm install`
4. `npm run start:dev`

API berjalan di `http://localhost:3000/api`.

## Endpoint

| Method | Endpoint | Token |
|---|---|---|
| POST | /api/auth/register | Tidak |
| POST | /api/auth/login | Tidak |
| GET | /api/auth/me | Ya |
| POST | /api/auth/logout | Ya |
| GET | /api/books | Tidak |
| GET | /api/books/:id | Tidak |
| GET | /api/books/:id/cover | Tidak |
| POST | /api/books | Ya |
| POST | /api/books/:id (`_method=PATCH`) | Ya |
| PATCH | /api/books/:id | Ya |
| DELETE | /api/books/:id | Ya |
| GET | /api/loans | Ya |
| GET | /api/loans/:id | Ya |
| POST | /api/loans | Ya |
| PATCH | /api/loans/:id | Ya |
| DELETE | /api/loans/:id | Ya |
