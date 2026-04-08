# Sistem Autentikasi

Dokumen ini menjelaskan sistem login, middleware, dan otorisasi.

---

## Arsitektur Autentikasi

Aplikasi menggunakan **session-based authentication** bawaan Laravel:

1. User mengirim username + password via form login
2. `LoginController` memvalidasi credential menggunakan `Auth::attempt()`
3. Jika berhasil, session dibuat dan user diredirect ke `/admin`
4. Middleware `auth` melindungi semua route admin
5. Jika belum login, user diredirect ke halaman `/login`

---

## Konfigurasi

- **Guard**: `web` (session-based)
- **Provider**: `users` (Eloquent, model `App\Models\User`)
- **Session driver**: database (tabel `sessions`)

---

## Model User

File: `app/Models/User.php`

- Password otomatis di-hash menggunakan **bcrypt** via cast `'password' => 'hashed'`
- Field fillable: `username`, `password`, `role`
- Hidden fields: `password`, `remember_token`

---

## Login Controller

File: `app/Http/Controllers/LoginController.php`

| Method | Fungsi |
|--------|--------|
| `showForm()` | Menampilkan form login. Redirect ke admin jika sudah login |
| `login()` | Validasi credential, buat session, redirect ke admin |
| `logout()` | Hapus session, regenerate CSRF token, redirect ke home |

### Keamanan:
- **CSRF Protection**: Setiap form wajib `@csrf`
- **Session Regeneration**: Setelah login untuk cegah session fixation
- **Session Invalidation**: Setelah logout
- **Password Hashing**: bcrypt (bukan plain text)

---

## Middleware Auth

```php
// routes/web.php
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    // Semua route admin dilindungi
});
```

---

## Kredensial Default

| Username | Password | Role |
|----------|----------|------|
| admin    | admin    | Admin |
