# SiPustaka Web (ReactJS)

Frontend ReactJS untuk REST API SiPustaka (Laravel Modul 11, project pekan11-ta).

## Menjalankan

1. Jalankan backend Laravel terlebih dahulu:
   ```
   cd pekan11-ta
   php artisan serve
   ```
2. Di terminal lain, jalankan frontend:
   ```
   npm install
   npm run dev
   ```
3. Buka http://localhost:5173

Alamat API diatur di file `.env`:

```
VITE_API_URL=http://localhost:8000/api
```

## Build

```
npm run build
npm run preview
```
