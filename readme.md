<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400"></a></p>

# Repositori for Laravel Apps

Repository for Laravel Apps, writen in PHP with Framework Laravel Version `8.x`.

## 📚 Daftar Isi

1. [Tentang Aplikasi](#abut-laravel)
2. [Instalasi](#instalasi)
3. [Menjalankan Aplikasi](#menjalankan-aplikasi)
4. [Add Menu, Sub Menu](#menu)

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Database Migration

Migrations are like version control for your database, allowing your team to define and share the application's database schema definition. If you have ever had to tell a teammate to manually add a column to their local database schema after pulling in your changes from source control, you've faced the problem that database migrations solve.

The Laravel `Schema` `facade` provides database agnostic support for creating and manipulating tables across all of Laravel's supported database systems. Typically, migrations will use this facade to create and modify database tables and columns.

If you need to alter the database on your development:

1. Create migration file: `php artisan make:migration {description}`.
   1. Example : `php artisan make:migration create_flights_table`
   2. Write your up and down queries in the generated files accordingly.
   3. See migration file samples in `app/database/migrations`.
2. To verify your migration queries:
   1. Execute `php artisan migrate` and verify the result in the database.
   2. This will also update the row in _migration table_ (table name is in .env).
   3. Do not forget to drop your changes to go back to previous database state: `php artisan migrate:rollback`

Reference: laravel-migrate: https://laravel.com/docs/10.x/migrations

## API Data Ekspor Impor BPS

Endpoint lokal meneruskan permintaan ke WebAPI BPS. Simpan API key di `.env`, jangan
di frontend atau URL yang dibagikan:

```env
BPS_API_BASE_URL=https://webapi.bps.go.id/v1/api
BPS_API_KEY=isi_api_key_anda
```

Default endpoint sesuai contoh BPS:

```text
GET /api/bps/dataexim
```

Parameter default: `sumber=1`, `periode=2`, `kodehs=03;04`, `jenishs=1`, `tahun=2019`.
Setiap nilai dapat dioverride melalui query string, misalnya:

```text
GET /api/bps/dataexim?sumber=1&periode=2&kodehs=03%3B04&jenishs=1&tahun=2019
```

Server menambahkan API key dari konfigurasi saat memanggil BPS dan meneruskan
respons JSON tanpa mengirim key ke client. Setelah mengubah `.env`, jalankan
`php artisan config:clear` bila konfigurasi aplikasi sedang di-cache.

## How to run locally

This repo requires PHP >= 8.2

### Step To Run

1. Clone this repository to your local run `git clone http://10.100.111.95/KalKausar/laravel-apps.git {project-name}`
   - Example : `git clone http://10.100.111.95/KalKausar/laravel-apps.git rm-tools`
2. Change remote url git : `git remote set-url origin {url_destination_git}`
   - Example : `git remote set-url origin https://github.com/USERNAME/REPOSITORY.git`
3. Edit your own config in `/.env`.
4. Run `php artisan migrate`.
5. Run `php artisan serve`.
6. If you don't run the command `php artisan serve` anywhere, you can access `127.0.0.1:8000` to see application.
   - Login with:
   - `username`: `administrator`
   - `password`: `P@ssword321`

### Step To Push Gitlab

If you haven't written or changed anything from the last pull

1. Run `git pull`

If you have written or changed anything from the last pull

1. Run `git add .`
2. Run `git commit -m {description}`
   - Example `git commit -m "push fitur download"`
3. Run `git pull`
4. If there is a conflict in git
   1. Resolve conflict
   2. Run `git add .`
   3. Run `git commit -m {description}`
5. Run `git push -u origin {branch}`
   - Example `git push -u origin master`

## Menu

To add new menu or sub menu in this application, follow the steps below:

1. Membuat Menu

   - Membuat Menu Single `tbl_master_menu`
     - `menu` : `DB::table('tbl_master_menu')->insert(['id' => '1', 'nama' => 'Dashboard', 'link' => '/dashboard', 'status_data' => '1', 'urutan' => '1']);`
   - Membuat Sub Menu `tbl_master_menu`
     - `Menu` : isi dengan nama menu `DB::table('tbl_master_menu')->insert(['id' => '4', 'nama' => 'Surat', 'link' => '#', 'status_data' => '1', 'urutan' => '4']);` link diisi dengan '#'
     - `sub menu` : `DB::table('tbl_master_submenu')->insert(['id' => '8', 'nama' => 'LogActivity', 'id_menu' => '3', 'link' => '/manajemenUserActivity', 'status_data' => '1', 'urutan' => '8']);` : urutan disesuaikan

2. Update Role `tbl_master_role`
   - Update Role Superuser `DB::table('tbl_master_role')->where('nama', 'Superuser')->update(['id_submenu' => '1,2,3,4,5,6,7,8,9,10']);` : tambahkan id_submenu sesuai dengan submenu yang telah dibuat sebelumnya
     - Update Role Admin `DB::table('tbl_master_role')->where('nama', 'Admin')->update(['id_submenu' => '1,2,3,4,5,6']);` : tambahkan id_submenu sesuai dengan submenu yang telah dibuat sebelumnya

Reference: laravel-migrate: https://laravel.com/docs/10.x/migrations
