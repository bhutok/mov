# Codeflix — paket sumber untuk InfinityFree Free Hosting

Ini adalah proyek Laravel 11 hasil remake katalog film publik tanpa login/register, membership, pembayaran, atau pembatasan perangkat. Paket ini disiapkan sebagai **sumber untuk GitHub Actions**, bukan ZIP final yang langsung diunggah. GitHub Actions akan memasang dependency Composer, menguji migrasi dan seeder pada MySQL, membuat dump SQL, lalu menghasilkan ZIP upload yang berisi `vendor/`.

## Kebutuhan InfinityFree gratis

- PHP 8.2+ (panel InfinityFree free hosting saat panduan ini diperiksa menampilkan PHP 8.4).
- Database MySQL yang dibuat dari VistaPanel.
- FTP/File Manager untuk mengunggah isi ZIP hasil GitHub Actions ke `htdocs`.
- InfinityFree tidak menyediakan SSH/terminal/Composer/Artisan di server. Karena itu semua dependency dan database dump disiapkan melalui GitHub Actions.

## Membuat ZIP upload

1. Upload seluruh isi ZIP sumber ini ke repository GitHub baru.
2. Buka tab **Actions** pada repository dan izinkan GitHub Actions jika diminta.
3. Pilih workflow **Build InfinityFree Upload**, tekan **Run workflow**.
4. Tunggu sampai selesai, lalu buka hasil run dan unduh artifact **codeflix-infinityfree-upload**.
5. Ekstrak artifact tersebut. Isinya adalah file aplikasi yang akan diunggah ke `htdocs`.

## Membuat database InfinityFree

1. Di VistaPanel buka **MySQL Databases**, lalu buat database.
2. Catat nama database, username, password, dan hostname MySQL yang ditampilkan. Hostname bukan `localhost`.
3. Buka phpMyAdmin database tersebut.
4. Pilih tab **Import**, pilih file `database/infinityfree.sql` dari ZIP upload, lalu jalankan import.

## Upload aplikasi

1. Buka File Manager atau FTP dan masuk ke folder `htdocs` domain/subdomain.
2. Jika ada file website lama, backup dahulu. Hapus file lama yang tidak digunakan agar tidak bentrok.
3. Upload **isi folder hasil ekstrak ZIP** ke `htdocs`, termasuk file tersembunyi `.htaccess` dan `.env`.
4. Edit `.env` di `htdocs`:
   - `APP_URL` = URL domain/subdomain kamu dengan `https://` jika SSL aktif.
   - `DB_HOST` = hostname MySQL dari VistaPanel.
   - `DB_DATABASE` = nama database lengkap dari VistaPanel.
   - `DB_USERNAME` = username database dari VistaPanel.
   - `DB_PASSWORD` = password database.
   - Biarkan `APP_KEY` yang sudah dibuat oleh workflow.
   - Pastikan `APP_ENV=production` dan `APP_DEBUG=false`.
5. Pastikan SSL aktif. Buka domain kamu.

## Struktur upload

Seluruh proyek Laravel berada di dalam `htdocs`. File `.htaccess` pada root mengarahkan request ke folder `public`, sehingga `.env`, `vendor`, `app`, dan file internal Laravel tidak disajikan langsung. Jangan menghapus `.htaccess` root maupun `public/.htaccess`.

## Fitur aplikasi

- `/` beranda dengan hero, film terbaru, dan film populer.
- `/movies` katalog dengan pagination dan load more.
- `/movies/search?q=` pencarian.
- `/movies/{slug}` detail, YouTube embed, pilihan URL 720p/1080p, rating, dan film serupa.
- `/categories/{slug}` kategori.
- Rating anonim memakai session pengunjung.

## Catatan dan batasan

- InfinityFree free tidak menyediakan akses SSH/terminal sehingga `php artisan migrate` tidak dapat dijalankan di server. Gunakan SQL dump di ZIP melalui phpMyAdmin.
- Driver session/cache menggunakan file dan queue menggunakan sync.
- Tidak ada worker queue, cron scheduler, atau WebSocket.
- Tailwind CSS dimuat melalui CDN, jadi tampilan membutuhkan koneksi internet pengunjung.
- URL video pada seeder merupakan trailer/preview YouTube. Pilihan 720p/1080p hanya memilih URL yang tersimpan; YouTube tidak menjamin resolusi tersebut.
- Gunakan hanya video yang memang kamu punya hak untuk tayangkan.
- Jangan pernah membagikan isi `.env` atau kredensial database di GitHub.
