## Panduan Ketika Baru Clone

1. Clone Repositori
buka terminal dan jalankan ini:
```
git clone https://github.com/hildanku/sips.git
```
```
cd sips
```
2. Install Dependensi PHP dengan Composer
   pergi ke terminal lalu jalankan
```
composer install
```

3. Salin dan Atur File Konfigurasi .env
copy file .env.example dan ubah namanya menjadi .env

ubah konfigurasi databasenya:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nama_database
DB_USERNAME=root
DB_PASSWORD=nama_password
```
Pastikan database sudah dibuat di MySQL/PostgreSQL.

4. Generate Application Key

jalankan
```
php artisan key:generate
```

5. Migrasi dan Seed Database
jalankan perintah ini
```
php artisan migrate --seed
```

6. Role Seeder
jalankan perintah berikut untuk mengisi role: 
```
php artisan db:seed --class=RoleSeeder
```

7. Symbolic Link (wajib)
jalankan berikut:
```
php artisan storage:link
```

untuk kredensial gunakan ini:
| No | Nama Pengguna | Email             | Password | Role  |
| -- | ------------- | ----------------- | -------- | ----- |
| 1  | Admin         | `admin@admin.com` | `admin`  | admin |
| 2  | Kasir Toko    | `kasir@toko.com`  | `kasir`  | kasir |
| 3  | Tim Dapur     | `dapur@toko.com`  | `dapur`  | dapur |
| 4  | Owner Toko    | `owner@toko.com`  | `owner`  | owner |

8. Jalankan Aplikasi Laravel
jalankan perintah
```
php artisan serve
```
Akan tersedia di http://localhost:8000/login secara default.




## Panduan Ketika Menerima Update Terbaru / Git Pull
jalankan perintah
```
git pull
```

kemudian install dan/atau update composer dengan perintah:
untuk menginstall composer:
```
composer install
```
untuk mengupdate composer:
```
composer update
```

Jika sudah, dapat dijalankan kembali dengan perintah:
```
php artisan serve
```


Terima Kasih. ~ <3

