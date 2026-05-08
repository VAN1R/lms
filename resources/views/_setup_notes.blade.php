{{--
  FILE: resources/views/admin/export/setup.md (INSTRUKSI - bukan blade)

  === SETUP STORAGE UNTUK UPLOAD FILE MATERI ===

  1. Jalankan perintah ini di terminal project Laravel:
     php artisan storage:link

  2. Pastikan folder ini ada dan writable:
     storage/app/public/materi/

  3. Di .env, pastikan:
     FILESYSTEM_DISK=public

  4. Untuk test upload, coba POST ke /guru/materi dengan file.

  === CONFIG filesystems.php ===
  Tidak perlu diubah, Laravel default sudah benar.
  'default' => env('FILESYSTEM_DISK', 'local'),
  Ganti 'local' jadi 'public' di .env: FILESYSTEM_DISK=public

--}}
