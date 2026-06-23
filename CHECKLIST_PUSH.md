# Checklist Sebelum Push ke GitHub

Gunakan daftar ini setiap kali akan `git push` agar tidak ada data rahasia yang ikut ter-upload.

## Wajib dicek

- [ ] File **`.env` tidak ikut commit** (sudah ada di `.gitignore`)
- [ ] API Key RajaOngkir hanya di **`.env` lokal**, bukan di source code
- [ ] File **`tests/api/*.rest`** memakai placeholder `YOUR_RAJAONGKIR_API_KEY`, bukan key asli
- [ ] Folder **`vendor/`** tidak di-commit (jalankan `composer install` setelah clone)
- [ ] Tidak ada file zip cadangan (`app.zip`, dll.) yang ikut push

## File yang AMAN di-push

- Source code: `app/`, `public/`, `tests/` (tanpa key asli)
- `.env.example` (template tanpa password/key asli)
- `composer.json`, `composer.lock`
- `README.md`, `CHECKLIST_PUSH.md`
- `env` (template bawaan CodeIgniter)

## File yang JANGAN di-push

| File / folder | Alasan |
|---------------|--------|
| `.env` | Berisi API Key, password database |
| `vendor/` | Di-generate via `composer install` |
| `writable/logs/*` | Log bisa berisi error sensitif |
| `app.zip` | File backup, bukan bagian project |
| API Key asli di `.rest` | Bisa disalahgunakan orang lain |

## Setelah clone (untuk teman / dosen)

```bash
composer install
copy .env.example .env        # Windows
# cp .env.example .env        # Linux/Mac
php spark migrate
php spark db:seed UserSeeder  # jika ada seeder
php spark db:seed ProductSeeder
php spark serve
```

Lalu isi di `.env`:
- `database.default.*` sesuai MySQL lokal
- `rajaongkir.apiKey` dari akun RajaOngkir masing-masing

## Perintah push yang disarankan

```bash
git status
git diff
git add .
git status
# Pastikan .env TIDAK muncul di "Changes to be committed"
git commit -m "feat: checkout dengan RajaOngkir webservice"
git push origin main
```

## Jika API Key pernah terlanjur di-push

1. Ganti/regenerate API Key di dashboard RajaOngkir
2. Update `.env` lokal dengan key baru
3. Jangan commit key baru ke repo publik
