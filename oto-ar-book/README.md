# OtoAR Book — Buku AR Otomotif Interaktif

Project Laravel 12 untuk praktikum Pemrograman Web Interaktif 2 (Modul 9–11): katalog buku AR bertema otomotif dengan CRUD Buku AR (produk) berikut validasi input, serta Kategori Buku AR (Resource Controller).

## Menjalankan di komputer lokal
```bash
composer install
cp .env.example .env
php artisan key:generate
# atur DB_* di .env (atau pakai sqlite bawaan), lalu:
php artisan migrate
php artisan db:seed
php artisan serve
```

## Deploy ke VPS
```bash
deploy-github https://github.com/USERNAME/NAMA_REPO.git
cd ~/api && nano .env        # sesuaikan DB_* dan APP_URL dengan Kartu Kredensial
php artisan config:clear && php artisan optimize:clear
php artisan migrate --force && php artisan db:seed --force
```
