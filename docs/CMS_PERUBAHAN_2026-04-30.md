# Ringkasan Perubahan CMS

Tanggal: 30 April 2026

## Area Utama yang Diubah

### 1. Theme dan Navbar Universal
- Menambahkan pengaturan navbar universal di halaman tema.
- Navbar mendukung menu utama, sub halaman, dan opsi desain.
- Menambahkan pratinjau navbar langsung di halaman pengaturan tema.
- Navbar universal dipasang ke layout publik agar konsisten di semua halaman.

### 2. Admin Sidebar dan Manajemen User
- Navigasi admin dipindah dari top navigation ke sidebar.
- Menambahkan halaman pengaturan user.
- Menambahkan role `admin` dan `editor`.
- Editor hanya dapat mengakses halaman yang ditentukan admin.

### 3. Fondasi CMS Page Builder Baru
- Menambahkan `page_type`:
  - `builder`
  - `data`
- Menambahkan `visibility`:
  - `public`
  - `private`
  - `role-based`
- Menambahkan field SEO:
  - `meta_title`
  - `meta_description`
  - `meta_keywords`
  - `open_graph`
- Mengganti editor halaman ke struktur baru:
  - `page -> sections -> columns -> components`
- Builder memakai interaksi tombol:
  - tambah
  - hapus
  - naik
  - turun
  - **duplikasi** (baru)
- Kolom mendukung span responsive:
  - desktop
  - tablet
  - mobile
- **Collapse/Expand** per section dan komponen untuk navigasi lebih mudah
- Tombol **Tutup Semua / Buka Semua** di header builder

### 4. Komponen Builder
- Menambahkan komponen:
  - Banner Hero
  - Blok Teks
  - Galeri Gambar
  - Embed Video
  - Card
  - Grafik Dashboard
- Menambahkan editor style untuk:
  - warna theme/custom
  - gradient
  - padding
  - margin
  - border
  - radius
  - width
  - height
  - opacity
  - shadow

### 5. Data Page
- Menambahkan schema builder:
  - text
  - number
  - date
  - boolean
- Menambahkan input entri data manual.
- Menambahkan import CSV sederhana di sisi frontend.
- Menambahkan query sederhana:
  - filter
  - sort
  - limit

### 6. Chart Data Source
- Internal:
  - dapat mengambil data dari data page.
  - mendukung mapping sumbu X dan Y.
- External API:
  - memakai backend proxy.
  - mendukung preview struktur JSON.
  - mendukung mapping field chart.
  - memakai cache response.
  - menampilkan error jika API gagal.

### 7. Perapihan Tambahan
- Daftar halaman admin sekarang menampilkan:
  - status
  - tipe halaman
  - visibilitas
  - waktu update
- Preview chart external diberi debounce agar tidak spam request saat URL diketik.
- Akses sumber data internal untuk chart mengikuti visibility page.
- Endpoint preview/data chart external dibatasi agar tidak menerima host lokal/internal.
- Label UI CMS dirapikan agar lebih konsisten dalam bahasa Indonesia.

### 8. Pengalaman Live Editor (Real-time)
- Pratinjau langsung yang lebih responsif dan informatif:
  - Judul halaman tampil secara dinamis di panel pratinjau.
  - Menampilkan badge status (Draft / Dipublikasikan) di header pratinjau.
  - Pengaturan warna background halaman dapat disesuaikan dan langsung terlihat efeknya di pratinjau.
- Fitur **Auto-slug**: Slug URL akan terisi otomatis mengikuti judul yang diketik (selama belum diedit manual).
- **Universal Theme Sync**: Perubahan warna utama, sekunder, dan gradient di pengaturan tema langsung diaplikasikan ke seluruh sistem secara real-time via CSS Variables tanpa perlu refresh halaman.

### 9. Toast / Snackbar Feedback
- Sistem notifikasi toast global untuk semua aksi admin:
  - Simpan berhasil, publish, hapus, error
  - Support 4 tipe: `success`, `error`, `info`, `warning`
- Animasi slide-in/out yang halus dari kanan atas
- Tombol dismiss manual dan auto-dismiss (4–6 detik)
- Composable `useToast.js` dengan API: `success()`, `error()`, `info()`, `warning()`
- Komponen `ToastContainer.vue` di-mount global via `app.js`
- **Flash-to-toast bridge**: Flash message dari Laravel otomatis ditampilkan sebagai toast

### 10. Autosave Lokal (localStorage)
- Simpan draft otomatis ke localStorage setiap **30 detik**
- Composable `useAutosave.js` dengan fitur:
  - Auto-save periodik
  - Deteksi draft yang lebih baru dari versi server
  - Method `saveDraft()`, `getDraftData()`, `clearDraft()`
- Indikator **"Tersimpan lokal HH:MM:SS"** di header editor
- Banner **"Pulihkan Draft"** muncul jika ditemukan draft lebih baru dari versi tersimpan
- Draft otomatis dihapus saat simpan berhasil ke server

### 11. Revision History (Riwayat Revisi)
- Setiap kali halaman disimpan (update), snapshot JSON disimpan ke tabel `page_revisions`
- Batas maksimal **20 revisi per halaman** — revisi yang lebih lama otomatis dihapus
- Tabel: `page_revisions` (`id`, `page_id`, `user_id`, `data` LONGTEXT, `created_at`)
- API endpoint:
  - `GET /admin/pages/{page}/revisions` — daftar revisi (JSON)
  - `POST /admin/pages/{page}/revisions/{revision}/rollback` — kembalikan ke revisi
- Komponen `RevisionHistory.vue` di editor:
  - Toggle panel riwayat
  - Daftar revisi dengan nama user dan waktu
  - Tombol **"Kembalikan"** dengan konfirmasi
  - Rollback menyimpan revisi baru sebelum menerapkan (aman)

### 12. Duplikasi Section & Komponen
- Tombol **"Duplikasi"** di header setiap section dan komponen
- Deep clone seluruh konfigurasi termasuk styles
- Nama section hasil duplikasi otomatis diberi suffix "(salinan)"
- Feedback toast saat duplikasi berhasil

### 13. Collapse/Expand Builder Nodes
- Klik header section/komponen untuk toggle collapse
- Ikon chevron (▶/▼) sebagai indikator visual
- Tombol **"Tutup Semua"** dan **"Buka Semua"** di toolbar builder
- Jumlah komponen ditampilkan di label "Komponen (N)"

### 14. Device Toggle Preview (Desktop / Tablet / Mobile)
- Tombol toggle 3 perangkat di header preview: 🖥 Desktop (100%), 📱 Tablet (768px), 📲 Mobile (375px)
- Preview viewport dibungkus `preview-device-frame` dengan animasi `max-width` yang smooth
- Viewport otomatis center-aligned saat width lebih kecil dari container

### 15. Breadcrumb Konteks Editor
- Bar navigasi di atas editor: "Halaman → Buat Halaman → [Judul]"
- Reactive mengikuti perubahan judul halaman secara real-time
- Desain pill-shaped dengan background soft dan text berwarna primary untuk item aktif

### 16. Tab Pemisah Pengaturan vs SEO
- `PageSettingsPanel.vue` sekarang memiliki 2 tab:
  - **Pengaturan Halaman** — judul, slug, tipe, status, visibilitas, layout, background color
  - **SEO & Meta** — meta title, meta description, keywords, Open Graph
- Tab menggunakan pill-style toggle dengan indikator ✓ hijau saat SEO terisi optimal
- Navigasi tab lebih bersih — mengurangi scroll pada panel pengaturan

### 17. SEO Character Counter
- Counter real-time di field **Meta Title** (ideal 50–60 karakter) dan **Meta Description** (ideal 120–160)
- Warna indikator dinamis:
  - Abu-abu: belum diisi
  - Kuning: terlalu pendek
  - Hijau: panjang ideal ✓
  - Merah: terlalu panjang (bisa terpotong di hasil pencarian)
- Pesan hint kontekstual di bawah setiap field

### 18. Pratinjau Pencarian Google (SEO Preview)
- Kartu pratinjau Google di tab SEO menampilkan:
  - Title (fallback ke judul halaman)
  - URL slug
  - Meta description (atau placeholder)
- Membantu editor visualisasi tampilan halaman di hasil pencarian sebelum publish

### 19. Keyboard Shortcuts
- Composable `useKeyboardShortcuts.js` mendukung format shortcut: `ctrl+s`, `ctrl+shift+z`, dll
- **Ctrl+S**: Simpan halaman (dengan feedback toast "Menyimpan halaman...")
- Modifier key parsing otomatis (Ctrl/Cmd, Shift, Alt)
- Dapat diperluas untuk shortcut lainnya (undo, redo, dll)

### 20. Scheduled Publish (Jadwal Publikasi)
- Field **"Jadwal Publikasi"** (`datetime-local`) di tab Pengaturan Halaman
- Kolom `published_at` (nullable timestamp) di tabel `pages`
- Artisan command `pages:publish-scheduled`:
  - Mencari semua halaman draft dengan `published_at <= now()`
  - Otomatis mengubah status ke `published`
- Terdaftar di Laravel Scheduler: jalan **setiap menit** via `Schedule::command()`
- Hint text: "Kosongkan untuk publish manual"

## File Penting yang Ditambahkan atau Diubah

### Backend
- `app/Services/PageService.php` — tambah method revision (create, list, rollback)
- `app/Services/SettingService.php`
- `app/Http/Controllers/PageController.php` — tambah method revisions(), rollback()
- `app/Http/Controllers/ChartDataController.php`
- `app/Http/Controllers/ChartPreviewController.php`
- `app/Http/Controllers/UserManagementController.php`
- `app/Http/Requests/StorePageRequest.php` — tambah published_at
- `app/Http/Requests/UpdatePageRequest.php` — tambah published_at
- `app/Http/Requests/StoreUserRequest.php`
- `app/Http/Requests/UpdateUserRequest.php`
- `app/Http/Requests/ThemeSettingRequest.php`
- `app/Models/Page.php` — tambah published_at fillable + cast
- `app/Models/PageRevision.php` (baru)
- `app/Models/User.php`
- `app/Console/Commands/PublishScheduledPages.php` (baru)
- `routes/web.php` — tambah route revisions + rollback
- `routes/console.php` — tambah scheduler publish-scheduled

### Migration
- `database/migrations/2026_04_30_000002_add_role_and_page_access_to_users_table.php`
- `database/migrations/2026_04_30_000003_expand_pages_for_cms_builder.php`
- `database/migrations/2026_04_30_074508_add_background_color_to_pages_table.php`
- `database/migrations/2026_04_30_085933_create_page_revisions_table.php` (baru)
- `database/migrations/2026_04_30_091109_add_published_at_to_pages_table.php` (baru)

### Frontend CMS
- `resources/js/Pages/Admin/Pages/Edit.vue` — toast, autosave, revision, breadcrumb, device toggle, keyboard shortcuts
- `resources/js/Pages/Admin/Pages/Index.vue`
- `resources/js/Pages/Admin/Users/Index.vue`
- `resources/js/Pages/Admin/ThemeSettings.vue`
- `resources/js/Pages/Public/DynamicPage.vue`
- `resources/js/Components/Cms/PageSettingsPanel.vue` — tab Pengaturan/SEO, SEO counter, Google preview, scheduled publish
- `resources/js/Components/Cms/BuilderPageEditor.vue` — duplikasi, collapse/expand
- `resources/js/Components/Cms/RevisionHistory.vue` (baru)
- `resources/js/Components/Cms/*`
- `resources/js/Components/Layouts/*.vue`
- `resources/js/Components/ToastContainer.vue` (baru)
- `resources/js/Components/UniversalNavbar.vue`
- `resources/js/Components/Forms/NavbarSettingsForm.vue`
- `resources/js/cmsBuilder.js`
- `resources/js/composables/useToast.js` (baru)
- `resources/js/composables/useAutosave.js` (baru)
- `resources/js/composables/useKeyboardShortcuts.js` (baru)
- `resources/js/composables/useTheme.js`
- `resources/js/composables/useGradient.js`
- `resources/js/app.js` — mount ToastContainer global
- `resources/css/app.css`

## Verifikasi yang Sudah Dilakukan
- `npm run build` berhasil (semua fase).
- `php artisan migrate` berhasil (background_color, page_revisions, published_at).
- `php -l` syntax check untuk semua file PHP yang diubah — tanpa error.
- Verifikasi reaktivitas live preview di environment lokal.

## Fitur yang Direncanakan (Belum Diimplementasikan)
Prioritas berikutnya:
1. Media Library terpusat
2. Template Halaman
3. Shareable Preview Link
4. Workflow Publikasi (pending_review)
5. Audit Log
6. Komponen Builder baru (Accordion, Testimonial, Pricing, dll)
7. Animasi masuk (Intersection Observer)
8. Global Components
