# Current Security Status

Dokumen ini merangkum kondisi keamanan implementasi CMS saat ini berdasarkan source code terbaru di project ini.

## Ringkasan

Status keamanan saat ini: `belum aman untuk production`.

Alasan utama:

- Area admin masih terbuka tanpa autentikasi.
- Belum ada otorisasi per role atau policy.
- Validasi data inti sudah ada, tetapi proteksi akses belum ada.

## Yang Sudah Ada

### 1. Validasi request backend

Validasi request sudah dipasang untuk:

- pembuatan page di `app/Http/Requests/StorePageRequest.php`
- update page di `app/Http/Requests/UpdatePageRequest.php`
- update theme di `app/Http/Requests/ThemeSettingRequest.php`

Proteksi yang sudah diberikan:

- `slug` harus unik
- `layout` dibatasi ke daftar yang diizinkan
- `status` dibatasi ke daftar yang diizinkan
- struktur `content` harus berbentuk array block
- warna theme dibatasi ke format hex `#RRGGBB`
- gradient direction dibatasi ke:
  - `to right`
  - `to left`
  - `to top`
  - `to bottom`
- gradient colors dibatasi tepat 2 item
- warna gradient hanya boleh memakai token:
  - `primary`
  - `secondary`
  - `text`

### 2. Validasi schema block di service

`app/Services/PageService.php` sudah menambahkan validasi tambahan di luar FormRequest:

- block type harus terdaftar di `BlockSchemaRegistry`
- `data` block harus berbentuk object/array
- field liar di luar schema dibuang sebelum disimpan
- field `required` di schema wajib diisi
- field `select` hanya boleh memakai opsi yang diizinkan
- field `url` dan `image` harus lolos `FILTER_VALIDATE_URL`

Ini membantu mencegah:

- penyimpanan block type palsu
- field injeksi di luar schema
- data block acak yang tidak dikenali frontend

### 3. Public page dibatasi hanya untuk content published

Render publik di `PageService::getPublishedPage()` hanya mengambil page dengan:

- `slug` yang cocok
- `status = published`

Artinya draft tidak ikut terbuka ke jalur publik biasa.

### 4. Theme system dibatasi secara terkontrol

Global theme tidak menerima CSS bebas dari admin.

Yang sudah dibatasi:

- tidak ada custom angle bebas
- tidak ada custom gradient string dari database
- tidak ada lebih dari 2 warna gradient
- gradient hanya memakai token global

Ini mengurangi risiko:

- CSS arbitrary dari admin
- inkonsistensi visual yang sulit diaudit
- penyimpanan style string bebas yang tidak tervalidasi

### 5. Frontend rendering block memakai component map statis

Block di frontend tidak dirender dari nama komponen arbitrer.

Yang dipakai:

- registry statis di `resources/js/blockRegistry.js`
- `<component :is="...">` hanya menerima type yang sudah dipetakan

Ini lebih aman dibanding lookup komponen dinamis tanpa whitelist.

## Risiko Besar Yang Masih Ada

### 1. Admin belum dilindungi autentikasi

Route admin saat ini ada di `routes/web.php` dan **tidak memakai middleware `auth`**.

Dampaknya:

- siapa pun yang bisa mengakses aplikasi bisa membuka admin
- siapa pun bisa membuat, mengubah, dan menghapus page
- siapa pun bisa mengubah global theme

Ini adalah celah terbesar saat ini.

### 2. Belum ada otorisasi per fitur

Saat ini semua `authorize()` pada FormRequest mengembalikan `true`.

Dampaknya:

- tidak ada pembatasan siapa yang boleh create/update/delete
- tidak ada pemisahan role seperti admin/editor/viewer
- belum ada policy Laravel untuk page atau settings

### 3. URL video/image masih mengandalkan validasi URL umum

Field `image` dan `video` saat ini hanya diperiksa sebagai URL valid umum.

Risiko:

- domain sumber file belum dibatasi
- embed video belum di-whitelist per provider
- remote asset berpotensi berasal dari sumber yang tidak dipercaya

Catatan:

- ini bukan RCE, tetapi tetap relevan untuk trust boundary dan kontrol konten.

### 4. Belum ada rate limiting admin action

Saat ini belum ada pembatasan request untuk area admin.

Risiko:

- spam create/update/delete
- brute force jika auth nanti ditambahkan tapi tanpa throttle

### 5. Belum ada audit log

Perubahan page dan theme belum dicatat.

Risiko:

- sulit menelusuri siapa yang mengubah konten
- rollback manual jadi lebih sulit
- insiden penyalahgunaan lebih susah diinvestigasi

### 6. Belum ada proteksi upload karena sistem masih berbasis URL

Saat ini image/video memakai URL, bukan upload file internal.

Konsekuensi:

- belum ada kontrol MIME internal
- belum ada scanning file
- belum ada pembatasan ukuran file di sisi server

Ini aman selama belum ada upload server-side, tetapi bukan solusi aset production yang kuat.

## Risiko Sedang

### 1. Slug dinormalisasi terbatas

`normalizeSlug()` hanya `trim()`, bukan slugify penuh untuk input manual.

Akibatnya:

- input slug bergantung pada validasi dasar dan DB uniqueness
- format slug manual bisa kurang rapi

### 2. Tidak ada sanitasi khusus untuk text panjang

Saat ini text block disimpan sebagai plain text terstruktur.

Ini relatif aman selama frontend tidak merender dengan `v-html`.
Namun jika nanti rich text ditambahkan, sanitasi HTML harus ditambahkan.

### 3. Belum ada CSP atau header keamanan eksplisit

Di code yang sekarang belum terlihat konfigurasi:

- Content-Security-Policy
- X-Frame-Options / frame-ancestors policy
- Referrer-Policy
- Permissions-Policy

Ini belum wajib untuk development, tetapi penting untuk production.

## Hal Yang Saat Ini Relatif Aman

- Tidak ada drag-and-drop builder kompleks yang membuka permukaan input bebas ala page designer.
- Tidak ada JSON textarea mentah untuk admin.
- Tidak ada custom CSS textarea untuk theme.
- Tidak ada dynamic component injection bebas.
- Content page disimpan sebagai JSON terstruktur, bukan HTML mentah.

## Prioritas Perbaikan

Urutan yang paling masuk akal:

1. Tambahkan `auth` ke seluruh route `/admin`.
2. Tambahkan role/policy untuk `pages` dan `theme settings`.
3. Tambahkan rate limiting untuk aksi sensitif admin.
4. Tambahkan audit log untuk create/update/delete page dan update theme.
5. Batasi provider `video_url` dan domain `image_url` jika sistem akan dipakai publik.
6. Tambahkan security headers dan review konfigurasi session/cookie untuk production.

## Kesimpulan

Fondasi validasi data CMS sudah mulai aman:

- schema block tervalidasi
- theme tervalidasi
- gradient dibatasi
- published page dipisahkan dari draft

Tetapi dari sisi keamanan aplikasi, status saat ini masih `development-level`.
Sistem ini belum layak dibuka ke user nyata sebelum autentikasi dan otorisasi admin dipasang.
